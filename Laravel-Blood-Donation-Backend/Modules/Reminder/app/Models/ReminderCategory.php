<?php

namespace Modules\Reminder\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReminderCategory extends Model {
    use HasFactory;

    protected $fillable = ['name', 'description'];

       // 🔗 Belongs to a user (but user can be null)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // 🔗 Has many reminders
    public function reminders() {
        return $this->hasMany(Reminder::class, 'reminder_category_id');
    }
    // 🔗 Many-to-many with users
    public function users() {
        return $this->belongsToMany(
            User::class,
            'reminder_category_user',
            'reminder_category_id',
            'user_id'
        )->withTimestamps();
    }
}
