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
            'search' => ['nullable', 'string', 'max:255'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'status' => ['nullable', 'in:all,active,voided'],
        ]);

        $search = $filters['search'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $status = $filters['status'] ?? 'all';
        $timezone = config('app.timezone');

        $salesQuery = Sale::query()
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
                $q->where('created_at', '>=', Carbon::createFromFormat('!Y-m-d', $from, $timezone)->utc());
            })
            ->when($to, function ($q) use ($to, $timezone) {
                $q->where('created_at', '<', Carbon::createFromFormat('!Y-m-d', $to, $timezone)->addDay()->utc());
            })
            ->when($status === 'active', fn ($query) => $query->whereNull('voided_at'))
            ->when($status === 'voided', fn ($query) => $query->whereNotNull('voided_at'));

        $totalEarnings = (int) (clone $salesQuery)->whereNull('voided_at')->sum('total');
        $sales = $salesQuery
            ->with(['user', 'items.product.category'])
            ->withCount('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search', 'from', 'to', 'status', 'totalEarnings'));
    }
}
