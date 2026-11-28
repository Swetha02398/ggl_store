<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $fillable = [
        'title',
        'title_ta',
        'subtitle',
        'subtitle_ta',
        'badge_text',
        'image_path',
        'mobile_image_path',
        'button_text',
        'button_text_ta',
        'button_link',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url', 'is_video'];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'assets/') || str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, 'storage/')) {
            return asset($this->image_path);
        }

        return asset($this->image_path);
    }

    public function getIsVideoAttribute(): bool
    {
        if (!$this->image_path) {
            return false;
        }

        $cleanPath = parse_url($this->image_path, PHP_URL_PATH) ?? $this->image_path;
        $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'm4v']);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
