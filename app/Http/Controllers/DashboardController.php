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
        $tz = 'Asia/Manila';
        $todayStart = Carbon::today($tz);
        $todayEnd = Carbon::tomorrow($tz);

        $todaySalesQuery = Sale::whereBetween('created_at', [$todayStart->copy()->utc(), $todayEnd->copy()->utc()]);
        $todaySales = (int) $todaySalesQuery->sum('total');
        $todayTransactions = (int) $todaySalesQuery->count();

        $todayItems = SaleItem::whereHas('sale', function ($q) use ($todayStart, $todayEnd) {
            $q->whereBetween('created_at', [$todayStart->copy()->utc(), $todayEnd->copy()->utc()]);
        })->with(['product', 'sale'])->get();

        $todayProfit = 0;
        $discountedSales = [];
        foreach ($todayItems as $item) {
            $cost = $item->cost_price ?? ($item->product ? (int) $item->product->cost_price : 0);
            $todayProfit += ((int) $item->unit_price - $cost) * (int) $item->quantity;
            if ($item->sale && ! isset($discountedSales[$item->sale_id])) {
                $todayProfit -= (int) $item->sale->discount_amount;
                $discountedSales[$item->sale_id] = true;
            }
        }

        $inventoryValue = (int) Product::active()->selectRaw('COALESCE(SUM(stock * cost_price), 0) as v')->value('v');
        $productCount = Product::active()->count();

        $lowStockQuery = Product::active()
            ->whereColumn('stock', '<=', 'reorder_point')
            ->orderBy('stock', 'asc');
        $lowStockCount = (clone $lowStockQuery)->count();
        $lowStock = $lowStockQuery->limit(5)->get();

        $bestSellers = SaleItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(line_total) as revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['name' => $r->product_name, 'qty_sold' => (int) $r->total_qty, 'revenue' => (int) $r->revenue])
            ->values()
            ->all();

        $recentSales = Sale::withCount('items')->latest()->limit(6)->get();

        $monthInput = $request->query('month', Carbon::now($tz)->format('Y-m'));
        try {
            $monthStart = Carbon::createFromFormat('Y-m', $monthInput, $tz)->startOfMonth();
        } catch (\Throwable $e) {
            $monthStart = Carbon::now($tz)->startOfMonth();
            $monthInput = $monthStart->format('Y-m');
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        $trendLabels = [];
        $trendValues = [];
        $trendTotal = 0;
        $salesInRange = Sale::whereBetween('created_at', [$monthStart->copy()->utc(), $monthEnd->copy()->utc()])->get();
        $byDay = $salesInRange->groupBy(function ($sale) use ($tz) {
            return $sale->created_at->copy()->setTimezone($tz)->toDateString();
        });
        $cursor = $monthStart->copy();
        while ($cursor->lte($monthEnd)) {
            $key = $cursor->toDateString();
            $dayTotal = isset($byDay[$key]) ? (int) $byDay[$key]->sum('total') : 0;
            $trendLabels[] = $cursor->format('j');
            $trendValues[] = $dayTotal;
            $trendTotal += $dayTotal;
            $cursor->addDay();
        }

        $monthLabel = $monthStart->format('F Y');

        return view('dashboard.index', compact(
            'todaySales', 'todayTransactions', 'todayProfit', 'inventoryValue',
            'productCount', 'lowStockCount', 'lowStock', 'bestSellers',
            'recentSales', 'trendLabels', 'trendValues', 'trendTotal', 'monthInput', 'monthLabel'
        ));
    }
}
