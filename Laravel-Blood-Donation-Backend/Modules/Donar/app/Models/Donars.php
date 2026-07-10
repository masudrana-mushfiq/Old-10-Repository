<?php

namespace Modules\Donar\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donars extends Model {
    use HasFactory;
    protected $table = 'donars';
    protected $fillable = [
        'user_id',
        'blood_group',
        'available',
        'last_donation_date',
        'total_donations',
        'donar_profile_image',
        'status',
        'is_temporary_donor',
        'profile_complete',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function donations() {
        return $this->hasMany(Donation::class, 'donar_id');
    }

    /**
     * Get donar_profile_image attribute - maintains API compatibility
     * Now reads from user_images table
     */
    public function getDonarProfileImageAttribute($value) {
        // If old value exists (for backward compatibility during migration), return it
        if ($value) {
            return $value;
        }

        // Get from user_images table
        $image = $this->user?->image('donor_profile');
        return $image?->image_path;
    }

}
