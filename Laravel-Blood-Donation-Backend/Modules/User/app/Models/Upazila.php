<?php

namespace Modules\User\Models;


use App\Models\User;
use Modules\User\Models\Zila;
use Illuminate\Database\Eloquent\Model;

class Upazila extends Model {
    protected $fillable = ['zila_id', 'name', 'bn_name'];

    public function zila() {
        return $this->belongsTo(Zila::class);
    }
    /**
     * User who created the Upazila
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /**
     * Each upazila can have many blood requests.
     */
    public function bloodRequests() {
        return $this->hasMany(\Modules\Genarel\Models\BloodRequest::class);
    }
}
