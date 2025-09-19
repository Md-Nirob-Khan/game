<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Spin;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SlotGameService
{
    private $reels = 5;
    private $symbols = ['A', 'K', 'Q', 'J', '10', '9', '8', '7'];
    private $payouts = [
        'A' => [3 => 50, 4 => 100, 5 => 500],
        'K' => [3 => 30, 4 => 60, 5 => 300],
        'Q' => [3 => 20, 4 => 40, 5 => 200],
        'J' => [3 => 15, 4 => 30, 5 => 150],
        '10' => [3 => 10, 4 => 20, 5 => 100],
        '9' => [3 => 8, 4 => 16, 5 => 80],
        '8' => [3 => 5, 4 => 10, 5 => 50],
        '7' => [3 => 3, 4 => 6, 5 => 30],
    ];

    public function __construct()
    {
        $this->loadSettings();
    }

    private function loadSettings()
    {
        $this->reels = Setting::getValue('reels', 5);
        $this->symbols = Setting::getValue('symbols', $this->symbols);
        $this->payouts = Setting::getValue('payouts', $this->payouts);
    }

    public function spin(User $user, float $betAmount): array
    {
        if ($user->balance < $betAmount) {
            return [
                'success' => false,
                'message' => 'Insufficient balance'
            ];
        }

        return DB::transaction(function () use ($user, $betAmount) {
            // Deduct bet amount
            $user->decrement('balance', $betAmount);
            
            // Record bet transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'bet',
                'amount' => -$betAmount,
                'balance_after' => $user->fresh()->balance,
                'note' => 'Slot game bet'
            ]);

            // Generate spin result
            $spinResult = $this->generateSpinResult();
            
            // Calculate winnings
            $winAmount = $this->calculateWinAmount($spinResult, $betAmount);
            $multiplier = $this->calculateMultiplier($spinResult);
            $isBonus = $this->isBonusSpin($spinResult);

            // Add winnings to balance
            if ($winAmount > 0) {
                $user->increment('balance', $winAmount);
                
                // Record win transaction
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'win',
                    'amount' => $winAmount,
                    'balance_after' => $user->fresh()->balance,
                    'note' => 'Slot game win'
                ]);
            }

            // Save spin record
            $spin = Spin::create([
                'user_id' => $user->id,
                'bet_amount' => $betAmount,
                'spin_result' => $spinResult,
                'win_amount' => $winAmount,
                'multiplier' => $multiplier,
                'is_bonus' => $isBonus,
            ]);

            return [
                'success' => true,
                'spin' => $spin,
                'new_balance' => $user->fresh()->balance,
                'win_amount' => $winAmount,
                'multiplier' => $multiplier,
                'is_bonus' => $isBonus
            ];
        });
    }

    private function generateSpinResult(): array
    {
        $result = [];
        for ($i = 0; $i < $this->reels; $i++) {
            $result[] = $this->symbols[array_rand($this->symbols)];
        }
        return $result;
    }

    private function calculateWinAmount(array $spinResult, float $betAmount): float
    {
        $winAmount = 0;
        $symbolCounts = array_count_values($spinResult);

        foreach ($symbolCounts as $symbol => $count) {
            if (isset($this->payouts[$symbol][$count])) {
                $winAmount += $this->payouts[$symbol][$count] * $betAmount / 100;
            }
        }

        return $winAmount;
    }

    private function calculateMultiplier(array $spinResult): float
    {
        $symbolCounts = array_count_values($spinResult);
        $maxCount = max($symbolCounts);
        
        if ($maxCount >= 5) return 5.0;
        if ($maxCount >= 4) return 2.0;
        if ($maxCount >= 3) return 1.5;
        
        return 1.0;
    }

    private function isBonusSpin(array $spinResult): bool
    {
        // Bonus spin if all symbols are the same
        return count(array_unique($spinResult)) === 1;
    }

    public function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }
        $this->loadSettings();
    }

    public function getGameSettings(): array
    {
        return [
            'reels' => $this->reels,
            'symbols' => $this->symbols,
            'payouts' => $this->payouts,
        ];
    }
}
