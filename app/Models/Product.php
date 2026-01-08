<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description_en',
        'description_fr',
        'ingrediant_en',
        'ingrediant_fr',
        'use_en',
        'use_fr',
        'image',
        'images',
        'category_id',
        'tag_id',
        'order',
    ];

    protected $casts = [
        'images' => 'array',
        'order' => 'integer',
    ];

    protected $appends = ['image_url', 'images_urls'];

    /**
     * Get the category that owns the product
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the tag that owns the product
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    /**
     * Get the product's main image URL directly from storage
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        
        // Return direct storage path without using public symlink
        return route('storage.image', ['path' => $this->image]);
    }

    /**
     * Get the product's additional images URLs from storage
     */
    public function getImagesUrlsAttribute(): array
    {
        if (!$this->images) {
            return [];
        }
        
        return collect($this->images)->map(function($img) {
            return route('storage.image', ['path' => $img]);
        })->toArray();
    }

    /**
     * Get description based on current locale
     */
    public function getDescription(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }

    /**
     * Get ingredients based on current locale
     */
    public function getIngrediant(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"ingrediant_{$locale}"} ?? $this->ingrediant_en;
    }

    /**
     * Get usage instructions based on current locale
     */
    public function getUse(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"use_{$locale}"} ?? $this->use_en;
    }
}
