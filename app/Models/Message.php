<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
   protected $fillable = [
    'sender_id',
    'recipient_id',
    'job_post_id',
    'type',
    'subject',
    'body',
    'is_read',
];
    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Who sent it (usually a recruiter user)
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Who receives it (the candidate user)
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    // Optional: link to a job for “matching” notifications
    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class, 'job_post_id');
    }
}
