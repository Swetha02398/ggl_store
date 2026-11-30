<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'category_id',
        'name',
        'name_ta',
        'slug',
        'short_description',
        'short_description_ta',
        'description',
        'description_ta',
        'ingredients',
        'ingredients_ta',
        'shelf_life',
        'hsn_code',
        'mrp',
        'selling_price',
        'sku',
        'is_featured',
        'is_new',
        'is_best_seller',
        'is_offer',
        'status',
        'meta_title',
        'meta_title_ta',
        'meta_description',
        'meta_description_ta',
        'meta_keywords',
    ];

    protected array $translatableAttributes = ['name', 'description'];

    protected $appends = ['display_price', 'display_name', 'in_stock', 'effective_compare_price', 'discount_percent'];

    protected $casts = [
        'mrp' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_offer' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
        static::saved(function () {
            \App\Services\Site\HomeService::clearCache();
        });
        static::deleted(function () {
            \App\Services\Site\HomeService::clearCache();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->ofMany(['is_primary' => 'max', 'sort_order' => 'min', 'id' => 'min']);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('is_default', 'desc')->orderBy('price', 'asc');
    }

    public function defaultVariant(): HasOne
    {
        return $this->hasOne(ProductVariant::class)
            ->ofMany(['is_default' => 'max', 'id' => 'min']);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class)->orderBy('sort_order', 'asc')->latest();
    }

    public function activeOffer(): HasOne
    {
        return $this->hasOne(Offer::class)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    // Accessors
    public function getInStockAttribute(): bool
    {
        return $this->variants->sum('stock') > 0;
    }

    public function getTotalStockAttribute(): int
    {
        return (int)$this->variants->sum('stock');
    }

    public function getDisplayPriceAttribute(): float
    {
        $default = $this->relationLoaded('variants')
            ? ($this->variants->firstWhere('is_default', true) ?? $this->variants->first())
            : $this->defaultVariant;

        if ($default && (float)$default->price > 0) {
            return (float)$default->price;
        }
        if ($this->selling_price !== null && (float)$this->selling_price > 0) {
            return (float)$this->selling_price;
        }
        return (float)($this->mrp ?? 0);
    }

    public function getEffectiveComparePriceAttribute(): ?float
    {
        $default = $this->relationLoaded('variants')
            ? ($this->variants->firstWhere('is_default', true) ?? $this->variants->first())
            : $this->defaultVariant;

        if ($default) {
            return $default->effective_compare_price;
        }
        if ($this->selling_price !== null && (float)$this->mrp > (float)$this->selling_price) {
            return (float)$this->mrp;
        }
        return null;
    }

    public function getDiscountPercentAttribute(): int
    {
        $default = $this->relationLoaded('variants')
            ? ($this->variants->firstWhere('is_default', true) ?? $this->variants->first())
            : $this->defaultVariant;

        if ($default) {
            return $default->discount_percent;
        }
        if ($this->selling_price !== null && (float)$this->mrp > (float)$this->selling_price) {
            return (int) round((((float)$this->mrp - (float)$this->selling_price) / (float)$this->mrp) * 100);
        }
        return 0;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->primaryImage?->url ?? asset('images/products/placeholder.svg');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('status', 'active');
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new', true)->where('status', 'active');
    }

    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true)->where('status', 'active');
    }
}
