<?php

namespace Modules\User\Models;


use App\Models\User;
use Modules\User\Models\Upazila;
use Illuminate\Database\Eloquent\Model;

class Zila extends Model {
    protected $fillable = ['name', 'bn_name'];

    public function upazilas() {
        return $this->hasMany(Upazila::class);
    }
    /**
     * User who created the Zila
     */
    public function user() {
        return $this->belongsTo(User::class);
    }
    /**
     * A zila can have many blood requests through its upazilas.
     */
    public function bloodRequests() {
        return $this->hasMany(\Modules\Genarel\Models\BloodRequest::class);
    }
}
