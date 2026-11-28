<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'parent_id',
        'name',
        'name_ta',
        'slug',
        'description',
        'description_ta',
        'image',
        'sort_order',
        'is_active',
    ];

    protected array $translatableAttributes = ['name'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::saved(function () {
            Cache::forget('ggl_categories_tree');
            Cache::forget('ggl_categories_active');
            Cache::forget('storefront_categories_showcase');
        });

        static::deleted(function () {
            Cache::forget('ggl_categories_tree');
            Cache::forget('ggl_categories_active');
            Cache::forget('storefront_categories_showcase');
        });
    }

    public static function getCachedActive()
    {
        return Cache::remember('ggl_categories_active', 86400, function () {
            return static::active()->parentsOnly()->with(['children' => fn ($q) => $q->active()])->orderBy('sort_order')->get();
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getTotalProductsCountAttribute(): int
    {
        if ($this->relationLoaded('children') && $this->children->isNotEmpty()) {
            $childIds = $this->children->pluck('id')->toArray();
            return Product::whereIn('category_id', array_merge([$this->id], $childIds))->where('status', 'active')->count();
        } elseif ($this->children()->exists()) {
            $childIds = $this->children()->pluck('id')->toArray();
            return Product::whereIn('category_id', array_merge([$this->id], $childIds))->where('status', 'active')->count();
        }
        return $this->products()->where('status', 'active')->count();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeParentsOnly($query)
    {
        return $query->whereNull('parent_id');
    }
}
