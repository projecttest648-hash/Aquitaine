<?php

namespace Tests\Feature;

use App\Models\CashierOpeningBalance;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRevenueTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_sale_and_admin_void_update_revenue_stock_and_reports(): void
    {
        $this->travelTo(now(config('app.timezone'))->startOfDay()->addHours(20));
        $cashier = User::factory()->create();
        CashierOpeningBalance::factory()->create(['user_id' => $cashier->id]);
        $category = Category::query()->create(['name' => 'Test category']);
        $product = Product::query()->create([
            'name' => 'Test item',
            'sku' => 'TEST-REVENUE',
            'category_id' => $category->id,
            'selling_price' => 1500,
            'unit_price' => 1000,
            'cost_price' => 1000,
            'stock' => 2,
        ]);

        $this->actingAs($cashier)->getJson(route('dashboard'))
            ->assertOk()->assertJsonPath('todayRevenue', format_peso(0));

        $this->postJson(route('pos.checkout'), [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'payment_method' => 'Cash',
            'amount_tendered' => 2000,
        ])->assertSuccessful()->assertJsonPath('ok', true);

        $this->getJson(route('dashboard'))->assertOk()
            ->assertJsonPath('todayRevenue', format_peso(1500))
            ->assertJsonPath('todayTransactions', '1');

        $this->assertSame(1, $product->refresh()->stock);

        $sale = Sale::query()->sole();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('sales.void', $sale), [
            'reason' => 'Wrong item entered',
            'decision' => 'approve',
        ])->assertSessionHas('success');
        $this->assertNotNull($sale->refresh()->void_requested_at);
        $this->assertNull($sale->voided_at);
        $this->assertSame(1, $product->refresh()->stock);
        $this->getJson(route('dashboard'))->assertJsonPath('todayRevenue', format_peso(1500));
        $this->get(route('cashier.reports'))->assertViewHas('totalEarnings', 1500);

        $this->actingAs($admin)
            ->get(route('sales.index', ['status' => 'pending']))
            ->assertSee('Wrong item entered')
            ->assertSee('Approve Void');

        $this->post(route('sales.void', $sale), ['decision' => 'approve'])->assertSessionHas('success');
        $this->assertSame($admin->id, $sale->refresh()->voided_by);
        $this->assertSame(2, $product->refresh()->stock);

        $this->getJson(route('dashboard'))->assertJsonPath('todayRevenue', format_peso(0));
        $this->get(route('reports.index', ['type' => 'sales']))
            ->assertViewHas('summary', fn (array $summary) => $summary['revenue'] === 0
                && $summary['voided_transactions'] === 1
                && $summary['voided_amount_reversed'] === 1500);
        $this->actingAs($cashier)->get(route('cashier.reports'))->assertViewHas('totalEarnings', 0);

        $this->postJson(route('pos.checkout'), [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'payment_method' => 'Cash',
            'amount_tendered' => 2000,
        ])->assertJsonPath('ok', true);
        $pendingSale = Sale::query()->whereNull('voided_at')->sole();
        $this->post(route('sales.void', $pendingSale), ['reason' => 'Wrong item entered'])->assertSessionHas('success');

        $this->travelTo(now(config('app.timezone'))->addDay()->startOfDay());
        $expiredMessage = 'The void window has closed. A sale can only be voided on the day it was completed.';
        $this->post(route('sales.void', $pendingSale), ['reason' => 'Wrong item entered'])
            ->assertSessionHas('error', $expiredMessage);
        $this->actingAs($admin)->post(route('sales.void', $pendingSale), ['decision' => 'approve'])
            ->assertSessionHas('error', $expiredMessage);
        $this->assertNull($pendingSale->refresh()->voided_at);
        $this->assertSame(1, $product->refresh()->stock);
    }
}
