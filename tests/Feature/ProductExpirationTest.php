<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductExpirationTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_product_is_archived_hidden_from_pos_and_shown_in_both_notification_bells(): void
    {
        $this->travelTo(now(config('app.timezone'))->startOfDay()->addHours(12));
        $cashier = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::query()->create(['name' => 'Test category']);
        $product = Product::query()->create([
            'name' => 'Expiration test product',
            'sku' => 'TEST-EXPIRATION',
            'category_id' => $category->id,
            'selling_price' => 1500,
            'unit_price' => 1000,
            'cost_price' => 1000,
            'stock' => 5,
            'expires_at' => today(),
        ]);

        $this->actingAs($cashier)->get(route('pos.index'))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => $products->contains($product));

        $this->travelTo(now(config('app.timezone'))->addDay()->startOfDay());

        $this->get(route('pos.index'))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => ! $products->contains($product))
            ->assertSeeInOrder(['Expired Stock', $product->name, 'EXPIRED', '5 in archive']);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'archived' => true,
            'stock' => 5,
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Expired Stock', $product->name, 'EXPIRED', '5 in archive']);

        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertViewHas('archivedProducts', fn ($products) => $products->contains($product));
    }
}
