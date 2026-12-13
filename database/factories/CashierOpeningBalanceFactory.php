<?php

namespace Database\Factories;

use App\Models\CashierOpeningBalance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashierOpeningBalance>
 */
class CashierOpeningBalanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'cashier']),
            'cashier_name' => fake()->name(),
            'business_date' => now(config('app.timezone'))->toDateString(),
            'opening_balance' => fake()->numberBetween(0, 10000000),
        ];
    }
}
