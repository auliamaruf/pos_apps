<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $fillable = [
        'branch_id',
        'user_id',
        'start_time',
        'end_time',
        'starting_cash',
        'ending_cash',
        'total_sales',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'starting_cash' => 'decimal:2',
        'ending_cash' => 'decimal:2',
        'total_sales' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function closeShift(float $endingCash): void
    {
        $this->update([
            'end_time' => now(),
            'ending_cash' => $endingCash,
            'status' => 'closed',
        ]);
    }

    public function calculateTotalSales(): float
    {
        return Transaction::where('shift_id', $this->id)
            ->where('status', 'paid')
            ->sum('payable_amount');
    }
}
