<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'code',
        'type',
        'value',
        'min_purchase_amount',
        'max_discount_amount',
        'is_combinable',
        'priority',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'is_combinable' => 'boolean',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function branch(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Transaction::class, 'transaction_discounts')
            ->withPivot('amount')
            ->withTimestamps();
    }

    public function isValidForAmount($amount): bool
    {
        if (!$this->is_active) return false;
        if ($this->start_date && $this->start_date->isFuture()) return false;
        if ($this->end_date && $this->end_date->isPast()) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($amount < $this->min_purchase_amount) return false;

        return true;
    }

    public function calculateDiscount($amount): float
    {
        $discount = 0;

        if ($this->type === 'fixed') {
            $discount = (float) $this->value;
        } else {
            $discount = $amount * ($this->value / 100);
            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                $discount = (float) $this->max_discount_amount;
            }
        }

        return $discount;
    }
}
