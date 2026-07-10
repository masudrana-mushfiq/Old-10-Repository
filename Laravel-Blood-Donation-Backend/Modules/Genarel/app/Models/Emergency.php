<?php

namespace Modules\Genarel\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\Upazila;

class Emergency extends Model
{
    protected $table = 'emergencies';

    protected $fillable = [
        'upazila_id',
        'fire_service_number',
        'police_number',
        'hospital_number',
    ];

    /**
     * Get the upazila that owns this emergency contact.
     */
    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }
}

