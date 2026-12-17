<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoidSaleRequest;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SaleVoidController extends Controller
{
    public function __invoke(VoidSaleRequest $request, Sale $sale): RedirectResponse
    {
        $user = $request->user();
        $result = DB::transaction(function () use ($sale, $user, $request): string {
            $lockedSale = Sale::query()->with('items')->lockForUpdate()->findOrFail($sale->id);
            if ($lockedSale->voided_at !== null) {
                return 'already_voided';
            }

            $isRejection = $user->isAdmin() && $request->validated('decision') === 'reject';
            if (! $isRejection && ! $lockedSale->isWithinVoidWindow()) {
                return 'expired';
            }

            if ($user->isCashier()) {
                if ($lockedSale->void_requested_at !== null) {
                    return 'already_pending';
                }

                $reason = $request->validated('reason');
                $lockedSale->update([
                    'void_requested_at' => now(),
                    'void_request_reason' => $reason,
                ]);
                $this->log($user, 'Requested sale void', $lockedSale, $reason);

                return 'requested';
            }

            if ($lockedSale->void_requested_at === null) {
                return 'no_request';
            }

            $reason = $lockedSale->void_request_reason;
            if ($isRejection) {
                $this->log($user, 'Rejected sale void', $lockedSale, $reason);
                $lockedSale->update(['void_requested_at' => null, 'void_request_reason' => null]);

                return 'rejected';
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
                'void_reason' => $reason,
                'void_requested_at' => null,
                'void_request_reason' => null,
            ]);

            $details = 'Receipt: '.$lockedSale->receipt_no
                .' · Total reversed: '.format_peso($lockedSale->total)
                .' · Payment: '.$lockedSale->payment_method
                .($lockedSale->payment_reference ? ' · GCash Reference: '.$lockedSale->payment_reference : '')
                .' · Amount paid: '.format_peso($lockedSale->amount_tendered)
                .' · Change: '.format_peso($lockedSale->change_given)
                .' · Net sale amount reversed: '.format_peso($lockedSale->total)
                .($lockedSale->payment_method === 'GCash' ? ' · GCash refund: pending manual processing' : ' · Cash drawer: completed sale removed from expected net cash sales')
                .' · Reason: '.$reason
                .' · Stock restored: '.($restoredItems ? implode(', ', $restoredItems) : 'none')
                .($unavailableItems ? ' · Not restored: '.implode(', ', $unavailableItems) : '');
            AuditLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'action' => 'Voided sale',
                'details' => $details,
            ]);

            return 'voided';
        });

        $returnRoute = $request->validated('return_to') === 'pos' ? 'pos.index' : 'sales.index';

        $message = match ($result) {
            'requested' => 'Void request sent to the admin for receipt '.$sale->receipt_no.'.',
            'rejected' => 'Void request rejected. The sale is still completed.',
            'voided' => 'Sale '.$sale->receipt_no.' was voided. Available stock was restored.'
                .($sale->payment_method === 'GCash' ? ' Process the GCash refund separately.' : ''),
            'expired' => 'The void window has closed. A sale can only be voided on the day it was completed.',
            'already_pending' => 'This sale already has a pending void request.',
            'already_voided' => 'This sale has already been voided.',
            default => 'This sale has no pending void request.',
        };

        return redirect()->route($returnRoute)->with(
            in_array($result, ['requested', 'rejected', 'voided'], true) ? 'success' : 'error',
            $message
        );
    }

    private function log(User $user, string $action, Sale $sale, string $reason): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => $user->role,
            'action' => $action,
            'details' => 'Receipt: '.$sale->receipt_no.' · Total: '.format_peso($sale->total).' · Reason: '.$reason,
        ]);
    }
}
