<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoidSaleRequest;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SaleVoidController extends Controller
{
    public function __invoke(VoidSaleRequest $request, Sale $sale): RedirectResponse
    {
        $user = $request->user();
        $voided = DB::transaction(function () use ($sale, $user, $request): bool {
            $lockedSale = Sale::query()->with('items')->lockForUpdate()->findOrFail($sale->id);
            if ($lockedSale->voided_at !== null) {
                return false;
            }

            $restoredItems = [];
            $unavailableItems = [];
            foreach ($lockedSale->items as $item) {
                $product = $item->product_id ? Product::query()->lockForUpdate()->find($item->product_id) : null;
                if (! $product) {
                    $unavailableItems[] = $item->product_name.' × '.$item->quantity.' (product record unavailable)';

                    continue;
                }

                $before = (int) $product->stock;
                $quantity = (int) $item->quantity;
                $product->increment('stock', $quantity);
                StockMovement::create([
                    'product_id' => $product->id,
                    'product_name' => $item->product_name,
                    'type' => 'sale_void',
                    'qty_change' => $quantity,
                    'stock_before' => $before,
                    'stock_after' => $before + $quantity,
                    'note' => 'Voided receipt '.$lockedSale->receipt_no,
                    'user_id' => $user->id,
                ]);
                $restoredItems[] = $item->product_name.' × '.$quantity;
            }

            $lockedSale->update([
                'voided_at' => now(config('app.timezone')),
                'voided_by' => $user->id,
                'voided_by_name' => $user->name,
                'void_reason' => $request->validated('reason'),
            ]);

            $details = 'Receipt: '.$lockedSale->receipt_no
                .' · Total reversed: '.format_peso($lockedSale->total)
                .' · Payment: '.$lockedSale->payment_method
                .($lockedSale->payment_reference ? ' · GCash Reference: '.$lockedSale->payment_reference : '')
                .' · Amount paid: '.format_peso($lockedSale->amount_tendered)
                .' · Change: '.format_peso($lockedSale->change_given)
                .' · Net sale amount reversed: '.format_peso($lockedSale->total)
                .($lockedSale->payment_method === 'GCash' ? ' · GCash refund: pending manual processing' : ' · Cash drawer: completed sale removed from expected net cash sales')
                .' · Reason: '.$request->validated('reason')
                .' · Stock restored: '.($restoredItems ? implode(', ', $restoredItems) : 'none')
                .($unavailableItems ? ' · Not restored: '.implode(', ', $unavailableItems) : '');
            AuditLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'action' => 'Voided sale',
                'details' => $details,
            ]);

            return true;
        });

        $returnRoute = $request->validated('return_to') === 'pos' ? 'pos.index' : 'sales.index';

        return redirect()->route($returnRoute)->with(
            $voided ? 'success' : 'error',
            $voided
                ? 'Sale '.$sale->receipt_no.' was voided. Stock was restored where the product record is available. Any GCash refund must be processed separately.'
                : 'This sale has already been voided.'
        );
    }
}
