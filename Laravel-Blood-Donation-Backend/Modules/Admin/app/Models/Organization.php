<?php

namespace Modules\Admin\Models;

use App\Models\User;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organization extends Model {
    use HasFactory;

    protected $fillable = [
        'name',
        'img',
        'details',
        'zila_id',
        'upazila_id',
    ];

    public function zila() {
        return $this->belongsTo(Zila::class);
    }

    public function upazila() {
        return $this->belongsTo(Upazila::class);
    }

    public function users() {
        return $this->hasMany(User::class);
    }
}
