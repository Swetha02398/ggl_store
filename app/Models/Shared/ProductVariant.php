<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'product_id',
        'label',
        'label_ta',
        'sku',
        'price',
        'compare_price',
        'stock',
        'is_default',
    ];

    protected $appends = ['display_label', 'effective_compare_price', 'discount_percent'];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'stock' => 'integer',
        'is_default' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saved(function () {
            \App\Services\Site\HomeService::clearCache();
        });
        static::deleted(function () {
            \App\Services\Site\HomeService::clearCache();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function getEffectiveComparePriceAttribute(): ?float
    {
        if ($this->compare_price !== null && (float) $this->compare_price > (float) $this->price) {
            return (float) $this->compare_price;
        }

        $isOffer = false;
        if ($this->relationLoaded('product')) {
            $isOffer = (bool) $this->product?->is_offer;
        } else {
            $isOffer = (bool) Product::where('id', $this->product_id)->value('is_offer');
        }

        if ($isOffer && (float) $this->price > 0) {
            // Standard rounded farm original MRP (around 20-25% higher rounded to nearest 10)
            $calc = (float) ceil(((float) $this->price * 1.22) / 10) * 10;
            return max($calc, (float) $this->price + 10.0);
        }

        return null;
    }

    public function getDiscountPercentAttribute(): int
    {
        $comp = $this->effective_compare_price;
        if ($comp && $comp > (float) $this->price) {
            return (int) round((($comp - (float) $this->price) / $comp) * 100);
        }
        return 0;
    }
}
