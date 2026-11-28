<?php

namespace App\Models\Shared;

use App\Shared\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoAd extends Model
{
    use HasFactory, HasTranslatedAttributes;

    protected $table = 'video_ads';

    protected $fillable = [
        'title',
        'title_ta',
        'subtitle',
        'subtitle_ta',
        'badge_text',
        'badge_text_ta',
        'media_type',
        'media_path',
        'external_url',
        'poster_path',
        'button_text',
        'button_text_ta',
        'button_link',
        'placement',
        'is_muted',
        'is_loop',
        'is_autoplay',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_muted' => 'boolean',
        'is_loop' => 'boolean',
        'is_autoplay' => 'boolean',
    ];

    protected $appends = ['media_url', 'poster_url', 'is_gif', 'is_video_type'];

    /**
     * Get the full URL for the media (GIF or Video)
     */
    public function getMediaUrlAttribute(): ?string
    {
        if ($this->media_path) {
            if (str_starts_with($this->media_path, 'http://') || str_starts_with($this->media_path, 'https://')) {
                return $this->media_path;
            }
            return asset($this->media_path);
        }

        if ($this->external_url) {
            return $this->external_url;
        }

        return null;
    }

    /**
     * Get the full URL for poster image
     */
    public function getPosterUrlAttribute(): ?string
    {
        if (!$this->poster_path) {
            return null;
        }

        if (str_starts_with($this->poster_path, 'http://') || str_starts_with($this->poster_path, 'https://')) {
            return $this->poster_path;
        }

        return asset($this->poster_path);
    }

    /**
     * Check if media is a GIF
     */
    public function getIsGifAttribute(): bool
    {
        if ($this->media_type === 'gif') {
            return true;
        }

        $source = $this->media_path ?? $this->external_url ?? '';
        $cleanPath = parse_url($source, PHP_URL_PATH) ?? $source;
        $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));

        return $ext === 'gif';
    }

    /**
     * Check if media is a video
     */
    public function getIsVideoTypeAttribute(): bool
    {
        return !$this->is_gif;
    }

    /**
     * Check if it is an external iframe video (YouTube, Vimeo)
     */
    public function getIsExternalEmbedAttribute(): bool
    {
        if (!$this->external_url || $this->media_path) {
            return false;
        }

        return str_contains($this->external_url, 'youtube.com') ||
               str_contains($this->external_url, 'youtu.be') ||
               str_contains($this->external_url, 'vimeo.com');
    }

    /**
     * Embed URL for YouTube or Vimeo if applicable
     */
    public function getEmbedUrlAttribute(): ?string
    {
        if (!$this->external_url) {
            return null;
        }

        if (str_contains($this->external_url, 'youtube.com/watch?v=')) {
            $parts = parse_url($this->external_url);
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? '';
            return $id ? "https://www.youtube.com/embed/{$id}" : $this->external_url;
        }

        if (str_contains($this->external_url, 'youtu.be/')) {
            $id = trim(parse_url($this->external_url, PHP_URL_PATH), '/');
            return $id ? "https://www.youtube.com/embed/{$id}" : $this->external_url;
        }

        return $this->external_url;
    }

    public function getDisplayBadgeTextAttribute(): ?string
    {
        return $this->getTranslatedAttribute('badge_text');
    }

    public function getDisplayButtonTextAttribute(): ?string
    {
        return $this->getTranslatedAttribute('button_text');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopePlacement($query, string $placement)
    {
        return $query->where(function ($q) use ($placement) {
            $q->where('placement', $placement)
              ->orWhere('placement', 'both');
        });
    }
}
