<?php

namespace Modules\Genarel\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class HeroSlider extends Model
{
    protected $table = 'hero_sliders';

    protected $fillable = [
        'image',
        'order',
        'is_active',
        'zila_id',
        'upazila_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    /**
     * Get the zila that owns this hero slider.
     */
    public function zila()
    {
        return $this->belongsTo(Zila::class);
    }

    /**
     * Get the upazila that owns this hero slider.
     */
    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }
}

