<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'product_id',
        'title',
        'title_ta',
        'badge_text',
        'badge_text_ta',
        'type', // percentage, fixed
        'discount_value',
        'original_price',
        'calculated_discount',
        'offer_price',
        'original_variant_prices',
        'banner_image',
        'description',
        'description_ta',
        'starts_at',
        'expires_at',
        'is_active',
        'sort_order',
    ];

    protected array $translatableAttributes = ['title', 'badge_text', 'description'];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'original_price' => 'decimal:2',
        'calculated_discount' => 'decimal:2',
        'offer_price' => 'decimal:2',
        'original_variant_prices' => 'array',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(function ($offer) {
            \App\Services\Site\HomeService::clearCache();
        });

        static::deleted(function ($offer) {
            \App\Services\Site\HomeService::clearCache();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    /**
     * Compute discount and discounted price for a given regular price.
     */
    public function computeDiscount(float $regularPrice): array
    {
        if ($this->type === 'percentage') {
            $discount = round(($regularPrice * (float) $this->discount_value) / 100, 2);
            $finalPrice = max(0.0, round($regularPrice - $discount, 2));
            $percent = (int) round($this->discount_value);
        } else {
            $discount = min($regularPrice, (float) $this->discount_value);
            $finalPrice = max(0.0, round($regularPrice - $discount, 2));
            $percent = $regularPrice > 0 ? (int) round(($discount / $regularPrice) * 100) : 0;
        }

        return [
            'original_price' => $regularPrice,
            'discount_amount' => $discount,
            'discount_percent' => $percent,
            'offer_price' => $finalPrice,
        ];
    }

    /**
     * Apply this offer to product variants and flag product as is_offer.
     */
    public function applyToProduct(): void
    {
        $product = $this->product()->with('variants')->first();
        if (!$product) {
            return;
        }

        $backup = $this->original_variant_prices ?? [];
        $newBackup = [];

        foreach ($product->variants as $variant) {
            // Find existing backup if already preserved, else capture current
            $existingBackup = collect($backup)->firstWhere('variant_id', $variant->id);
            $origPrice = $existingBackup ? (float) $existingBackup['price'] : (float) $variant->price;
            $origCompare = $existingBackup ? $existingBackup['compare_price'] : $variant->compare_price;

            $newBackup[] = [
                'variant_id' => $variant->id,
                'price' => $origPrice,
                'compare_price' => $origCompare,
            ];

            // Calculate new variant price based on offer
            $computed = $this->computeDiscount($origPrice);
            $variant->update([
                'compare_price' => $origPrice,
                'price' => $computed['offer_price'],
            ]);
        }

        $this->update(['original_variant_prices' => $newBackup]);

        // Keep product flag and sell price in sync
        $defaultPrice = $product->variants()->where('is_default', true)->value('price') 
            ?? $product->variants()->first()?->price;
        $product->update([
            'is_offer' => true,
            'selling_price' => $defaultPrice,
        ]);
    }

    /**
     * Revert product variants back to original pre-offer prices.
     */
    public function revertFromProduct(): void
    {
        $product = $this->product()->with('variants')->first();
        if (!$product) {
            return;
        }

        if (!empty($this->original_variant_prices)) {
            foreach ($this->original_variant_prices as $item) {
                ProductVariant::where('id', $item['variant_id'])->update([
                    'price' => $item['price'],
                    'compare_price' => $item['compare_price'],
                ]);
            }
        }

        // Check if product has any other active offers
        $otherActiveOffers = Offer::where('product_id', $product->id)
            ->where('id', '!=', $this->id)
            ->where('is_active', true)
            ->exists();

        if (!$otherActiveOffers) {
            $defaultPrice = $product->variants()->where('is_default', true)->value('price') 
                ?? $product->variants()->first()?->price;
            $product->update([
                'is_offer' => false,
                'selling_price' => $defaultPrice,
            ]);
        }
    }
}
