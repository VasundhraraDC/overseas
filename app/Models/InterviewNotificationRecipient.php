<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InterviewNotificationRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_id',
        'user_id',
        'inbox_sent',
        'email_sent',
        'email_status',
        'email_error',
    ];

    protected $casts = [
        'inbox_sent' => 'boolean',
        'email_sent' => 'boolean',
    ];

    public function notification() { return $this->belongsTo(InterviewNotification::class, 'notification_id'); }
    public function user()         { return $this->belongsTo(User::class); }
}