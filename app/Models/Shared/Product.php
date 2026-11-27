<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'ingredients',
        'shelf_life',
        'hsn_code',
        'mrp',
        'sku',
        'is_featured',
        'is_new',
        'is_best_seller',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'mrp' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_best_seller' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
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
        if ($this->defaultVariant) {
            return (float)$this->defaultVariant->price;
        }
        return (float)$this->mrp;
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
