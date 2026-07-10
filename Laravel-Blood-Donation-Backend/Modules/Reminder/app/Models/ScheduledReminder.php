<?php

namespace Modules\Reminder\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class ScheduledReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'frequency',
        'scheduled_at',
        'last_sent_at',
        'next_send_at',
        'is_active',
        'total_sent_count',
        'reminder_category_id',
        'gender',
        'min_age',
        'max_age',
        'zila_id',
        'upazila_id',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'next_send_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $appends = ['next_send_at_formatted'];

    /**
     * Get formatted next send time in local timezone
     */
    public function getNextSendAtFormattedAttribute()
    {
        if (!$this->next_send_at) {
            return 'Not scheduled';
        }

        // Convert from UTC to local timezone for display
        $localTime = $this->next_send_at->copy()->setTimezone(config('app.timezone'));

        return [
            'date' => $localTime->format('M d, Y'),
            'time' => $localTime->format('g:i A'),
            'relative' => $localTime->diffForHumans(),
        ];
    }

    /**
     * Get the reminder category
     */
    public function category()
    {
        return $this->belongsTo(ReminderCategory::class, 'reminder_category_id');
    }

    /**
     * Get the zila
     */
    public function zila()
    {
        return $this->belongsTo(Zila::class, 'zila_id');
    }

    /**
     * Get the upazila
     */
    public function upazila()
    {
        return $this->belongsTo(Upazila::class, 'upazila_id');
    }

    /**
     * Get all sent reminders for this scheduled reminder
     */
    public function sentReminders()
    {
        return $this->hasMany(SentReminder::class, 'scheduled_reminder_id');
    }

    /**
     * Calculate next send time based on frequency
     */
    public function calculateNextSend()
    {
        if (!$this->last_sent_at) {
            return $this->scheduled_at;
        }

        return match ($this->frequency) {
            'daily' => Carbon::parse($this->last_sent_at)->addDay(),
            'weekly' => Carbon::parse($this->last_sent_at)->addWeek(),
            'monthly' => Carbon::parse($this->last_sent_at)->addMonth(),
            default => null,
        };
    }

    /**
     * Mark as sent and update next send time
     */
    public function markAsSent()
    {
        $this->last_sent_at = now();
        $this->next_send_at = $this->calculateNextSend();
        $this->total_sent_count++;
        $this->save();
    }

    /**
     * Get reminder status badge
     */
    public function getStatusAttribute()
    {
        if (!$this->is_active) {
            return ['class' => 'warning', 'text' => 'Inactive'];
        }

        if ($this->next_send_at && now() >= $this->next_send_at) {
            return ['class' => 'success', 'text' => 'Ready to Send'];
        }

        if ($this->next_send_at) {
            return ['class' => 'info', 'text' => 'Scheduled'];
        }

        return ['class' => 'secondary', 'text' => 'Unknown'];
    }
}

