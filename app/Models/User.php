<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'role',
        'mobile_number',
        'verified',   // ✅ add this
        'whatsapp_number',
        'email',
        'verified_email',   // ✅ new field
        'date_of_birth',
        'height_in_cms',
        'address_of_candidate',
        'district',
        'tehsil',
        'detail_address_for_communication',
        'passport',
        'aadhaar_details',
        'pincode',
        'driving_license',

        // Travel Levels
        'tvl_lv_national',
        'tvl_lv_international',
        'tvl_hv_national',
        'tvl_hv_international',
        'ntvl_mc_national',
        'ntvl_mc_international',
        'ntvl_fw_national',
        'ntvl_fw_international',

        // License & Qualification
        'license_details',
        'qualification',
        'graduation_post_graduation_details',

        // Work Experience
        'previous_work_experience',
        'total_work_experience',
        'national_work_experience_details',
        'international_work_experience_details',

        // Languages & Skills
        'languages_known',
        'other_languages_and_certifications',
        'preferred_job_role',
        'additional_skills',

        'profile_image',  // ✅ new
         // 📄 Newly added document fields
        'resume_file',
        'passport_copy',
        'visa_or_work_permit',
        'education_certificates',
        'photograph',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    /* ---------------- Relationships ---------------- */

    public function recruiter()
    {
        return $this->hasOne(Recruiter::class);
    }

    // A candidate's job applications
    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'user_id');
    }

    /* ---------------- Accessors ---------------- */

    // Unified display name
    public function getNameAttribute(): string
    {
        $parts = array_filter([
            $this->first_name ?? '',
            $this->middle_name ?? '',
            $this->last_name ?? '',
        ]);

        return trim(implode(' ', $parts)) ?: 'Candidate #'.$this->id;
    }

    /* ---------------- Scopes ---------------- */

    // Use this if your canonical role for candidates is 'candidate'
    public function scopeCandidates($query)
    {
        return $query->where('role', 'candidate');
    }

    public function createdInterviewRequests()
{
    return $this->hasMany(\App\Models\InterviewRequest::class, 'created_by');
}

public function approvedInterviewRequests()
{
    return $this->hasMany(\App\Models\InterviewRequest::class, 'approved_by');
}

public function sentInterviewNotifications()
{
    return $this->hasMany(\App\Models\InterviewNotification::class, 'sent_by');
}
}