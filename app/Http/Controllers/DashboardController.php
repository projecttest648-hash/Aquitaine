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

        $monthStart = Carbon::now($tz)->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();
        $monthlySalesQuery = Sale::where('created_at', '>=', $monthStart->copy()->utc())
            ->where('created_at', '<', $nextMonthStart->copy()->utc());
        $monthlyRevenue = (int) $monthlySalesQuery->sum('total');
        $monthlyTransactions = (int) $monthlySalesQuery->count();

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
            ->with('category')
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

        $trendLabels = [];
        $trendValues = [];
        $salesInRange = Sale::where('created_at', '>=', $monthStart->copy()->utc())
            ->where('created_at', '<', $nextMonthStart->copy()->utc())
            ->get();
        $byDay = $salesInRange->groupBy(function ($sale) use ($tz) {
            return $sale->created_at->copy()->setTimezone($tz)->toDateString();
        });
        $cursor = $monthStart->copy();
        while ($cursor->lt($nextMonthStart)) {
            $key = $cursor->toDateString();
            $dayTotal = isset($byDay[$key]) ? (int) $byDay[$key]->sum('total') : 0;
            $trendLabels[] = $cursor->format('j');
            $trendValues[] = $dayTotal;
            $cursor->addDay();
        }

        return view('dashboard.index', compact(
            'todaySales', 'todayTransactions', 'monthlyRevenue', 'monthlyTransactions', 'todayProfit', 'inventoryValue',
            'productCount', 'lowStockCount', 'lowStock', 'bestSellers',
            'recentSales', 'trendLabels', 'trendValues'
        ));
    }
}
