<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recruiter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_name',
        'organization_type',
        'registration_number',
        'date_of_incorporation',
        'pan_number',
        'gst_number',
        'registered_office_address',
        'branch_offices',
        'authorized_name',
        'designation',
        'mobile_number',
        'email',
        'alternate_contact',
        'ra_number',
        'valid_till',
        'ra_certificate',
        'sectors',
        'countries',
        'avg_candidates_per_year',
        'partnering_with_foreign_employers',
        'mou_contract',
        'company_registration_certificate',
        'pan_card_file',
        'gst_certificate_file',
        'emigration_certificate_file',
        'mou_agreement_file',
        'company_profile_file',
        'office_photos',
        'authorized_signatory_id',
       'status', // ✅ newly added column
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function interviewRequests()
{
    return $this->hasMany(\App\Models\InterviewRequest::class);
}
}
