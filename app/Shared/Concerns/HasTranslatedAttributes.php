<?php

namespace App\Shared\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasTranslatedAttributes
{
    /**
     * Get a translated attribute value with fallback to English.
     */
    public function getTranslatedAttribute(string $attribute): mixed
    {
        $locale = app()->getLocale();

        if ($locale === 'ta') {
            $taColumn = "{$attribute}_ta";
            $value = $this->getAttribute($taColumn);

            if (!empty($value) && trim((string)$value) !== '') {
                return $value;
            }
        }

        return $this->getAttribute($attribute);
    }

    /**
     * Common display accessors
     */
    public function getDisplayNameAttribute(): mixed
    {
        return $this->getTranslatedAttribute('name');
    }

    public function getDisplayTitleAttribute(): mixed
    {
        return $this->getTranslatedAttribute('title');
    }

    public function getDisplaySubtitleAttribute(): mixed
    {
        return $this->getTranslatedAttribute('subtitle');
    }

    public function getDisplayShortDescriptionAttribute(): mixed
    {
        return $this->getTranslatedAttribute('short_description');
    }

    public function getDisplayDescriptionAttribute(): mixed
    {
        return $this->getTranslatedAttribute('description');
    }

    public function getDisplayIngredientsAttribute(): mixed
    {
        return $this->getTranslatedAttribute('ingredients');
    }

    public function getDisplayMetaTitleAttribute(): mixed
    {
        return $this->getTranslatedAttribute('meta_title');
    }

    public function getDisplayMetaDescriptionAttribute(): mixed
    {
        return $this->getTranslatedAttribute('meta_description');
    }

    public function getDisplayLabelAttribute(): mixed
    {
        return $this->getTranslatedAttribute('label');
    }

    public function getDisplayContentAttribute(): mixed
    {
        return $this->getTranslatedAttribute('content');
    }

    public function getDisplayButtonTextAttribute(): mixed
    {
        return $this->getTranslatedAttribute('button_text');
    }

    /**
     * Check if Tamil translation is missing for the model.
     */
    public function isMissingTamil(?array $attributes = null): bool
    {
        $attrsToCheck = $attributes ?? ($this->translatableAttributes ?? ['name']);

        foreach ($attrsToCheck as $attr) {
            $taColumn = "{$attr}_ta";
            $val = $this->getAttribute($taColumn);
            if (empty($val) || trim((string)$val) === '') {
                return true;
            }
        }

        return false;
    }

    /**
     * Query scope to filter records missing Tamil translation.
     */
    public function scopeMissingTamil(Builder $query, string $attribute = 'name'): Builder
    {
        $column = "{$attribute}_ta";

        return $query->where(function ($q) use ($column) {
            $q->whereNull($column)
              ->orWhere($column, '')
              ->orWhereRaw("TRIM({$column}) = ''");
        });
    }

    /**
     * Query scope to search across both English and Tamil names/titles.
     */
    public function scopeSearchBilingual(Builder $query, string $term, array $attributes = ['name']): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term, $attributes) {
            foreach ($attributes as $attr) {
                $q->orWhere($attr, 'like', "%{$term}%")
                  ->orWhere("{$attr}_ta", 'like', "%{$term}%");
            }
        });
    }
}
