<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,cashier,owner'],
            'action' => ['nullable', 'string', 'max:255'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        if (! empty($filters['from']) && ! empty($filters['to']) && $filters['from'] > $filters['to']) {
            throw ValidationException::withMessages(['to' => 'The end date must be on or after the start date.']);
        }

        $timezone = config('app.timezone');
        $auditLogs = AuditLog::query()
            ->with('user')
            ->when(! $request->user()->canViewStoreReports(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('action', 'like', '%'.$search.'%')
                        ->orWhere('details', 'like', '%'.$search.'%');
                });
            })
            ->when($request->user()->canViewStoreReports() && ($filters['role'] ?? null), fn ($query) => $query->where('role', $filters['role']))
            ->when($filters['action'] ?? null, fn ($query, string $action) => $query->where('action', $action))
            ->when($filters['from'] ?? null, fn ($query, string $from) => $query->where('created_at', '>=', Carbon::createFromFormat('Y-m-d', $from, $timezone)->startOfDay()->utc()))
            ->when($filters['to'] ?? null, fn ($query, string $to) => $query->where('created_at', '<=', Carbon::createFromFormat('Y-m-d', $to, $timezone)->endOfDay()->utc()))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $auditLogs->getCollection()->transform(function (AuditLog $log): AuditLog {
            $log->setAttribute('processed_detail_parts', $this->processedDetailParts($log));

            return $log;
        });

        $actions = AuditLog::query()
            ->when(! $request->user()->canViewStoreReports(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('reports.audit-logs', compact('auditLogs', 'actions', 'filters'));
    }

    /** @return list<string> */
    private function processedDetailParts(AuditLog $log): array
    {
        $details = (string) $log->details;
        $segments = array_map('trim', explode(' · ', $details));

        if ($log->action === 'Completed sale') {
            $receipt = $this->detailValue($segments, 'Receipt:');
            $items = $this->detailValue($segments, 'Items:');
            $payment = $this->detailValue($segments, 'Payment:');
            $reference = $this->detailValue($segments, 'GCash Reference:');
            $total = $this->detailValue($segments, 'Total:');
            $amountPaid = $this->detailValue($segments, 'Amount Paid:');
            $change = $this->detailValue($segments, 'Change:');
            $items = preg_replace('/\s*@\s*₱[\d,.]+/', '', $items) ?? $items;

            return array_values(array_filter([
                $receipt !== '' ? 'Receipt '.$receipt : null,
                $items !== '' ? 'Items: '.$items : null,
                $payment.($reference !== '' ? ' · Ref '.$reference : ''),
                $total !== '' ? 'Total '.$total : null,
                $amountPaid !== '' ? 'Paid '.$amountPaid : null,
                $change !== '' && $change !== '₱0.00' ? 'Change '.$change : null,
            ]));
        }

        if ($log->action === 'Voided sale') {
            $receipt = $this->detailValue($segments, 'Receipt:');
            $payment = $this->detailValue($segments, 'Payment:');
            $reference = $this->detailValue($segments, 'GCash Reference:');
            $reversed = $this->detailValue($segments, 'Total reversed:');
            $amountPaid = $this->detailValue($segments, 'Amount paid:');
            $change = $this->detailValue($segments, 'Change:');
            $reason = $this->detailValue($segments, 'Reason:');
            $restored = $this->detailValue($segments, 'Stock restored:');

            return array_values(array_filter([
                $receipt !== '' ? 'Receipt '.$receipt : null,
                $payment.($reference !== '' ? ' · Ref '.$reference : ''),
                $reversed !== '' ? 'Reversed '.$reversed : null,
                $amountPaid !== '' ? 'Paid '.$amountPaid : null,
                $change !== '' && $change !== '₱0.00' ? 'Change '.$change : null,
                $reason !== '' ? 'Reason: '.$reason : null,
                $restored !== '' && $restored !== 'none' ? 'Stock returned: '.$restored : null,
            ]));
        }

        return $details === '' ? [] : $segments;
    }

    /** @param list<string> $segments */
    private function detailValue(array $segments, string $prefix): string
    {
        foreach ($segments as $segment) {
            if (str_starts_with($segment, $prefix)) {
                return trim(substr($segment, strlen($prefix)));
            }
        }

        return '';
    }
}
