<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Modules\User\Models\Zila;
use Modules\Admin\Models\Admin;
use Modules\Admin\Models\Organization;
use Modules\User\Models\UserIp;
use Modules\Donar\Models\Donars;
use Modules\User\Models\Upazila;
use Laravel\Sanctum\HasApiTokens;
use Modules\Donar\Models\Donation;
use Modules\User\Models\Notification;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Modules\Genarel\Models\BloodRequest;
use Modules\Reminder\Models\ReminderCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'date_of_birth',
        'gender',
        'type',
        'zila_id',
        'upazila_id',
        'organization_id',
        "device_ip",
        'is_donar_request',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'otp_expires_at',
        'otp_token',
        'otp_token_expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ips() {
        return $this->hasMany(UserIp::class, 'user_id');
    }

    /**
     * The Zila where user lives
     */
    public function zila() {
        return $this->belongsTo(Zila::class, 'zila_id');
    }

    /**
     * The Upazila where user lives
     */
    public function upazila() {
        return $this->belongsTo(Upazila::class, 'upazila_id');
    }

    /**
     * Relation: A user can have many blood requests.
     */
    public function bloodRequests() {
        return $this->hasMany(BloodRequest::class);
    }

    // 🔗 Many-to-many with ReminderCategory
    public function reminderCategories() {
        return $this->belongsToMany(
            ReminderCategory::class,
            'reminder_category_user',
            'user_id',
            'reminder_category_id'
        )->withTimestamps();
    }

    public function devices() {
        return $this->hasMany(UserDevice::class);
    }

    /**
     * Get all notifications for this user
     */
    public function notifications() {
        return $this->hasMany(Notification::class);
    }

    public function donar() {
        return $this->hasOne(Donars::class);
    }

    public function admin() {
        return $this->hasOne(Admin::class);
    }

    /**
     * The Organization the user belongs to
     */
    public function organization() {
        return $this->belongsTo(Organization::class);
    }

    public function donations() {
        return $this->hasManyThrough(
            Donation::class,
            Donars::class,
            'user_id',  // Foreign key on Donar
            'donar_id', // Foreign key on Donation
            'id',       // Local key on User
            'id'        // Local key on Donar
        );
    }

    /**
     * Get all images for this user
     */
    public function images() {
        return $this->hasMany(UserImage::class);
    }

    /**
     * Get a specific image by type
     */
    public function image($type) {
        return $this->images()->where('image_type', $type)->first();
    }
}
