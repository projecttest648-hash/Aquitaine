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
                if ($isCashier) {
                    $adminNotifications = AuditLog::query()
                        ->where('role', 'admin')
                        ->whereIn('action', ['Added product', 'Adjusted stock', 'Updated product prices', 'Added category', 'Renamed category', 'Restored product'])
                        ->latest()
                        ->get();

                    $view->with('notificationMode', 'admin_activity');
                    $view->with('notificationCount', $adminNotifications->count());
                    $view->with('adminNotifications', $adminNotifications);
                    $view->with('lowStockCount', 0);
                    $view->with('lowStock', collect());
                    $view->with('recentPurchases', collect());

                    return;
                }

                $query = Product::active()
                    ->whereColumn('stock', '<=', 'reorder_point')
                    ->orderBy('stock', 'asc');

                $view->with('lowStockCount', (clone $query)->count());
                $view->with('lowStock', $query->get());
                $recentPurchases = Sale::with('items')->latest()->get();
                $view->with('recentPurchases', $recentPurchases);
                $view->with('notificationMode', 'purchases');
                $view->with('notificationCount', (clone $query)->count() + $recentPurchases->count());
                $view->with('adminNotifications', collect());
            } catch (\Throwable $e) {
                $view->with('lowStockCount', 0);
                $view->with('lowStock', collect());
                $view->with('recentPurchases', collect());
                $view->with('adminNotifications', collect());
                $view->with('notificationMode', 'purchases');
                $view->with('notificationCount', 0);
            }
        });
    }
}
