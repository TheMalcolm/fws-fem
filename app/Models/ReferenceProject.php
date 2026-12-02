<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ReferenceProject extends Model
{
    protected $fillable = [
        'title',
        'image_path',
        'completed_at',
        'is_active',
    ];

    protected $casts = [
        'completed_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query)
    {
        return $query->orderBy('completed_at', 'desc');
    }

    public function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => Storage::url($this->image_path)
        );
    }
}
