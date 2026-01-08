<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Research extends Model
{
    protected $fillable = [
        'title_en',
        'title_fr',
        'description_en',
        'description_fr',
        'image',
        'order',
    ];

    protected $appends = ['image_url'];

    /**
     * Get the research image URL directly from storage
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        
        // Return direct storage path using our custom route
        return route('storage.image', ['path' => $this->image]);
    }

    /**
     * Get title based on current locale
     */
    public function getTitle(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_en;
    }

    /**
     * Get description based on current locale
     */
    public function getDescription(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }
}
