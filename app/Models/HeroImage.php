<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroImage extends Model
{
    protected $fillable = [
        'display_name',
        'heading',
        'subheading',
        'desktop_image_path',
        'mobile_image_path',
        'cta_buttons',
        'is_active',
    ];

    protected $casts = [
        'cta_buttons' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function(HeroImage $heroImage) {
            if ($heroImage->is_active) {
                static::where('id', '!=', $heroImage->id)->update(['is_active' => false]);
            }
        });
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function desktopImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => Storage::url($this->desktop_image_path)
        );
    }

    public function mobileImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => Storage::url($this->mobile_image_path)
        );
    }
}
