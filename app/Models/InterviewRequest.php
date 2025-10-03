<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InterviewRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruiter_id',
        'job_post_id',
        'mode',            // 'online' | 'offline'
        'interview_at',    // datetime
        'duration_min',    // int (minutes)
        'venue',           // if offline
        'platform',        // if online (Google Meet, Zoom, etc.)
        'meeting_link',    // if online
        'timezone',        // e.g. 'Asia/Kolkata'
        'notes',
        'status',          // 'pending' | 'approved' | 'rejected'
        'created_by',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'interview_at' => 'datetime',
        'approved_at'  => 'datetime',
        'duration_min' => 'integer',
    ];

    /* ---------------- Relationships ---------------- */
    public function recruiter()
    {
        return $this->belongsTo(Recruiter::class);
    }

    public function jobPost()
    {
        return $this->belongsTo(JobPost::class, 'job_post_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function notifications()
    {
        return $this->hasMany(InterviewNotification::class);
    }

    /* ---------------- Scopes ---------------- */
    public function scopeLatestFirst($q)
    {
        return $q->orderByDesc('created_at');
    }

    /**
     * Admin search by agency name (LIKE) or recruiter numeric ID.
     * $term can be agency name fragment or the recruiter id.
     */
    public function scopeSearch($q, ?string $term)
    {
        if (!$term) {
            return $q;
        }

        return $q->whereHas('recruiter', function ($r) use ($term) {
            $r->where(function ($sub) use ($term) {
                $sub->where('agency_name', 'like', '%' . $term . '%');

                if (is_numeric($term)) {
                    $sub->orWhere('id', (int) $term);
                }
            });
        });
    }

    /* ---------------- Accessors / Helpers ---------------- */
    public function getIsApprovedAttribute(): bool
    {
        return $this->status === 'approved';
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status === 'pending';
    }

    public function getIsRejectedAttribute(): bool
    {
        return $this->status === 'rejected';
    }

    /** Quick helpers to check mode */
    public function getIsOnlineAttribute(): bool
    {
        return $this->mode === 'online';
    }

    public function getIsOfflineAttribute(): bool
    {
        return $this->mode === 'offline';
    }
}