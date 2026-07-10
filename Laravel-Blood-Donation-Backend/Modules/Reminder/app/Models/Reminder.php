<?php

namespace Modules\Reminder\Models;

use Database\Factories\ReminderFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reminder extends Model {
    use HasFactory;

    protected $fillable = ['title', 'description', 'remind_at', 'reminder_category_id'];

    public function category() {
        return $this->belongsTo(ReminderCategory::class, 'reminder_category_id');
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory() {
        return ReminderFactory::new();
    }
}
