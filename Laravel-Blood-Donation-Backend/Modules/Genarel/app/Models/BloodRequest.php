<?php

namespace Modules\Genarel\Models;

use App\Models\User;
use Modules\Donar\Models\Donation;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model {
    protected $table = 'blood_requests';

    protected $fillable = [
        'user_id',
        'patient_name',
        'blood_group_needed',
        'units_needed',
        'urgency',
        'hospital_name',
        'hospital_address',
        'contact_name',
        'contact_phone',
        'contact_email',
        'medical_reason',
        'required_by',
        'status',
        'zila_id',
        'upazila_id',
        'forward_to',
    ];

    protected $casts = [
        'required_by' => 'date',
        'forward_to' => 'array',
    ];

    /**
     * Each blood request belongs to one user.
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for filtering by status.
     */
    public function scopeStatus($query, $status) {
        return $query->where('status', $status);
    }

    /**
     * Helper: Check if request is approved.
     */
    public function isApproved(): bool {
        return $this->status === 'approved';
    }

    /**
     * Helper: Check if request is fulfilled.
     */
    public function isFulfilled(): bool {
        return $this->status === 'fulfilled';
    }

    public function zila() {
        return $this->belongsTo(\Modules\User\Models\Zila::class);
    }

    public function upazila() {
        return $this->belongsTo(\Modules\User\Models\Upazila::class);
    }

    /**
     * 🩸 Donations that fulfilled this blood request.
     */
    public function donations() {
        return $this->hasMany(Donation::class);
    }
}
