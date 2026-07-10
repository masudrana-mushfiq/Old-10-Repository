<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_profile_image',
        'blood_group',
        'status',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Get admin_profile_image attribute - maintains API compatibility
     * Now reads from user_images table
     */
    public function getAdminProfileImageAttribute($value) {
        // If old value exists (for backward compatibility during migration), return it
        if ($value) {
            return $value;
        }

        // Get from user_images table
        $image = $this->user?->image('admin_profile');
        return $image?->image_path;
    }

    /**
     * Set admin_profile_image attribute - DO NOT save to old column
     * Only saves to user_images table (handled in controllers)
     */
    public function setAdminProfileImageAttribute($value) {
        // Don't save to old column anymore - only use user_images table
        // This mutator is kept for backward compatibility but doesn't save to old column
    }
}
