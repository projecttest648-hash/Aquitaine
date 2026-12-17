<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCashierOpeningBalanceRequest;
use App\Models\AuditLog;
use App\Models\CashierOpeningBalance;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::active()->with('category')->orderBy('name')->get();
        $categories = Category::active()->orderBy('name')->get();
        $openingBalance = CashierOpeningBalance::query()
            ->where('user_id', Auth::id())
            ->whereDate('business_date', Carbon::today(config('app.timezone'))->toDateString())
            ->first();

        return view('pos.index', compact('products', 'categories', 'openingBalance'));
    }

    public function storeInitialBalance(StoreCashierOpeningBalanceRequest $request): RedirectResponse
    {
        $user = $request->user();
        $businessDate = Carbon::today(config('app.timezone'))->toDateString();
        $amountInCents = (int) round((float) $request->validated('initial_balance') * 100);

        [$wasCreated, $previousAmount] = DB::transaction(function () use ($user, $businessDate, $amountInCents): array {
            $openingBalance = CashierOpeningBalance::query()->firstOrCreate(
                ['user_id' => $user->id, 'business_date' => $businessDate],
                ['cashier_name' => $user->name, 'opening_balance' => $amountInCents],
            );
            $wasCreated = $openingBalance->wasRecentlyCreated;
            $previousAmount = (int) $openingBalance->opening_balance;
            $openingBalance->update([
                'cashier_name' => $user->name,
                'opening_balance' => $amountInCents,
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'action' => $wasCreated ? 'Recorded initial cash balance' : 'Updated initial cash balance',
                'details' => $wasCreated
                    ? 'Initial cash balance: '.format_peso($amountInCents).' · Business date: '.Carbon::parse($businessDate)->format('M d, Y')
                    : 'Initial cash balance replaced: '.format_peso($previousAmount).' → '.format_peso($amountInCents).' · Business date: '.Carbon::parse($businessDate)->format('M d, Y'),
            ]);

            return [$wasCreated, $previousAmount];
        });

        $message = $wasCreated
            ? 'Initial cash balance recorded. You can now process sales.'
            : 'Today’s initial cash balance was replaced from '.format_peso($previousAmount).' to '.format_peso($amountInCents).'.';

        return redirect()->route('pos.index')->with('success', $message);
    }

    public function checkout(Request $request)
    {
        $user = $request->user();
        $businessDate = Carbon::today(config('app.timezone'))->toDateString();
        $hasOpeningBalance = CashierOpeningBalance::query()
            ->where('user_id', $user->id)
            ->whereDate('business_date', $businessDate)
            ->exists();

        if (! $hasOpeningBalance) {
            return response()->json([
                'ok' => false,
                'message' => 'Add today’s initial cash balance before completing a sale.',
                'requires_initial_balance' => true,
            ], 422);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['Cash', 'GCash'])],
            'payment_reference' => ['nullable', 'required_if:payment_method,GCash', 'string', 'max:64'],
            'discount_type' => ['nullable', Rule::in(['PWD', 'Senior'])],
            'amount_tendered' => ['nullable', 'required_if:payment_method,Cash', 'integer', 'min:0'],
        ]);

        $products = [];
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            if (! $product || $product->archived) {
                return response()->json(['ok' => false, 'message' => 'Product not found or unavailable.'], 422);
            }
            if ($product->stock < $item['qty']) {
                return response()->json(['ok' => false, 'message' => 'Insufficient stock for '.$product->name.'.'], 422);
            }
            $products[] = [$product, (int) $item['qty']];
            $subtotal += (int) $product->selling_price * (int) $item['qty'];
        }

        $discountType = $validated['discount_type'] ?? null;
        $discountAmount = $discountType ? intdiv(($subtotal * 20) + 50, 100) : 0;
        $total = $subtotal - $discountAmount;
        $paymentMethod = $validated['payment_method'];
        $tendered = $paymentMethod === 'Cash' ? (int) $validated['amount_tendered'] : $total;
        if ($tendered < $total) {
            return response()->json(['ok' => false, 'message' => 'Amount Paid must be equal to or greater than the total price.'], 422);
        }
        $change = $paymentMethod === 'Cash' ? $tendered - $total : 0;

        $sale = DB::transaction(function () use ($products, $subtotal, $discountType, $discountAmount, $total, $tendered, $change, $paymentMethod, $validated) {
            $nextId = (int) (Sale::max('id') ?? 0) + 1;
            $receiptNo = 'AQ-'.str_pad($nextId, 5, '0', STR_PAD_LEFT);
            $user = Auth::user();

            $sale = Sale::create([
                'receipt_no' => $receiptNo,
                'user_id' => $user ? $user->id : null,
                'cashier_name' => $user ? $user->name : 'Unknown',
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentMethod === 'GCash' ? trim($validated['payment_reference']) : null,
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_amount' => $discountAmount,
                'total' => $total,
                'amount_tendered' => $tendered,
                'change_given' => $change,
            ]);

            $itemCount = 0;
            foreach ($products as [$product, $qty]) {
                $lineTotal = (int) $product->selling_price * $qty;
                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => (int) $product->selling_price,
                    'cost_price' => (int) $product->unit_price,
                    'line_total' => $lineTotal,
                ]);
                $itemCount += $qty;

                $before = (int) $product->stock;
                $product->decrement('stock', $qty);
                $after = $before - $qty;

                StockMovement::create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'type' => 'sale',
                    'qty_change' => -$qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'note' => 'Receipt '.$receiptNo,
                    'user_id' => $user ? $user->id : null,
                ]);
            }

            $processedItems = collect($products)
                ->map(fn (array $item): string => $item[0]->name.' × '.$item[1].' @ '.format_peso((int) $item[0]->selling_price))
                ->implode(', ');
            $saleDetails = 'Receipt: '.$sale->receipt_no.' · Items: '.$processedItems
                .' · Payment: '.$sale->payment_method
                .($sale->payment_reference ? ' · GCash Reference: '.$sale->payment_reference : '')
                .' · Subtotal: '.format_peso($sale->subtotal)
                .($sale->discount_amount > 0 ? ' · Discount ('.$sale->discount_type.'): '.format_peso($sale->discount_amount) : '')
                .' · Total: '.format_peso($sale->total)
                .' · Amount Paid: '.format_peso($sale->amount_tendered)
                .' · Change: '.format_peso($sale->change_given);
            AuditLog::create([
                'user_id' => $user?->id,
                'name' => $user?->name ?? 'Unknown',
                'role' => $user?->role ?? 'system',
                'action' => 'Completed sale',
                'details' => $saleDetails,
            ]);

            return $sale;
        });

        abort_unless($request->user()->canViewStoreReports() || (int) $request->user()->id === (int) $sale->user_id, 403);
        $sale->load('items');
        $purchasedProductIds = collect($products)->map(fn (array $item): int => $item[0]->id)->all();
        $lowStockQuery = Product::active()->whereColumn('stock', '<=', 'reorder_point')->orderBy('stock');
        $lowStockCount = (clone $lowStockQuery)->count();
        $lowStockItems = (clone $lowStockQuery)->get(['id', 'name', 'stock', 'reorder_point']);
        $purchasedLowStock = Product::active()
            ->whereIn('id', $purchasedProductIds)
            ->whereColumn('stock', '<=', 'reorder_point')
            ->orderBy('stock')
            ->pluck('name')
            ->values();

        return response()->json([
            'ok' => true,
            'receipt_no' => $sale->receipt_no,
            'subtotal' => $sale->subtotal,
            'discount_type' => $sale->discount_type,
            'discount_amount' => $sale->discount_amount,
            'total' => $sale->total,
            'change' => $sale->change_given,
            'amount_tendered' => $sale->amount_tendered,
            'payment_method' => $sale->payment_method,
            'payment_reference' => $sale->payment_reference,
            'cashier_name' => $sale->cashier_name,
            'created_at' => $sale->created_at->format('M d, Y · h:i A'),
            'sale_id' => $sale->id,
            'low_stock_count' => $lowStockCount,
            'low_stock_items' => $lowStockItems->map(fn (Product $product): array => [
                'name' => $product->name,
                'stock' => $product->stock,
                'reorder_point' => $product->reorder_point,
            ])->values(),
            'purchased_low_stock' => $purchasedLowStock,
            'purchase_count' => Sale::whereNull('voided_at')->count(),
            'purchase_notification' => [
                'receipt_no' => $sale->receipt_no,
                'cashier_name' => $sale->cashier_name,
                'created_at' => $sale->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A'),
                'items' => $sale->items->map(fn ($item): array => [
                    'name' => $item->product_name,
                    'quantity' => $item->quantity,
                ])->values(),
            ],
        ]);
    }

    public function receipt(Request $request, Sale $sale)
    {
        abort_unless($request->user()->canViewStoreReports() || (int) $request->user()->id === (int) $sale->user_id, 403);
        $sale->load('items');

        return view('pos.receipt', compact('sale'));
    }
}
