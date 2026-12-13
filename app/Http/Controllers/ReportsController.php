<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CashierOpeningBalance;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    /** @return array<string, mixed> */
    protected function resolveFilters(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'type' => ['nullable', Rule::in(['sales', 'products', 'stock', 'income', 'inventory', 'out_of_stock', 'low_stock', 'trend'])],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', Rule::in(['Cash', 'GCash'])],
            'cashier' => ['nullable', 'string', 'max:255'],
            'sale_status' => ['nullable', Rule::in(['active', 'voided', 'all'])],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'stock_status' => ['nullable', Rule::in(['all', 'in', 'low', 'out'])],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (! $validator->errors()->hasAny(['from', 'to'])) {
                $now = Carbon::now(config('app.timezone'));
                $start = $request->query('from')
                    ? Carbon::createFromFormat('Y-m-d', $request->query('from'), config('app.timezone'))->startOfDay()
                    : $now->copy()->subDays(6)->startOfDay();
                $end = $request->query('to')
                    ? Carbon::createFromFormat('Y-m-d', $request->query('to'), config('app.timezone'))->endOfDay()
                    : $now->copy()->endOfDay();

                if ($end->lt($start)) {
                    $validator->errors()->add('to', 'The end date must be on or after the start date.');
                }
            }

        });

        $filters = $validator->validate();
        $requestedType = $filters['type'] ?? 'sales';
        $filters['type'] = match ($requestedType) {
            'out_of_stock', 'low_stock' => 'stock',
            'trend' => 'income',
            default => $filters['type'] ?? 'sales',
        };
        $filters['stock_status'] = match ($requestedType) {
            'out_of_stock' => 'out',
            'low_stock' => 'low',
            default => $filters['stock_status'] ?? 'all',
        };
        $filters['sort_by'] = 'quantity';
        $filters['group_by'] = $filters['type'] === 'income' ? 'week' : 'day';
        foreach (['search', 'payment_method', 'cashier', 'category', 'from', 'to'] as $optionalFilter) {
            $filters[$optionalFilter] = $filters[$optionalFilter] ?? null;
        }
        $filters['sale_status'] = $filters['sale_status'] ?? 'all';

        return $filters;
    }

    /** @return array{0: ?Carbon, 1: ?Carbon, 2: string} */
    protected function resolveRange(array $filters): array
    {
        $timezone = config('app.timezone');
        $now = Carbon::now($timezone);

        $from = $filters['from']
            ? Carbon::createFromFormat('Y-m-d', $filters['from'], $timezone)->startOfDay()
            : $now->copy()->subDays(6)->startOfDay();
        $to = $filters['to']
            ? Carbon::createFromFormat('Y-m-d', $filters['to'], $timezone)->endOfDay()
            : $now->copy()->endOfDay();

        return [$from, $to, 'Selected Dates'];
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
                ->when($type === 'sales' && $filters['sale_status'] === 'active', fn ($query) => $query->whereNull('voided_at'))
                ->when($type === 'sales' && $filters['sale_status'] === 'voided', fn ($query) => $query->whereNotNull('voided_at'))
                ->when($type === 'income', fn ($query) => $query->whereNull('voided_at'))
                ->when($type === 'sales' && $filters['cashier'] !== null, function ($query) use ($filters): void {
                    $query->where(function ($query) use ($filters): void {
                        $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', $filters['cashier']))
                            ->orWhere(fn ($fallbackQuery) => $fallbackQuery->whereNull('user_id')->where('cashier_name', $filters['cashier']));
                    });
                })
                ->when($type === 'sales', fn ($query) => $query->with('user:id,name'));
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
                    ->whereNull('sales.voided_at')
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
                    ->whereNull('sales.voided_at')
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
                        $product->stock_value = (int) $product->stock * (int) $product->unit_price;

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
                $cost = $item->cost_price !== null && $item->cost_price > 0
                    ? (int) $item->cost_price
                    : (int) ($item->product?->unit_price ?? 0);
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
        $summary = $this->summaryForRows($filters['type'], $allRows);
        $dailyCashBreakdown = collect();

        if ($filters['type'] === 'sales') {
            if ($filters['payment_method'] !== 'GCash') {
                $dailyCashBreakdown = $this->cashReconciliation($allRows, $filters, $from, $to);
                $summary = array_merge($summary, $this->cashSummaryForLatestDay($dailyCashBreakdown));
            }
        }
        $showing = $filters['type'] === 'stock'
            ? 'Current stock · '.number_format($allRows->count()).' products needing attention'
            : $this->rangeDescription($rangeLabel, $from, $to, $allRows->count());

        return view('reports.index', [
            ...$filters,
            'rows' => $rows,
            'categories' => Category::orderBy('name')->get(),
            'cashiers' => User::query()->whereIn('role', ['admin', 'cashier'])->orderBy('name')->pluck('name'),
            'showing' => $showing,
            'summary' => $summary,
            'dailyCashBreakdown' => $dailyCashBreakdown,
        ]);
    }

    /** @param Collection<int, Sale> $cashSales
     * @param  Collection<int, CashierOpeningBalance>  $openingBalances
     * @return Collection<int, object{date: string, cashier_name: string, opening_balance: int, cash_sales: int, expected_cash: int}>
     */
    protected function dailyCashBreakdown(Collection $cashSales, Collection $openingBalances): Collection
    {
        $groups = [];
        $groupKey = static fn (string $date, ?int $userId, string $cashierName): string => $date.'|'.($userId ? 'user:'.$userId : 'name:'.$cashierName);

        foreach ($openingBalances as $openingBalance) {
            $date = $openingBalance->business_date->toDateString();
            $key = $groupKey($date, (int) $openingBalance->user_id, $openingBalance->cashier_name);
            $groups[$key] = [
                'date' => $date,
                'cashier_name' => $openingBalance->cashier_name,
                'opening_balance' => (int) $openingBalance->opening_balance,
                'cash_sales' => 0,
            ];
        }

        foreach ($cashSales as $sale) {
            $date = $sale->created_at->timezone(config('app.timezone'))->toDateString();
            $key = $groupKey($date, $sale->user_id ? (int) $sale->user_id : null, $sale->cashier_name);
            $groups[$key] ??= [
                'date' => $date,
                'cashier_name' => $sale->cashier_name,
                'opening_balance' => 0,
                'cash_sales' => 0,
            ];
            $groups[$key]['cash_sales'] += (int) $sale->total;
        }

        return collect($groups)
            ->map(fn (array $row): object => (object) [...$row, 'expected_cash' => $row['cash_sales'] + $row['opening_balance']])
            ->sortByDesc('date')
            ->values();
    }

    protected function cashReconciliation(Collection $sales, array $filters, Carbon $from, Carbon $to): Collection
    {
        $cashSales = $sales->filter(fn (Sale $sale): bool => $sale->payment_method === 'Cash' && $sale->voided_at === null);
        $openingBalances = CashierOpeningBalance::query()
            ->whereBetween('business_date', [$from->toDateString(), $to->toDateString()])
            ->when($filters['cashier'], fn ($query, string $cashierName) => $query->where('cashier_name', $cashierName))
            ->get();

        return $this->dailyCashBreakdown($cashSales, $openingBalances);
    }

    /** @return array{cash_sales: int, initial_cash_balance: int, expected_cash_in_drawer: int} */
    protected function cashSummaryForLatestDay(Collection $dailyCashBreakdown): array
    {
        $latestDate = $dailyCashBreakdown->first()?->date;
        $latestDay = $latestDate
            ? $dailyCashBreakdown->where('date', $latestDate)
            : collect();

        return [
            'cash_sales' => (int) $latestDay->sum('cash_sales'),
            'initial_cash_balance' => (int) $latestDay->sum('opening_balance'),
            'expected_cash_in_drawer' => (int) $latestDay->sum('expected_cash'),
        ];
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

        return 'Showing: '.$label.' · '.$from->format('M j, Y').' – '.$to->format('M j, Y').' · '.number_format($rowCount).' rows';
    }

    /** @return array<string, int> */
    protected function summaryForRows(string $type, Collection $rows): array
    {
        return match ($type) {
            'sales' => [
                'transactions' => $rows->whereNull('voided_at')->count(),
                'items' => (int) $rows->whereNull('voided_at')->sum('items_count'),
                'amount_paid' => (int) $rows->whereNull('voided_at')->sum('amount_tendered'),
                'change' => (int) $rows->whereNull('voided_at')->sum('change_given'),
                'revenue' => (int) $rows->whereNull('voided_at')->sum('total'),
                'voided_transactions' => $rows->whereNotNull('voided_at')->count(),
                'voided_amount_reversed' => (int) $rows->whereNotNull('voided_at')->sum('total'),
            ],
            'products' => [
                'products' => $rows->count(),
                'items' => (int) $rows->sum('qty_sold'),
                'gross_revenue' => (int) $rows->sum('revenue'),
            ],
            'income' => [
                'weekly_transactions' => (int) $rows->sum('transactions'),
                'items' => (int) $rows->sum('items'),
                'weekly_revenue' => (int) $rows->sum('sales'),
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
            'products' => ['Product', 'Category', 'Quantity Sold', 'Total Amount (centavos)'],
            'stock' => ['Product', 'Product ID', 'Category', 'Selling Price (centavos)', 'Stock', 'Reorder Point', 'Status'],
            'income' => ['Period', 'Transactions', 'Items Sold', 'Revenue (centavos)', 'Profit (centavos)'],
            'inventory' => ['Product', 'Product ID', 'Category', 'Unit Price (centavos)', 'Selling Price (centavos)', 'Units Sold', 'Current Stock', 'Status', 'Stock Value (centavos)'],
            default => ['Receipt No', 'Date', 'Cashier Name', 'Payment Method', 'Payment Reference', 'Items', 'Amount Paid (centavos)', 'Change (centavos)', 'Total (centavos)', 'Status', 'Voided At', 'Void Reason', 'Voided By'],
        };
    }

    protected function csvRow(string $type, object $row): array
    {
        return match ($type) {
            'products' => [$row->name, $row->category, $row->qty_sold, $row->revenue],
            'stock' => [$row->name, $row->sku, $row->category?->name, $row->selling_price, $row->stock, $row->reorder_point, $row->stock <= 0 ? 'Out of Stock' : 'Low Stock'],
            'income' => [$row->date, $row->transactions, $row->items, $row->sales, $row->profit],
            'inventory' => [$row->name, $row->sku, $row->category?->name, $row->unit_price, $row->selling_price, $row->units_sold, $row->stock, $row->stock <= 0 ? 'Out of Stock' : ($row->stock <= $row->reorder_point ? 'Low Stock' : 'In Stock'), $row->stock_value],
            default => [$row->receipt_no, $row->created_at->copy()->setTimezone(config('app.timezone'))->format('Y-m-d'), $row->cashier_name, $row->payment_method, $row->payment_reference, $row->items_count, $row->amount_tendered, $row->change_given, $row->total, $row->voided_at ? 'VOIDED' : 'COMPLETED', $row->voided_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s'), $row->void_reason, $row->voided_by_name],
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

        $dailyCashBreakdown = collect();
        if ($filters['type'] === 'sales' && $filters['payment_method'] !== 'GCash' && $selectedRows === null) {
            [$dailyCashBreakdown] = $this->cashReconciliation($rows, $filters, $from, $to);
        }

        $this->recordReportEvent($request, $filters, $rows, 'Exported CSV report');

        $columns = $this->csvColumns($filters['type']);
        $self = $this;
        $filename = 'aquitaine-'.$filters['type'].'-report.csv';
        $exportedAt = now(config('app.timezone'))->format('M d, Y h:i A');
        $exportedBy = $request->user()->name;

        return response()->streamDownload(function () use ($rows, $columns, $filters, $self, $exportedAt, $exportedBy, $dailyCashBreakdown): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['AQUITIANE']);
            fputcsv($handle, ['Integrated Retail Sales and Inventory Management System · Divine Word College of Calapan']);
            fputcsv($handle, ['Report', ucfirst($filters['type'])]);
            fputcsv($handle, ['Exported At', $exportedAt]);
            fputcsv($handle, ['Exported By', $exportedBy]);
            fputcsv($handle, []);
            fputcsv($handle, $columns);
            foreach ($rows as $row) {
                fputcsv($handle, $self->csvRow($filters['type'], $row));
            }
            if ($dailyCashBreakdown->isNotEmpty()) {
                fputcsv($handle, []);
                fputcsv($handle, ['Daily Cash Summary']);
                fputcsv($handle, ['Date', 'Cashier Name', 'Initial Cash Balance (centavos)', 'Cash Sales (centavos)', 'Expected Cash in Drawer (centavos)']);
                foreach ($dailyCashBreakdown as $cashDay) {
                    fputcsv($handle, [$cashDay->date, $cashDay->cashier_name, $cashDay->opening_balance, $cashDay->cash_sales, $cashDay->expected_cash]);
                }
            }
            fputcsv($handle, []);
            fputcsv($handle, ['Exported At', $exportedAt]);
            fputcsv($handle, ['Exported By', $exportedBy]);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [$filters, $rows] = $this->resolveExportRows($request);
        $this->recordReportEvent($request, $filters, $rows, 'Exported Excel report');
        $columns = $this->csvColumns($filters['type']);
        $exportedAt = now(config('app.timezone'))->format('M d, Y h:i A');
        $exportedBy = $request->user()->name;
        $logo = 'data:image/png;base64,'.base64_encode((string) file_get_contents(public_path('images/logo.png')));
        $filename = 'aquitaine-'.$filters['type'].'-report.xls';
        $self = $this;
        [$from, $to] = $this->resolveRange($filters);
        $dailyCashBreakdown = collect();
        if ($filters['type'] === 'sales') {
            $summary['cash_sales'] = (int) $rows
                ->where('payment_method', 'Cash')
                ->sum('total');
        }

        if ($filters['type'] === 'sales' && $filters['payment_method'] !== 'GCash' && ! $request->filled('selected')) {
            [$dailyCashBreakdown] = $this->cashReconciliation($rows, $filters, $from, $to);
        }

        return response()->streamDownload(function () use ($filters, $rows, $columns, $exportedAt, $exportedBy, $logo, $self, $dailyCashBreakdown): void {
            echo '<!doctype html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;color:#173335}table{border-collapse:collapse;width:100%}th,td{border:1px solid #d5dfdf;padding:7px;text-align:left}th{background:#e9f2f1}h1{margin-bottom:4px}.meta{color:#5d7070;font-size:12px}</style></head><body>';
            echo '<table><tr><td colspan="'.count($columns).'"><img src="'.$logo.'" alt="AQUITIANE" width="64" height="64"><h1>AQUITIANE · '.e(ucfirst($filters['type'])).' Report</h1><div class="meta">Integrated Retail Sales and Inventory Management System · Divine Word College of Calapan</div></td></tr>';
            echo '<tr><td colspan="'.count($columns).'">Exported at: '.e($exportedAt).' · Exported by: '.e($exportedBy).'</td></tr></table><br>';
            $stockGroups = match (true) {
                $filters['type'] !== 'stock' => ['' => $rows],
                $filters['stock_status'] === 'out' => ['Out of Stock' => $rows],
                $filters['stock_status'] === 'low' => ['Low Stock' => $rows],
                default => [
                    'Out of Stock' => $rows->filter(fn (object $row): bool => $row->stock <= 0),
                    'Low Stock' => $rows->filter(fn (object $row): bool => $row->stock > 0),
                ],
            };
            foreach ($stockGroups as $groupName => $groupRows) {
                echo '<table>';
                if ($groupName !== '') {
                    echo '<tr><th colspan="'.count($columns).'">'.e($groupName).'</th></tr>';
                }
                echo '<thead><tr>';
                foreach ($columns as $column) {
                    echo '<th>'.e($column).'</th>';
                }
                echo '</tr></thead><tbody>';
                foreach ($groupRows as $row) {
                    echo '<tr>';
                    foreach ($self->csvRow($filters['type'], $row) as $value) {
                        echo '<td>'.e((string) $value).'</td>';
                    }
                    echo '</tr>';
                }
                echo '</tbody></table><br>';
            }
            if ($dailyCashBreakdown->isNotEmpty()) {
                echo '<table><tr><th colspan="5">Daily Cash Summary</th></tr><thead><tr><th>Date</th><th>Cashier Name</th><th>Initial Cash Balance (centavos)</th><th>Cash Sales (centavos)</th><th>Expected Cash in Drawer (centavos)</th></tr></thead><tbody>';
                foreach ($dailyCashBreakdown as $cashDay) {
                    echo '<tr><td>'.e($cashDay->date).'</td><td>'.e($cashDay->cashier_name).'</td><td>'.e((string) $cashDay->opening_balance).'</td><td>'.e((string) $cashDay->cash_sales).'</td><td>'.e((string) $cashDay->expected_cash).'</td></tr>';
                }
                echo '</tbody></table><br>';
            }
            echo '<div class="meta">Exported at: '.e($exportedAt).' · Exported by: '.e($exportedBy).'</div></body></html>';
        }, $filename, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->printReportData($request);
        $this->recordReportEvent($request, $data, $data['rows'], 'Exported PDF report');

        return Pdf::loadView('reports.print', $data)
            ->setPaper('a4', 'landscape')
            ->download('aquitaine-'.$data['type'].'-report.pdf');
    }

    public function print(Request $request): View
    {
        $data = $this->printReportData($request);
        $this->recordReportEvent($request, $data, $data['rows'], 'Printed report');

        return view('reports.print', $data);
    }

    /** @param array<string, mixed> $filters */
    protected function recordReportEvent(Request $request, array $filters, Collection $rows, string $action): void
    {
        $user = $request->user();
        $details = 'Report: '.ucfirst($filters['type']).' · Rows: '.number_format($rows->count());
        if ($filters['from'] ?? null) {
            $details .= ' · From: '.Carbon::parse($filters['from'])->format('M d, Y');
        }
        if ($filters['to'] ?? null) {
            $details .= ' · To: '.Carbon::parse($filters['to'])->format('M d, Y');
        }
        if ($filters['payment_method'] ?? null) {
            $details .= ' · Payment: '.$filters['payment_method'];
        }
        if ($filters['cashier'] ?? null) {
            $details .= ' · Cashier: '.$filters['cashier'];
        }
        if ($request->filled('selected')) {
            $details .= ' · Selected rows: '.number_format(count($request->query('selected', [])));
        } else {
            $details .= ' · Scope: all filtered rows';
        }

        AuditLog::create([
            'user_id' => $user?->id,
            'name' => $user?->name ?? 'Unknown',
            'role' => $user?->role ?? 'system',
            'action' => $action,
            'details' => $details,
        ]);
    }

    /** @return array<string, mixed> */
    protected function printReportData(Request $request): array
    {
        [$filters, $rows] = $this->resolveExportRows($request);
        [$from, $to, $rangeLabel] = $this->resolveRange($filters);
        $summary = $this->summaryForRows($filters['type'], $rows);
        $dailyCashBreakdown = collect();

        if ($filters['type'] === 'sales' && $filters['payment_method'] !== 'GCash' && ! $request->filled('selected')) {
            $dailyCashBreakdown = $this->cashReconciliation($rows, $filters, $from, $to);
            $summary = array_merge($summary, $this->cashSummaryForLatestDay($dailyCashBreakdown));
        }

        return [
            ...$filters,
            'rows' => $rows,
            'summary' => $summary,
            'dailyCashBreakdown' => $dailyCashBreakdown,
            'rangeLabel' => $rangeLabel,
            'exportedAt' => now(config('app.timezone')),
            'exportedBy' => $request->user()->name,
            'logoDataUri' => 'data:image/png;base64,'.base64_encode((string) file_get_contents(public_path('images/logo.png'))),
            'from' => $from,
            'to' => $to,
        ];
    }

    /** @return array{0: array<string, mixed>, 1: Collection<int, object>} */
    protected function resolveExportRows(Request $request): array
    {
        $filters = $this->resolveFilters($request);
        [$from, $to] = $this->resolveRange($filters);
        $selectedRows = Validator::make($request->query(), [
            'selected' => ['sometimes', 'array', 'min:1'],
            'selected.*' => ['required', 'string', 'max:255'],
        ])->validate()['selected'] ?? null;
        $rows = $this->buildRows($filters['type'], $from, $to, $filters);

        if ($selectedRows !== null) {
            $selectedIds = array_fill_keys($selectedRows, true);
            $rows = $rows->filter(fn (object $row): bool => isset($selectedIds[$this->exportRowKey($filters['type'], $row)]))->values();
        }

        return [$filters, $rows];
    }
}
