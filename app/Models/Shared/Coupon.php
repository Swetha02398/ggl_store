<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'code',
        'description',
        'description_ta',
        'type', // percentage, flat
        'value',
        'min_order_value',
        'max_discount',
        'starts_at',
        'expires_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_value' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'min_order_amount',
        'max_discount_amount',
    ];

    public function getMinOrderAmountAttribute()
    {
        return $this->min_order_value;
    }

    public function setMinOrderAmountAttribute($value): void
    {
        $this->attributes['min_order_value'] = $value;
    }

    public function getMaxDiscountAmountAttribute()
    {
        return $this->max_discount;
    }

    public function setMaxDiscountAmountAttribute($value): void
    {
        $this->attributes['max_discount'] = $value;
    }

    public function isValidFor(float $subtotal): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This coupon is currently inactive.'];
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return ['valid' => false, 'message' => 'This coupon promotion has not started yet.'];
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return ['valid' => false, 'message' => 'This coupon has expired.'];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its maximum usage limit.'];
        }

        if ($subtotal < $this->min_order_value) {
            return ['valid' => false, 'message' => "Minimum order value of ₹" . number_format($this->min_order_value, 2) . " required."];
        }

        return ['valid' => true, 'message' => 'Coupon applied successfully!'];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'percentage') {
            $discount = ($subtotal * $this->value) / 100;
            if ($this->max_discount !== null && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
            return round($discount, 2);
        }

        // Flat discount
        return round(min($this->value, $subtotal), 2);
    }

    /**
     * Scope to coupons that are active, within their date window, and still have remaining uses.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            });
    }
}
