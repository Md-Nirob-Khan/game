<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GameSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default game settings
        Setting::setValue('reels', 5, 'Number of reels in the slot machine');
        Setting::setValue('symbols', ['A', 'K', 'Q', 'J', '10', '9', '8', '7'], 'Available symbols');
        Setting::setValue('payouts', [
            'A' => [3 => 50, 4 => 100, 5 => 500],
            'K' => [3 => 30, 4 => 60, 5 => 300],
            'Q' => [3 => 20, 4 => 40, 5 => 200],
            'J' => [3 => 15, 4 => 30, 5 => 150],
            '10' => [3 => 10, 4 => 20, 5 => 100],
            '9' => [3 => 8, 4 => 16, 5 => 80],
            '8' => [3 => 5, 4 => 10, 5 => 50],
            '7' => [3 => 3, 4 => 6, 5 => 30],
        ], 'Payout multipliers for different symbol combinations');

        // Create default admin user
        User::create([
            'name' => 'Admin',
            'phone_number' => '01700000000',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'balance' => 0,
        ]);

        // Create a test player user
        User::create([
            'name' => 'Test Player',
            'phone_number' => '01711111111',
            'password' => Hash::make('player123'),
            'role' => 'player',
            'balance' => 1000.00,
        ]);
    }
}
