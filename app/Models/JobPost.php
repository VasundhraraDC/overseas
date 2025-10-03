<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruiter_id','job_title','job_reference','category','sub_category','job_type','work_mode',
        'country','state','city','zip','working_hours','time_zone',
        'salary_min','salary_max','salary_period','benefits',
        'experience_years','education_level','skills','certifications','languages',
        'summary','responsibilities','deliverables','working_conditions',
        'company_name','company_description','company_size','company_website','industry_sector',
        'application_deadline','apply_method','apply_email','apply_contact_person','documents_required',
        'visa_sponsorship','relocation_assistance','preferred_start_date','probation_period','travel_required',
        'visibility','status','posting_duration'
    ];

    protected $casts = [
        'visa_sponsorship'      => 'boolean',
        'relocation_assistance' => 'boolean',
        'travel_required'       => 'boolean',
        'posting_duration'      => 'integer',
        'experience_years'      => 'integer',
        'salary_min'            => 'decimal:2',
        'salary_max'            => 'decimal:2',
        'application_deadline'  => 'date',
        'preferred_start_date'  => 'date',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */

    public function recruiter()
    {
        return $this->belongsTo(Recruiter::class);
    }

    // All JobApplication rows for this job
    public function applications()
    {
        return $this->hasMany(\App\Models\JobApplication::class, 'job_id');
    }

    // Shortcut to the users who applied (via pivot)
    public function applicants()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'job_applications',
            'job_id',
            'user_id'
        )->withTimestamps();
    }

    /* ---------------- Scopes ---------------- */

    // Only jobs marked Active (case-insensitive)
    public function scopeActive($query)
    {
        return $query->whereRaw('LOWER(status) = ?', ['active']);
    }

    // Jobs owned by a recruiter
    public function scopeOwnedBy($query, $recruiterId)
    {
        return $query->where('recruiter_id', $recruiterId);
    }

    // Handy when you need counts in lists
    public function scopeWithApplicationCounts($query)
    {
        return $query->withCount('applications');
    }

    /* ---------------- Accessors / Helpers ---------------- */

    // Combined location string "City, State, Country"
    public function getLocationFullAttribute(): string
    {
        return collect([$this->city, $this->state, $this->country])
            ->filter(fn ($v) => filled($v))
            ->implode(', ');
    }

    // Normalize status writes to lowercase (keeps DB consistent)
    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = is_string($value) ? strtolower($value) : $value;
    }

    // Quick boolean check
    public function getIsActiveAttribute(): bool
    {
        return strtolower((string)$this->status) === 'active';
    }


    public function interviewRequests()
{
    return $this->hasMany(\App\Models\InterviewRequest::class, 'job_post_id');
}
}