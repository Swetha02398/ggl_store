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

    /**
     * Get dynamic brand theme palette matching this category.
     */
    public function getThemeAttribute(): array
    {
        $palettes = [
            'tea' => [
                'primary' => '#174D35',
                'primary_hover' => '#103B29',
                'accent' => '#2E7D32',
                'tint' => '#EEF3ED',
                'border' => '#A4D678',
                'gradient' => 'linear-gradient(135deg, rgba(23, 77, 53, 0.08) 0%, rgba(164, 214, 120, 0.14) 100%)',
                'card_border' => 'rgba(46, 125, 50, 0.3)',
                'chip_active' => '#174D35',
            ],
            'flower-infusions' => [
                'primary' => '#9D174D',
                'primary_hover' => '#831843',
                'accent' => '#BE185D',
                'tint' => '#FDF2F8',
                'border' => '#FBCFE8',
                'gradient' => 'linear-gradient(135deg, rgba(157, 23, 77, 0.08) 0%, rgba(244, 114, 182, 0.15) 100%)',
                'card_border' => 'rgba(190, 24, 93, 0.3)',
                'chip_active' => '#9D174D',
            ],
            'coffee' => [
                'primary' => '#4E2A12',
                'primary_hover' => '#3B1E0C',
                'accent' => '#795548',
                'tint' => '#F8F3ED',
                'border' => '#D7CCC8',
                'gradient' => 'linear-gradient(135deg, rgba(78, 42, 18, 0.08) 0%, rgba(161, 136, 127, 0.15) 100%)',
                'card_border' => 'rgba(121, 85, 72, 0.35)',
                'chip_active' => '#4E2A12',
            ],
            'chocolates' => [
                'primary' => '#3D2014',
                'primary_hover' => '#2A140B',
                'accent' => '#5D4037',
                'tint' => '#F8F1EC',
                'border' => '#C8B2A6',
                'gradient' => 'linear-gradient(135deg, rgba(61, 32, 20, 0.09) 0%, rgba(141, 110, 99, 0.15) 100%)',
                'card_border' => 'rgba(93, 64, 55, 0.35)',
                'chip_active' => '#3D2014',
            ],
            'wood-pressed-oils' => [
                'primary' => '#B45309',
                'primary_hover' => '#92400E',
                'accent' => '#D97706',
                'tint' => '#FFFBEB',
                'border' => '#FDE68A',
                'gradient' => 'linear-gradient(135deg, rgba(180, 83, 9, 0.08) 0%, rgba(245, 158, 11, 0.15) 100%)',
                'card_border' => 'rgba(217, 119, 6, 0.35)',
                'chip_active' => '#B45309',
            ],
            'aval-flakes' => [
                'primary' => '#78350F',
                'primary_hover' => '#5C280B',
                'accent' => '#92400E',
                'tint' => '#FEFCE8',
                'border' => '#FEF08A',
                'gradient' => 'linear-gradient(135deg, rgba(120, 53, 15, 0.08) 0%, rgba(234, 179, 8, 0.14) 100%)',
                'card_border' => 'rgba(146, 64, 14, 0.35)',
                'chip_active' => '#78350F',
            ],
            'seeds' => [
                'primary' => '#2E5A36',
                'primary_hover' => '#1F3F25',
                'accent' => '#4D7C0F',
                'tint' => '#F4F8EE',
                'border' => '#D9E8B5',
                'gradient' => 'linear-gradient(135deg, rgba(46, 90, 54, 0.08) 0%, rgba(101, 163, 13, 0.14) 100%)',
                'card_border' => 'rgba(77, 124, 15, 0.35)',
                'chip_active' => '#2E5A36',
            ],
            'dry-fruits-raisins' => [
                'primary' => '#854D0E',
                'primary_hover' => '#65380A',
                'accent' => '#A16207',
                'tint' => '#FEF9EE',
                'border' => '#FDE047',
                'gradient' => 'linear-gradient(135deg, rgba(133, 77, 14, 0.08) 0%, rgba(202, 138, 4, 0.15) 100%)',
                'card_border' => 'rgba(161, 98, 7, 0.35)',
                'chip_active' => '#854D0E',
            ],
            'honey-ghee-nattusarkarai' => [
                'primary' => '#C2410C',
                'primary_hover' => '#9A3412',
                'accent' => '#EA580C',
                'tint' => '#FFF7ED',
                'border' => '#FED7AA',
                'gradient' => 'linear-gradient(135deg, rgba(194, 65, 12, 0.08) 0%, rgba(251, 146, 60, 0.15) 100%)',
                'card_border' => 'rgba(234, 88, 12, 0.35)',
                'chip_active' => '#C2410C',
            ],
            'herbal-products' => [
                'primary' => '#166534',
                'primary_hover' => '#14532D',
                'accent' => '#22C55E',
                'tint' => '#F0FDF4',
                'border' => '#BBF7D0',
                'gradient' => 'linear-gradient(135deg, rgba(22, 101, 52, 0.08) 0%, rgba(34, 197, 94, 0.14) 100%)',
                'card_border' => 'rgba(34, 197, 94, 0.35)',
                'chip_active' => '#166534',
            ],
        ];

        $subPalettes = [
            'tea-green-leaf' => [
                'primary' => '#1E5E3A',
                'primary_hover' => '#144629',
                'accent' => '#4CAF50',
                'tint' => '#F1F8F3',
                'border' => '#A5D6A7',
                'gradient' => 'linear-gradient(135deg, rgba(30, 94, 58, 0.09) 0%, rgba(129, 199, 132, 0.15) 100%)',
                'card_border' => 'rgba(76, 175, 80, 0.35)',
                'chip_active' => '#1E5E3A',
            ],
            'tea-black-leaf' => [
                'primary' => '#3E2723',
                'primary_hover' => '#271714',
                'accent' => '#5D4037',
                'tint' => '#F5EBE6',
                'border' => '#D7CCC8',
                'gradient' => 'linear-gradient(135deg, rgba(62, 39, 35, 0.09) 0%, rgba(109, 76, 65, 0.14) 100%)',
                'card_border' => 'rgba(93, 64, 55, 0.35)',
                'chip_active' => '#3E2723',
            ],
            'tea-fruit-tea' => [
                'primary' => '#A21CAF',
                'primary_hover' => '#86198F',
                'accent' => '#C026D3',
                'tint' => '#FDF4FF',
                'border' => '#F5D0FE',
                'gradient' => 'linear-gradient(135deg, rgba(162, 28, 175, 0.08) 0%, rgba(217, 70, 239, 0.14) 100%)',
                'card_border' => 'rgba(192, 38, 211, 0.35)',
                'chip_active' => '#A21CAF',
            ],
        ];

        // 1. Direct subcategory match
        if (isset($subPalettes[$this->slug])) {
            return $subPalettes[$this->slug];
        }

        // 2. Direct parent category match
        if (isset($palettes[$this->slug])) {
            return $palettes[$this->slug];
        }

        // 3. Parent category check
        if ($this->parent && isset($palettes[$this->parent->slug])) {
            return $palettes[$this->parent->slug];
        }

        // 4. Prefix match (e.g. 'tea-', 'coffee-', 'chocolates-', 'aval-flakes-')
        foreach ($palettes as $key => $palette) {
            if (str_starts_with($this->slug, $key . '-')) {
                return $palette;
            }
        }

        // 5. Default GGL Signature Forest Green & Gold
        return [
            'primary' => '#174D35',
            'primary_hover' => '#103B29',
            'accent' => '#C5A04A',
            'tint' => '#EEF3ED',
            'border' => '#E5D5A5',
            'gradient' => 'linear-gradient(135deg, rgba(23, 77, 53, 0.06) 0%, rgba(197, 160, 74, 0.12) 100%)',
            'card_border' => 'rgba(229, 213, 165, 0.4)',
            'chip_active' => '#174D35',
        ];
    }
}
