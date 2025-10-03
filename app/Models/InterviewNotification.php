<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InterviewNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'interview_request_id',
        'sent_by',
        'sent_at',
        'total_candidates',
        'success_count',
        'fail_count',
    ];

    protected $casts = [
        'sent_at'        => 'datetime',
        'total_candidates' => 'integer',
        'success_count'    => 'integer',
        'fail_count'       => 'integer',
    ];

    public function request()   { return $this->belongsTo(InterviewRequest::class, 'interview_request_id'); }
    public function sender()    { return $this->belongsTo(User::class, 'sent_by'); }
    public function recipients(){ return $this->hasMany(InterviewNotificationRecipient::class, 'notification_id'); }
}