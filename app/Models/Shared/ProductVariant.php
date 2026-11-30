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
        static::saving(function ($variant) {
            if (empty($variant->label_ta) || $variant->label_ta === $variant->label) {
                $variant->label_ta = static::translateLabelToTamil($variant->label);
            }
        });
        static::saved(function () {
            \App\Services\Site\HomeService::clearCache();
        });
        static::deleted(function () {
            \App\Services\Site\HomeService::clearCache();
        });
    }

    public static function translateLabelToTamil(?string $label): string
    {
        if (empty($label)) {
            return '';
        }

        $replacements = [
            '/\b(grams?|gms?|g)\b/iu' => 'கிராம்',
            '/\b(kilograms?|kgs?|kg)\b/iu' => 'கிலோ',
            '/\b(milliliters?|millilitres?|mls?|ml)\b/iu' => 'மி.லி',
            '/\b(liters?|litres?|ltrs?|ltr|l)\b/iu' => 'லிட்டர்',
            '/\b(pieces?|pcs?|pc)\b/iu' => 'எண்ணிக்கை',
            '/\b(packets?|packs?|pkts?|pkt)\b/iu' => 'பாக்கெட்',
            '/\b(bottles?|btls?|btl)\b/iu' => 'பாட்டில்',
            '/\b(boxes?|box)\b/iu' => 'பெட்டி',
        ];

        $translated = $label;
        foreach ($replacements as $pattern => $replacement) {
            $translated = preg_replace($pattern, $replacement, $translated);
        }

        return trim($translated);
    }

    public function getDisplayLabelAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'ta') {
            if (!empty($this->label_ta) && preg_match('/[\x{0B80}-\x{0BFF}]/u', $this->label_ta)) {
                return $this->label_ta;
            }
            if (!empty($this->label_ta)) {
                return static::translateLabelToTamil($this->label_ta);
            }
            return static::translateLabelToTamil($this->label);
        }

        return $this->label ?? '';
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

        return null;
    }

    public function getDiscountPercentAttribute(): int
    {
        $comp = $this->effective_compare_price;
        if ($comp && $comp > (float) $this->price && (float) $comp > 0) {
            return (int) round((($comp - (float) $this->price) / $comp) * 100);
        }
        return 0;
    }
}
