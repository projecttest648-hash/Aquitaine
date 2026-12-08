<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::active()->with('category')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('pos.index', compact('products', 'categories'));
    }

    public function checkout(Request $request)
    {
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
                    'cost_price' => (int) $product->cost_price,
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

            return $sale;
        });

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
            'purchase_count' => Sale::count(),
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

    public function receipt(Sale $sale)
    {
        $sale->load('items');

        return view('pos.receipt', compact('sale'));
    }
}
