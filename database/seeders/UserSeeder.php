<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Store Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $cashiers = [
            ['name' => 'Store Cashier', 'username' => 'cashier', 'password' => 'cashier123'],
            ['name' => 'Maria Santos', 'username' => 'maria.santos', 'password' => 'password123'],
            ['name' => 'Jose Reyes', 'username' => 'jose.reyes', 'password' => 'password123'],
            ['name' => 'Ana Cruz', 'username' => 'ana.cruz', 'password' => 'password123'],
            ['name' => 'Mark Dela Rosa', 'username' => 'mark.delarosa', 'password' => 'password123'],
            ['name' => 'Paolo Garcia', 'username' => 'paolo.garcia', 'password' => 'password123'],
        ];

        foreach ($cashiers as $cashier) {
            User::firstOrCreate(
                ['username' => $cashier['username']],
                [
                    'name' => $cashier['name'],
                    'password' => Hash::make($cashier['password']),
                    'role' => 'cashier',
                    'is_active' => true,
                ]
            );
        }
    }
}
