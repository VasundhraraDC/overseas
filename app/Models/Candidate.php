<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'mobile_number',
        'verified',   // ✅ add this
        'whatsapp_number',
        'email_id',
        'verified_email',   // ✅ new field
        'date_of_birth',
        'height_cms',
        'district',
        'tehsil',
        'detail_address',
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
        'grad_pg_details',

        // Work Experience
        'previous_work_experience',
        'total_work_experience',
        'national_work_experience',
        'international_work_experience',

        // Languages & Skills
        'languages_known',
        'other_languages_certifications',
        'preferred_job_role',
        'additional_skills',

        'profile_image',  // ✅ new
    ];

      // JWT required methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
