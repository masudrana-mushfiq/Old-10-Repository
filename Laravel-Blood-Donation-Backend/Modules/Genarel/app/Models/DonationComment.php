<?php

namespace Modules\Genarel\Models;

use App\Models\User;
use Modules\Donar\Models\Donation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonationComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id',
        'user_id',
        'comment',
    ];

    /**
     * Get the donation that was commented on
     */
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    /**
     * Get the user who commented
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

