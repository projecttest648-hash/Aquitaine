<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tz = config('app.timezone');
        $todayStart = Carbon::today($tz);
        $todayEnd = Carbon::tomorrow($tz);

        $todaySalesQuery = Sale::where('created_at', '>=', $todayStart)
            ->where('created_at', '<', $todayEnd)
            ->whereNull('voided_at');
        $todaySales = (int) $todaySalesQuery->sum('total');
        $todayTransactions = (int) $todaySalesQuery->count();

        $selectedMonth = $request->query('month');
        try {
            $trendMonth = $selectedMonth
                ? Carbon::createFromFormat('!Y-m', $selectedMonth, $tz)
                : Carbon::now($tz);
        } catch (\Throwable) {
            $trendMonth = Carbon::now($tz);
        }
        if (! $trendMonth || ($selectedMonth && $trendMonth->format('Y-m') !== $selectedMonth)) {
            $trendMonth = Carbon::now($tz);
        }

        $monthStart = Carbon::now($tz)->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();
        $monthlySalesQuery = Sale::where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart)
            ->whereNull('voided_at');
        $monthlyRevenue = (int) $monthlySalesQuery->sum('total');
        $monthlyTransactions = (int) $monthlySalesQuery->count();

        $showWeeklyStats = $request->user()->canViewStoreReports();
        $weeklyRevenue = 0;
        $weeklyTransactions = 0;
        if ($showWeeklyStats) {
            $weekStart = $todayStart->copy()->startOfWeek(Carbon::MONDAY);
            $weeklyTotals = Sale::query()
                ->where('created_at', '>=', $weekStart)
                ->where('created_at', '<', $weekStart->copy()->addWeek())
                ->whereNull('voided_at')
                ->selectRaw('COALESCE(SUM(total), 0) as revenue, COUNT(*) as transactions')
                ->first();
            $weeklyRevenue = (int) $weeklyTotals->revenue;
            $weeklyTransactions = (int) $weeklyTotals->transactions;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'todayRevenue' => format_peso($todaySales),
                'todayTransactions' => number_format($todayTransactions),
                ...($showWeeklyStats ? [
                    'weeklyRevenue' => format_peso($weeklyRevenue),
                    'weeklyTransactions' => number_format($weeklyTransactions),
                ] : []),
                'monthlyRevenue' => format_peso($monthlyRevenue),
                'monthlyTransactions' => number_format($monthlyTransactions),
            ])->header('Cache-Control', 'no-store');
        }

        $todayItems = SaleItem::whereHas('sale', function ($q) use ($todayStart, $todayEnd) {
            $q->where('created_at', '>=', $todayStart)
                ->where('created_at', '<', $todayEnd)
                ->whereNull('voided_at');
        })->with(['product', 'sale'])->get();

        $todayProfit = 0;
        $discountedSales = [];
        foreach ($todayItems as $item) {
            $cost = $item->cost_price !== null && $item->cost_price > 0
                ? (int) $item->cost_price
                : (int) ($item->product?->unit_price ?? 0);
            $todayProfit += ((int) $item->unit_price - $cost) * (int) $item->quantity;
            if ($item->sale && ! isset($discountedSales[$item->sale_id])) {
                $todayProfit -= (int) $item->sale->discount_amount;
                $discountedSales[$item->sale_id] = true;
            }
        }

        $inventoryValue = (int) Product::active()->selectRaw('COALESCE(SUM(stock * unit_price), 0) as v')->value('v');
        $productCount = Product::active()->count();

        $lowStockQuery = Product::active()
            ->with('category')
            ->whereColumn('stock', '<=', 'reorder_point')
            ->orderBy('stock', 'asc');
        $lowStockCount = (clone $lowStockQuery)->count();
        $lowStock = $lowStockQuery->limit(5)->get();

        $bestSellers = SaleItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(line_total) as revenue'))
            ->whereHas('sale', fn ($query) => $query->whereNull('voided_at'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['name' => $r->product_name, 'qty_sold' => (int) $r->total_qty, 'revenue' => (int) $r->revenue])
            ->values()
            ->all();

        $recentSales = Sale::whereNull('voided_at')->withCount('items')->latest()->limit(6)->get();

        $trendLabels = [];
        $trendValues = [];
        $trendMonthStart = $trendMonth->copy()->startOfMonth();
        $nextTrendMonthStart = $trendMonthStart->copy()->addMonth();
        $salesInRange = Sale::where('created_at', '>=', $trendMonthStart)
            ->where('created_at', '<', $nextTrendMonthStart)
            ->whereNull('voided_at')
            ->get();
        $byDay = $salesInRange->groupBy(function ($sale) use ($tz) {
            return $sale->created_at->copy()->setTimezone($tz)->toDateString();
        });
        $cursor = $trendMonthStart->copy();
        while ($cursor->lt($nextTrendMonthStart)) {
            $key = $cursor->toDateString();
            $dayTotal = isset($byDay[$key]) ? (int) $byDay[$key]->sum('total') : 0;
            $trendLabels[] = $cursor->format('j');
            $trendValues[] = $dayTotal;
            $cursor->addDay();
        }

        return view('dashboard.index', compact(
            'todaySales', 'todayTransactions', 'showWeeklyStats', 'weeklyRevenue', 'weeklyTransactions', 'monthlyRevenue', 'monthlyTransactions', 'todayProfit', 'inventoryValue',
            'productCount', 'lowStockCount', 'lowStock', 'bestSellers',
            'recentSales', 'trendLabels', 'trendValues', 'trendMonthStart'
        ));
    }
}
