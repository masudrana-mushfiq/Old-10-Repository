<?php

namespace Modules\Genarel\Models;

use App\Models\User;
use Modules\Donar\Models\Donation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonationLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id',
        'user_id',
        'reaction',
    ];

    /**
     * Get the donation that was liked
     */
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    /**
     * Get the user who liked
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

