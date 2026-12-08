<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    /** @return array<string, mixed> */
    protected function resolveFilters(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'type' => ['nullable', Rule::in(['sales', 'products', 'stock', 'income', 'inventory', 'out_of_stock', 'low_stock', 'trend'])],
            'from' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'to' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'search' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', Rule::in(['Cash', 'GCash'])],
            'min_total' => ['nullable', 'numeric', 'min:0'],
            'max_total' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'stock_status' => ['nullable', Rule::in(['all', 'in', 'low', 'out'])],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (! $validator->errors()->hasAny(['from', 'to'])) {
                $now = Carbon::now(config('app.timezone'));
                $start = $request->query('from')
                    ? Carbon::createFromFormat('Y-m-d\\TH:i', $request->query('from'), config('app.timezone'))
                    : $now->copy()->subDays(6)->startOfDay();
                $end = $request->query('to')
                    ? Carbon::createFromFormat('Y-m-d\\TH:i', $request->query('to'), config('app.timezone'))
                    : $now;

                if ($end->lt($start)) {
                    $validator->errors()->add('to', 'The end date and time must be after the start date and time.');
                }
            }

            $minimum = $request->query('min_total');
            $maximum = $request->query('max_total');
            if (is_numeric($minimum) && is_numeric($maximum) && (float) $maximum < (float) $minimum) {
                $validator->errors()->add('max_total', 'The maximum bill amount must be at least the minimum amount.');
            }
        });

        $filters = $validator->validate();
        $filters['type'] = match ($filters['type'] ?? 'sales') {
            'out_of_stock', 'low_stock' => 'stock',
            'trend' => 'income',
            default => $filters['type'] ?? 'sales',
        };
        $filters['stock_status'] = $filters['stock_status'] ?? 'all';
        $filters['sort_by'] = 'quantity';
        $filters['group_by'] = 'day';
        foreach (['search', 'payment_method', 'category', 'from', 'to', 'min_total', 'max_total'] as $optionalFilter) {
            $filters[$optionalFilter] = $filters[$optionalFilter] ?? null;
        }

        return $filters;
    }

    /** @return array{0: ?Carbon, 1: ?Carbon, 2: string} */
    protected function resolveRange(array $filters): array
    {
        $timezone = config('app.timezone');
        $now = Carbon::now($timezone);

        $from = $filters['from']
            ? Carbon::createFromFormat('Y-m-d\\TH:i', $filters['from'], $timezone)
            : $now->copy()->subDays(6)->startOfDay();
        $to = $filters['to']
            ? Carbon::createFromFormat('Y-m-d\\TH:i', $filters['to'], $timezone)->endOfMinute()
            : $now->copy()->endOfMinute();

        return [$from, $to, 'Selected Timestamp'];
    }

    protected function salesInRange(?Carbon $from, ?Carbon $to): Builder
    {
        return Sale::query()->when($from, function ($query) use ($from, $to): void {
            $query->whereBetween('created_at', [$from, $to]);
        });
    }

    /** Build all rows for a report before pagination or export. */
    protected function buildRows(string $type, ?Carbon $from, ?Carbon $to, array $filters): Collection
    {
        $search = $filters['search'] ?? null;
        $categoryId = $filters['category'] ?? null;

        if (in_array($type, ['sales', 'income'], true)) {
            $sales = $this->salesInRange($from, $to)
                ->when($filters['payment_method'] ?? null, fn ($query, $method) => $query->where('payment_method', $method))
                ->when($type === 'sales' && $filters['min_total'] !== null, fn ($query) => $query->where('total', '>=', (int) round((float) $filters['min_total'] * 100)))
                ->when($type === 'sales' && $filters['max_total'] !== null, fn ($query) => $query->where('total', '<=', (int) round((float) $filters['max_total'] * 100)));
        }

        switch ($type) {
            case 'products':
                $query = SaleItem::query()
                    ->select(
                        'sale_items.product_name as name',
                        'sale_items.product_id as product_id',
                        'categories.name as category',
                        DB::raw('SUM(sale_items.quantity) as qty_sold'),
                        DB::raw('SUM(sale_items.line_total) as revenue')
                    )
                    ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
                    ->leftJoin('products', 'products.id', '=', 'sale_items.product_id')
                    ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                    ->when($from, fn ($query) => $query->whereBetween('sales.created_at', [$from, $to]))
                    ->when($filters['payment_method'] ?? null, fn ($query, $method) => $query->where('sales.payment_method', $method))
                    ->when($categoryId, fn ($query) => $query->where('products.category_id', $categoryId))
                    ->when($search, fn ($query) => $query->where('sale_items.product_name', 'like', '%'.$search.'%'))
                    ->groupBy('sale_items.product_name', 'sale_items.product_id', 'categories.name');

                return match ($filters['sort_by']) {
                    'revenue' => $query->orderByDesc('revenue')->orderBy('name')->get(),
                    'name' => $query->orderBy('name')->get(),
                    default => $query->orderByDesc('qty_sold')->orderBy('name')->get(),
                };

            case 'stock':
                return Product::active()->with('category')
                    ->whereColumn('stock', '<=', 'reorder_point')
                    ->when($filters['stock_status'] === 'out', fn ($query) => $query->where('stock', '<=', 0))
                    ->when($filters['stock_status'] === 'low', fn ($query) => $query->where('stock', '>', 0))
                    ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
                    ->when($search, fn ($query) => $query->where(fn ($nested) => $nested->where('name', 'like', '%'.$search.'%')->orWhere('sku', 'like', '%'.$search.'%')))
                    ->orderBy('stock')->orderBy('name')->get();

            case 'income':
                $incomeSales = $sales->when($search, fn ($query) => $query->where(fn ($nested) => $nested->where('receipt_no', 'like', '%'.$search.'%')->orWhere('payment_reference', 'like', '%'.$search.'%')));

                return $this->buildIncomeRows($incomeSales->with('items.product')->get(), $from, $to, $filters['group_by']);

            case 'inventory':
                $soldQuery = SaleItem::query()
                    ->select('sale_items.product_id', DB::raw('SUM(sale_items.quantity) as total_qty'))
                    ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
                    ->when($from, fn ($query) => $query->whereBetween('sales.created_at', [$from, $to]))
                    ->when($filters['payment_method'] ?? null, fn ($query, $method) => $query->where('sales.payment_method', $method))
                    ->groupBy('sale_items.product_id');
                $sold = $soldQuery->pluck('total_qty', 'product_id')->map(fn ($quantity) => (int) $quantity)->all();

                return Product::active()->with('category')
                    ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
                    ->when($filters['stock_status'] !== 'all', fn ($query) => $this->applyStockStatus($query, $filters['stock_status']))
                    ->when($search, fn ($query) => $query->where(fn ($nested) => $nested->where('name', 'like', '%'.$search.'%')->orWhere('sku', 'like', '%'.$search.'%')))
                    ->orderBy('name')->get()
                    ->map(function (Product $product) use ($sold) {
                        $product->units_sold = $sold[$product->id] ?? 0;
                        $product->stock_value = (int) $product->stock * (int) $product->cost_price;

                        return $product;
                    });

            case 'sales':
            default:
                return $sales
                    ->when($search, fn ($query) => $query->where(fn ($nested) => $nested->where('receipt_no', 'like', '%'.$search.'%')->orWhere('payment_reference', 'like', '%'.$search.'%')))
                    ->withCount('items')->latest()->get();
        }
    }

    protected function applyStockStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'in' => $query->whereColumn('stock', '>', 'reorder_point'),
            'low' => $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'reorder_point'),
            'out' => $query->where('stock', '<=', 0),
            default => $query,
        };
    }

    protected function buildIncomeRows(Collection $sales, ?Carbon $from, ?Carbon $to, string $groupBy): Collection
    {
        if ($from === null) {
            if ($sales->isEmpty()) {
                return collect();
            }

            $from = $sales->min('created_at')->copy()->setTimezone(config('app.timezone'))->startOfDay();
            $to = $sales->max('created_at')->copy()->setTimezone(config('app.timezone'))->endOfDay();
        }

        $timezone = config('app.timezone');
        $bucketStart = fn (Carbon $date): Carbon => match ($groupBy) {
            'week' => $date->copy()->startOfWeek(),
            'month' => $date->copy()->startOfMonth(),
            default => $date->copy()->startOfDay(),
        };
        $groupedSales = $sales->groupBy(function (Sale $sale) use ($timezone, $bucketStart): string {
            return $bucketStart($sale->created_at->copy()->setTimezone($timezone))->toDateString();
        });

        $cursor = $bucketStart($from->copy());
        $lastBucket = $bucketStart($to->copy());
        $rows = collect();

        while ($cursor->lte($lastBucket)) {
            $bucketSales = $groupedSales->get($cursor->toDateString(), collect());
            $items = $bucketSales->flatMap->items;
            $profit = 0;

            foreach ($items as $item) {
                $cost = $item->cost_price ?? ($item->product ? (int) $item->product->cost_price : 0);
                $profit += ((int) $item->unit_price - $cost) * (int) $item->quantity;
            }

            $profit -= (int) $bucketSales->sum('discount_amount');
            $rows->push((object) [
                'date' => $cursor->toDateString(),
                'transactions' => $bucketSales->count(),
                'items' => (int) $items->sum('quantity'),
                'sales' => (int) $bucketSales->sum('total'),
                'profit' => $profit,
            ]);

            $cursor = match ($groupBy) {
                'week' => $cursor->addWeek(),
                'month' => $cursor->addMonth(),
                default => $cursor->addDay(),
            };
        }

        return $rows->sortByDesc('date')->values();
    }

    protected function paginateCollection(Collection $collection, Request $request, int $perPage = 10): LengthAwarePaginator
    {
        $page = max(1, (int) $request->query('page', 1));
        $items = $collection->forPage($page, $perPage)->values();

        return new LengthAwarePaginator($items, $collection->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $this->resolveFilters($request);
        [$from, $to, $rangeLabel] = $this->resolveRange($filters);
        $allRows = $this->buildRows($filters['type'], $from, $to, $filters);
        $rows = $this->paginateCollection($allRows, $request);
        $showing = $filters['type'] === 'stock'
            ? 'Current stock · '.number_format($allRows->count()).' products needing attention'
            : $this->rangeDescription($rangeLabel, $from, $to, $allRows->count());

        return view('reports.index', [
            ...$filters,
            'rows' => $rows,
            'categories' => Category::orderBy('name')->get(),
            'showing' => $showing,
            'summary' => $this->summaryForRows($filters['type'], $allRows),
        ]);
    }

    protected function rangeDescription(string $label, ?Carbon $from, ?Carbon $to, int $rowCount): string
    {
        if ($from === null || $to === null) {
            $first = Sale::orderBy('created_at')->first();
            $last = Sale::orderByDesc('created_at')->first();
            if (! $first || ! $last) {
                return $label.' · 0 rows';
            }
            $from = $first->created_at->copy()->setTimezone(config('app.timezone'))->startOfDay();
            $to = $last->created_at->copy()->setTimezone(config('app.timezone'))->endOfDay();
        }

        return 'Showing: '.$label.' · '.$from->format('M j, Y g:i A').' – '.$to->format('M j, Y g:i A').' · '.number_format($rowCount).' rows';
    }

    /** @return array<string, int> */
    protected function summaryForRows(string $type, Collection $rows): array
    {
        return match ($type) {
            'sales' => [
                'transactions' => $rows->count(),
                'items' => (int) $rows->sum('items_count'),
                'amount_paid' => (int) $rows->sum('amount_tendered'),
                'change' => (int) $rows->sum('change_given'),
                'revenue' => (int) $rows->sum('total'),
            ],
            'products' => [
                'products' => $rows->count(),
                'items' => (int) $rows->sum('qty_sold'),
                'gross_revenue' => (int) $rows->sum('revenue'),
            ],
            'income' => [
                'transactions' => (int) $rows->sum('transactions'),
                'items' => (int) $rows->sum('items'),
                'revenue' => (int) $rows->sum('sales'),
                'profit' => (int) $rows->sum('profit'),
            ],
            'inventory' => [
                'products' => $rows->count(),
                'stock' => (int) $rows->sum('stock'),
                'items' => (int) $rows->sum('units_sold'),
                'stock_value' => (int) $rows->sum('stock_value'),
            ],
            default => [
                'products' => $rows->count(),
                'stock' => (int) $rows->sum('stock'),
                'reorder_point' => (int) $rows->sum('reorder_point'),
                'out_of_stock' => $rows->where('stock', '<=', 0)->count(),
                'low_stock' => $rows->where('stock', '>', 0)->count(),
            ],
        };
    }

    protected function csvColumns(string $type): array
    {
        return match ($type) {
            'products' => ['Product', 'Category', 'Quantity Sold', 'Gross Revenue (centavos)'],
            'stock' => ['Product', 'Product ID', 'Category', 'Selling Price (centavos)', 'Stock', 'Reorder Point', 'Status'],
            'income' => ['Period', 'Transactions', 'Items Sold', 'Revenue (centavos)', 'Profit (centavos)'],
            'inventory' => ['Product', 'Product ID', 'Category', 'Unit Price (centavos)', 'Selling Price (centavos)', 'Units Sold', 'Current Stock', 'Status', 'Stock Value (centavos)'],
            default => ['Receipt No', 'Date and Time', 'Payment Method', 'Payment Reference', 'Items', 'Amount Paid (centavos)', 'Change (centavos)', 'Total (centavos)'],
        };
    }

    protected function csvRow(string $type, object $row): array
    {
        return match ($type) {
            'products' => [$row->name, $row->category, $row->qty_sold, $row->revenue],
            'stock' => [$row->name, $row->sku, $row->category?->name, $row->selling_price, $row->stock, $row->reorder_point, $row->stock <= 0 ? 'Out of Stock' : 'Low Stock'],
            'income' => [$row->date, $row->transactions, $row->items, $row->sales, $row->profit],
            'inventory' => [$row->name, $row->sku, $row->category?->name, $row->unit_price, $row->selling_price, $row->units_sold, $row->stock, $row->stock <= 0 ? 'Out of Stock' : ($row->stock <= $row->reorder_point ? 'Low Stock' : 'In Stock'), $row->stock_value],
            default => [$row->receipt_no, $row->created_at->copy()->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s'), $row->payment_method, $row->payment_reference, $row->items_count, $row->amount_tendered, $row->change_given, $row->total],
        };
    }

    protected function exportRowKey(string $type, object $row): string
    {
        return match ($type) {
            'products' => (string) $row->product_id,
            'income' => (string) $row->date,
            default => (string) $row->id,
        };
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->resolveFilters($request);
        $selectedRows = Validator::make($request->query(), [
            'selected' => ['sometimes', 'array', 'min:1'],
            'selected.*' => ['required', 'string', 'max:255'],
        ])->validate()['selected'] ?? null;
        [$from, $to] = $this->resolveRange($filters);
        $rows = $this->buildRows($filters['type'], $from, $to, $filters);

        if ($selectedRows !== null) {
            $selectedIds = array_fill_keys($selectedRows, true);
            $rows = $rows->filter(fn (object $row): bool => isset($selectedIds[$this->exportRowKey($filters['type'], $row)]))->values();
        }

        $columns = $this->csvColumns($filters['type']);
        $self = $this;
        $filename = 'aquitaine-'.$filters['type'].'-report.csv';

        return response()->streamDownload(function () use ($rows, $columns, $filters, $self): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            foreach ($rows as $row) {
                fputcsv($handle, $self->csvRow($filters['type'], $row));
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function print(Request $request): View
    {
        $filters = $this->resolveFilters($request);
        [$from, $to, $rangeLabel] = $this->resolveRange($filters);
        $rows = $this->buildRows($filters['type'], $from, $to, $filters);

        return view('reports.print', [
            ...$filters,
            'rows' => $rows,
            'summary' => $this->summaryForRows($filters['type'], $rows),
            'rangeLabel' => $rangeLabel,
        ]);
    }
}
