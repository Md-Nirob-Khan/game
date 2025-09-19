<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spin extends Model
{
    protected $fillable = [
        'user_id',
        'bet_amount',
        'spin_result',
        'win_amount',
        'multiplier',
        'is_bonus',
    ];

    protected function casts(): array
    {
        return [
            'bet_amount' => 'decimal:2',
            'win_amount' => 'decimal:2',
            'multiplier' => 'decimal:2',
            'spin_result' => 'array',
            'is_bonus' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the spin.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
