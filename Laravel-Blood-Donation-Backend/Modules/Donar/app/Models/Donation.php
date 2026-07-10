<?php

namespace Modules\Donar\Models;

use Modules\Donar\Models\Donars;
use Modules\Genarel\Models\BloodRequest;
use Modules\Genarel\Models\DonationLike;
use Modules\Genarel\Models\DonationComment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donation extends Model {
    use HasFactory;

    protected $fillable = [
        'donar_id',
        'blood_request_id',
        'donation_date',
        'location',
        'hospital_name',
        'notes',
        'status',
        'image',
    ];

    public function donar() {
        return $this->belongsTo(Donars::class, 'donar_id');
    }

    public function bloodRequest() {
        return $this->belongsTo(BloodRequest::class);
    }

    /**
     * Get all likes for this donation
     */
    public function likes() {
        return $this->hasMany(DonationLike::class);
    }

    /**
     * Get all comments for this donation
     */
    public function comments() {
        return $this->hasMany(DonationComment::class)->latest();
    }

    /**
     * Scope for filtering by status.
     */
    public function scopeStatus($query, $status) {
        return $query->where('status', $status);
    }

    /**
     * Helper: Check if donation is completed.
     */
    public function isCompleted(): bool {
        return $this->status === 'completed';
    }

    /**
     * Helper: Check if donation is cancelled.
     */
    public function isCancelled(): bool {
        return $this->status === 'cancelled';
    }
}
