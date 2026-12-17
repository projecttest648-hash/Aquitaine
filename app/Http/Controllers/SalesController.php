<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'payment' => ['nullable', 'in:Cash,GCash'],
            'search' => ['nullable', 'string', 'max:255'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'status' => ['nullable', 'in:all,active,voided,pending'],
        ]);

        $search = $filters['search'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $status = $filters['status'] ?? 'all';
        $timezone = config('app.timezone');

        $reportMode = $request->routeIs('cashier.reports');
        $isAdmin = $request->user()->isAdmin();
        $payment = $filters['payment'] ?? null;
        $salesQuery = Sale::query()
            ->when(! $request->user()->canViewStoreReports(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($payment, fn ($query) => $query->where('payment_method', $payment))
            ->when($status === 'pending', fn ($query) => $query->whereNotNull('void_requested_at')->whereNull('voided_at'))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('receipt_no', 'like', '%'.$search.'%')
                        ->orWhere('cashier_name', 'like', '%'.$search.'%')
                        ->orWhereHas('items', function ($itemQuery) use ($search) {
                            $itemQuery->where('product_name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($from, function ($q) use ($from, $timezone) {
                $q->where('created_at', '>=', Carbon::createFromFormat('!Y-m-d', $from, $timezone));
            })
            ->when($to, function ($q) use ($to, $timezone) {
                $q->where('created_at', '<', Carbon::createFromFormat('!Y-m-d', $to, $timezone)->addDay());
            })
            ->when($status === 'active', fn ($query) => $query->whereNull('voided_at'))
            ->when($status === 'voided', fn ($query) => $query->whereNotNull('voided_at'));

        $totalEarnings = (int) (clone $salesQuery)->whereNull('voided_at')->sum('total');
        $completedSalesCount = $reportMode ? (clone $salesQuery)->whereNull('voided_at')->count() : 0;
        $cashSales = $reportMode ? (int) (clone $salesQuery)->whereNull('voided_at')->where('payment_method', 'Cash')->sum('total') : 0;
        $gcashSales = $reportMode ? (int) (clone $salesQuery)->whereNull('voided_at')->where('payment_method', 'GCash')->sum('total') : 0;
        $sales = $salesQuery
            ->with(['user', 'items.product.category'])
            ->withCount('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search', 'from', 'to', 'status', 'totalEarnings', 'reportMode', 'isAdmin', 'payment', 'completedSalesCount', 'cashSales', 'gcashSales'));
    }
}
