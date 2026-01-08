<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_title',
        'site_description',
        'site_logo',
        'site_favicon',
        'site_email',
        'site_phone',
        'site_address',
        'site_facebook',
        'site_twitter',
        'site_instagram',
        'site_location',
    ];

    protected $appends = ['site_logo_url', 'site_favicon_url'];

    /**
     * Get logo URL directly from storage
     */
    public function getSiteLogoUrlAttribute(): ?string
    {
        return $this->site_logo ? route('storage.image', ['path' => $this->site_logo]) : null;
    }

    /**
     * Get favicon URL from storage
     */
    public function getSiteFaviconUrlAttribute(): ?string
    {
        return $this->site_favicon ? route('storage.image', ['path' => $this->site_favicon]) : null;
    }
}
