<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $helpers = app_path('helpers.php');
        if (file_exists($helpers)) {
            require_once $helpers;
        }
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            try {
                $isCashier = auth()->user()?->isCashier() ?? false;
                $lowStockQuery = Product::active()
                    ->with('category')
                    ->whereColumn('stock', '<=', 'reorder_point')
                    ->orderBy('stock', 'asc');
                $lowStockCount = (clone $lowStockQuery)->count();
                $lowStock = $lowStockQuery->get();
                $expiringProducts = Product::active()
                    ->with('category')
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', today()->addDays(7)->endOfDay())
                    ->orderBy('expires_at')
                    ->get();
                $expirationCount = $expiringProducts->count();
                $adminNotifications = collect();
                $recentPurchases = collect();

                if ($isCashier) {
                    $adminNotifications = AuditLog::query()
                        ->where('role', 'admin')
                        ->whereIn('action', ['Added product', 'Adjusted stock', 'Updated product prices', 'Updated product expiration', 'Archived product', 'Added category', 'Renamed category', 'Archived category', 'Restored product', 'Restored category'])
                        ->latest()
                        ->get();
                    $notificationMode = 'admin_activity';
                    $roleNotificationCount = $adminNotifications->count();
                } else {
                    $recentPurchases = Sale::whereNull('voided_at')->with('items')->latest()->get();
                    $notificationMode = 'purchases';
                    $roleNotificationCount = $recentPurchases->count();
                }

                $view->with('lowStockCount', $lowStockCount);
                $view->with('lowStock', $lowStock);
                $view->with('expiringProducts', $expiringProducts);
                $view->with('recentPurchases', $recentPurchases);
                $view->with('notificationMode', $notificationMode);
                $view->with('notificationCount', $lowStockCount + $expirationCount + $roleNotificationCount);
                $view->with('adminNotifications', $adminNotifications);
            } catch (\Throwable $e) {
                $view->with('lowStockCount', 0);
                $view->with('lowStock', collect());
                $view->with('expiringProducts', collect());
                $view->with('recentPurchases', collect());
                $view->with('adminNotifications', collect());
                $view->with('notificationMode', 'purchases');
                $view->with('notificationCount', 0);
            }
        });
    }
}
