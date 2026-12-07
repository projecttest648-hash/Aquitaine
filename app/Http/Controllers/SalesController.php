<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $from = $request->query('from');
        $to = $request->query('to');
        $tz = 'Asia/Manila';

        $sales = Sale::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('receipt_no', 'like', '%'.$search.'%')
                        ->orWhere('cashier_name', 'like', '%'.$search.'%');
                });
            })
            ->when($from, function ($q) use ($from, $tz) {
                $q->where('created_at', '>=', Carbon::parse($from, $tz)->startOfDay()->utc());
            })
            ->when($to, function ($q) use ($to, $tz) {
                $q->where('created_at', '<=', Carbon::parse($to, $tz)->endOfDay()->utc());
            })
            ->withCount('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search', 'from', 'to'));
    }
}
