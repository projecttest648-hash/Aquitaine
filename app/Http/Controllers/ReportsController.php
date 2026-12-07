<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    protected function resolveRange(Request $request): array
    {
        $tz = 'Asia/Manila';
        $preset = $request->query('preset', '7d');
        $now = Carbon::now($tz);

        switch ($preset) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Today', $preset];
            case 'month':
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'This Month', $preset];
            case 'all':
                return [null, null, 'All Time', $preset];
            case 'custom':
                $from = $request->query('from') ? Carbon::parse($request->query('from'), $tz)->startOfDay() : $now->copy()->subDays(6)->startOfDay();
                $to = $request->query('to') ? Carbon::parse($request->query('to'), $tz)->endOfDay() : $now->copy()->endOfDay();

                return [$from, $to, 'Custom Range', $preset];
            case '7d':
            default:
                return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 'Last 7 Days', '7d'];
        }
    }

    protected function salesInRange($from, $to)
    {
        $q = Sale::query();
        if ($from) {
            $q->whereBetween('created_at', [$from->copy()->utc(), $to->copy()->utc()]);
        }

        return $q;
    }

    /** Build ALL rows for a type as a Collection (unpaginated). */
    protected function buildRows(string $type, $from, $to, ?string $search)
    {
        switch ($type) {
            case 'products':
                $q = SaleItem::query()
                    ->select('sale_items.product_name as name', 'categories.name as category', DB::raw('SUM(sale_items.quantity) as qty_sold'), DB::raw('SUM(sale_items.line_total) as revenue'))
                    ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
                    ->leftJoin('products', 'products.id', '=', 'sale_items.product_id')
                    ->leftJoin('categories', 'categories.id', '=', 'products.category_id');
                if ($from) {
                    $q->whereBetween('sales.created_at', [$from->copy()->utc(), $to->copy()->utc()]);
                }
                if ($search) {
                    $q->where('sale_items.product_name', 'like', '%'.$search.'%');
                }

                return $q->groupBy('sale_items.product_name', 'sale_items.product_id', 'categories.name')
                    ->orderByDesc('qty_sold')->get();

            case 'out_of_stock':
                return Product::active()->where('stock', '<=', 0)
                    ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
                    ->orderBy('name')->get();

            case 'low_stock':
                return Product::active()->whereColumn('stock', '<=', 'reorder_point')
                    ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
                    ->orderBy('stock', 'asc')->get();

            case 'trend':
                $tz = 'Asia/Manila';
                $sales = $this->salesInRange($from, $to)->with('items.product')->get();
                if ($from === null) {
                    if ($sales->isEmpty()) {
                        return collect();
                    }
                    $from = $sales->min('created_at')->copy()->setTimezone($tz)->startOfDay();
                    $to = $sales->max('created_at')->copy()->setTimezone($tz)->endOfDay();
                }
                $byDay = $sales->groupBy(fn ($s) => $s->created_at->copy()->setTimezone($tz)->toDateString());
                $rows = collect();
                $cursor = $from->copy();
                while ($cursor->lte($to)) {
                    $key = $cursor->toDateString();
                    $daySales = $byDay->get($key, collect());
                    $dayItems = $daySales->flatMap->items;
                    $profit = 0;
                    foreach ($dayItems as $item) {
                        $cost = $item->cost_price ?? ($item->product ? (int) $item->product->cost_price : 0);
                        $profit += ((int) $item->unit_price - $cost) * (int) $item->quantity;
                    }
                    $profit -= (int) $daySales->sum('discount_amount');
                    $rows->push((object) [
                        'date' => $key,
                        'transactions' => $daySales->count(),
                        'items' => (int) $dayItems->sum('quantity'),
                        'sales' => (int) $daySales->sum('total'),
                        'total' => (int) $daySales->sum('total'),
                        'profit' => $profit,
                    ]);
                    $cursor->addDay();
                }

                return $rows->sortByDesc('date')->values();

            case 'inventory':
                $sold = [];
                $q = SaleItem::query()->select('sale_items.product_id', DB::raw('SUM(sale_items.quantity) as total_qty'))
                    ->join('sales', 'sales.id', '=', 'sale_items.sale_id');
                if ($from) {
                    $q->whereBetween('sales.created_at', [$from->copy()->utc(), $to->copy()->utc()]);
                }
                foreach ($q->groupBy('sale_items.product_id')->get() as $row) {
                    $sold[$row->product_id] = (int) $row->total_qty;
                }

                return Product::active()->with('category')
                    ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
                    ->orderBy('name')->get()
                    ->map(function ($p) use ($sold) {
                        $p->units_sold = $sold[$p->id] ?? 0;
                        $p->stock_value = (int) $p->stock * (int) $p->cost_price;

                        return $p;
                    });

            case 'sales':
            default:
                return $this->salesInRange($from, $to)
                    ->when($search, function ($q) use ($search) {
                        $q->where(function ($q) use ($search) {
                            $q->where('receipt_no', 'like', '%'.$search.'%')
                                ->orWhere('cashier_name', 'like', '%'.$search.'%');
                        });
                    })
                    ->withCount('items')->latest()->get();
        }
    }

    protected function paginateCollection($collection, Request $request, int $perPage = 10): LengthAwarePaginator
    {
        $page = max(1, (int) $request->query('page', 1));
        $items = $collection->forPage($page, $perPage)->values();

        return new LengthAwarePaginator($items, $collection->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    public function index(Request $request)
    {
        $type = $request->query('type', 'sales');
        if (! in_array($type, ['sales', 'products', 'out_of_stock', 'low_stock', 'trend', 'inventory'], true)) {
            $type = 'sales';
        }
        $preset = $request->query('preset', '7d');
        $search = $request->query('search');
        $fromInput = $request->query('from');
        $toInput = $request->query('to');

        [$from, $to, $label] = $this->resolveRange($request);

        $allRows = $this->buildRows($type, $from, $to, $search);
        $rows = $this->paginateCollection($allRows, $request, 10);

        // Display range for the "Showing:" line
        $tz = 'Asia/Manila';
        $dispFrom = $from;
        $dispTo = $to;
        if ($from === null) {
            $first = Sale::orderBy('created_at')->first();
            $last = Sale::orderByDesc('created_at')->first();
            $dispFrom = $first ? $first->created_at->copy()->setTimezone($tz)->startOfDay() : Carbon::today($tz);
            $dispTo = $last ? $last->created_at->copy()->setTimezone($tz)->endOfDay() : Carbon::today($tz);
        }
        $showing = 'Showing: '.$label.' · '.$dispFrom->format('M j, Y').' – '.$dispTo->format('M j, Y').' · '.$allRows->count().' rows';

        return view('reports.index', [
            'type' => $type,
            'rows' => $rows,
            'preset' => $preset,
            'from' => $fromInput,
            'to' => $toInput,
            'search' => $search,
            'showing' => $showing,
        ]);
    }

    protected function totalsForRange($from, $to): array
    {
        $sales = $this->salesInRange($from, $to)->with('items.product')->get();
        $items = $sales->flatMap->items;
        $profit = 0;
        foreach ($items as $item) {
            $cost = $item->cost_price ?? ($item->product ? (int) $item->product->cost_price : 0);
            $profit += ((int) $item->unit_price - $cost) * (int) $item->quantity;
        }
        $profit -= (int) $sales->sum('discount_amount');

        return [
            'transactions' => $sales->count(),
            'items' => (int) $items->sum('quantity'),
            'profit' => $profit,
            'sales' => (int) $sales->sum('total'),
        ];
    }

    protected function csvColumns(string $type): array
    {
        return match ($type) {
            'products' => ['Product', 'Qty Sold', 'Revenue (cents)'],
            'out_of_stock' => ['Product', 'SKU', 'Stock'],
            'low_stock' => ['Product', 'SKU', 'Stock', 'Reorder Point'],
            'trend' => ['Date', 'Transactions', 'Total (cents)'],
            'inventory' => ['Product', 'SKU', 'Category', 'Units Sold', 'Current Stock'],
            default => ['Receipt No', 'Date', 'Cashier', 'Items', 'Total (cents)'],
        };
    }

    protected function csvRow(string $type, $row): array
    {
        return match ($type) {
            'products' => [$row->product_name, $row->total_qty, $row->revenue],
            'out_of_stock' => [$row->name, $row->sku, $row->stock],
            'low_stock' => [$row->name, $row->sku, $row->stock, $row->reorder_point],
            'trend' => [$row->date, $row->transactions, $row->total],
            'inventory' => [$row->name, $row->sku, $row->category ? $row->category->name : '', $row->units_sold ?? 0, $row->stock],
            default => [$row->receipt_no, $row->created_at->toDateTimeString(), $row->cashier_name, $row->items_count ?? $row->items()->count(), $row->total],
        };
    }

    public function export(Request $request)
    {
        $type = $request->query('type', 'sales');
        if (! in_array($type, ['sales', 'products', 'out_of_stock', 'low_stock', 'trend', 'inventory'], true)) {
            $type = 'sales';
        }
        $search = $request->query('search');
        [$from, $to] = $this->resolveRange($request);
        $rows = $this->buildRows($type, $from, $to, $search);
        $columns = $this->csvColumns($type);
        $self = $this;

        $filename = 'aquitiane-'.$type.'-report.csv';

        return response()->streamDownload(function () use ($rows, $columns, $type, $self) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            foreach ($rows as $row) {
                fputcsv($handle, $self->csvRow($type, $row));
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function print(Request $request)
    {
        $type = $request->query('type', 'sales');
        if (! in_array($type, ['sales', 'products', 'out_of_stock', 'low_stock', 'trend', 'inventory'], true)) {
            $type = 'sales';
        }
        $search = $request->query('search');
        $fromInput = $request->query('from');
        $toInput = $request->query('to');
        [$from, $to] = $this->resolveRange($request);

        $rows = $this->buildRows($type, $from, $to, $search);
        $totals = $this->totalsForRange($from, $to);

        return view('reports.print', [
            'type' => $type,
            'rows' => $rows,
            'from' => $fromInput,
            'to' => $toInput,
            'totals' => $totals,
        ]);
    }
}
