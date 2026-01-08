<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'image',
    ];

    protected $appends = ['image_url'];

    /**
     * Get image URL directly from storage
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? route('storage.image', ['path' => $this->image]) : null;
    }
}
