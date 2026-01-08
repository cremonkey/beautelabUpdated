<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    protected $fillable = [
        'h_title_en',
        'h_title_fr',
        'h_description_en',
        'h_description_fr',
        'About_en',
        'About_fr',
        'Vision_en',
        'Vision_fr',
        'Mission_en',
        'Mission_fr',
        'Values_en',
        'Values_fr',
        'history_en',
        'history_fr',
        'hero_image',
        'about_image',
        'Vision_image',
        'Mission_image',
        'why_title_en',
        'why_title_fr',
        'why_description_en',
        'why_description_fr',
        'why_cards',
        'sci_title_en',
        'sci_title_fr',
        'sci_description_en',
        'sci_description_fr',
        'sci_image',
        'sci_features',
    ];

    protected $casts = [
        'why_cards' => 'array',
        'sci_features' => 'array',
    ];

    protected $appends = ['hero_image_url', 'about_image_url', 'vision_image_url', 'mission_image_url'];

    /**
     * Get hero image URL directly from storage
     */
    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->hero_image ? route('storage.image', ['path' => $this->hero_image]) : null;
    }

    /**
     * Get about image URL from storage
     */
    public function getAboutImageUrlAttribute(): ?string
    {
        return $this->about_image ? route('storage.image', ['path' => $this->about_image]) : null;
    }

    /**
     * Get vision image URL from storage
     */
    public function getVisionImageUrlAttribute(): ?string
    {
        return $this->Vision_image ? route('storage.image', ['path' => $this->Vision_image]) : null;
    }

    /**
     * Get mission image URL from storage
     */
    public function getMissionImageUrlAttribute(): ?string
    {
        return $this->Mission_image ? route('storage.image', ['path' => $this->Mission_image]) : null;
    }

    /**
     * Get hero title based on current locale
     */
    public function getHeroTitle(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"h_title_{$locale}"} ?? $this->h_title_en;
    }

    /**
     * Get hero description based on current locale
     */
    public function getHeroDescription(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"h_description_{$locale}"} ?? $this->h_description_en;
    }

    /**
     * Get about content based on current locale
     */
    public function getAbout(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"About_{$locale}"} ?? $this->About_en;
    }

    /**
     * Get vision content based on current locale
     */
    public function getVision(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"Vision_{$locale}"} ?? $this->Vision_en;
    }

    /**
     * Get mission content based on current locale
     */
    public function getMission(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"Mission_{$locale}"} ?? $this->Mission_en;
    }

    /**
     * Get values content based on current locale
     */
    public function getValues(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"Values_{$locale}"} ?? $this->Values_en;
    }

    /**
     * Get history content based on current locale
     */
    public function getHistory(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"history_{$locale}"} ?? $this->history_en;
    }
    /**
     * Get generic translation for any column key
     */
    public function getTranslation(string $key, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"{$key}_{$locale}"} ?? $this->{"{$key}_en"};
    }
}
