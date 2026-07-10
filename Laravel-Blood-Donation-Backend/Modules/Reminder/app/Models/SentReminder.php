<?php

namespace Modules\Reminder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SentReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'category_name',
        'total_sent',
        'target_user_count',
        'filters_applied',
        'send_type',
        'scheduled_reminder_id',
    ];

    protected $casts = [
        'filters_applied' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the scheduled reminder that this sent reminder was executed from
     */
    public function scheduledReminder()
    {
        return $this->belongsTo(ScheduledReminder::class, 'scheduled_reminder_id');
    }
}

