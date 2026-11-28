<?php

namespace App\Models\Site;

use App\Models\Shared\Coupon;
use App\Models\Shared\Setting;
use App\Models\Shared\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            return ($item->variant?->price ?? 0) * $item->quantity;
        });
    }

    public function getDiscountAttribute(): float
    {
        if (!$this->coupon) {
            return 0.0;
        }

        $check = $this->coupon->isValidFor($this->subtotal);
        if (!$check['valid']) {
            return 0.0;
        }

        return $this->coupon->calculateDiscount($this->subtotal);
    }

    public function getShippingFeeAttribute(): float
    {
        if ($this->items->isEmpty() || $this->subtotal <= 0) {
            return 0.0;
        }

        $subtotalAfterDiscount = max(0, $this->subtotal - $this->discount);
        $freeShippingEnabled = (bool) Setting::get('shipping_enable_free', '1');
        $freeThreshold = (float) Setting::get('shipping_free_threshold', '499');
        $defaultFee = (float) Setting::get('shipping_fee_default', '0');

        if ($freeShippingEnabled && $subtotalAfterDiscount >= $freeThreshold) {
            return 0.0;
        }

        return $defaultFee;
    }

    public function getTotalAttribute(): float
    {
        return max(0, round($this->subtotal - $this->discount + $this->shipping_fee, 2));
    }

    public function getItemsCountAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
