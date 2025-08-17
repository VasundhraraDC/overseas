<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'Gender' => 'required|string|max:10',
            'Date_of_Birth' => 'required|string|max:20',
            'Mobile_Number' => 'required|string|max:20|unique:candidates,mobile_number',
            'Whatsapp_Number' => 'nullable|string|max:20',
            'Email_ID' => 'required|email|max:255|unique:candidates,email_id',
            'Height_(in_cms)' => 'nullable|integer',
            'District' => 'nullable|string|max:255',
            'Tehsil' => 'nullable|string|max:255',
            'Detail_Address_for_Communication' => 'nullable|string|max:500',
            'Passport' => 'nullable|string|max:10',
            'Aadhaar_Details' => 'nullable|string|max:20',
            'Pincode' => 'nullable|string|max:10',
            'Driving_License' => 'nullable|string|max:100',

            // Travel & License
            'National_License_(Light_Vehicle)'=> 'nullable',
            'National_License_(Heavy_Vehicle)'=> 'nullable',
            'National_License_(Motor_cycle)'=> 'nullable',
            'National_License_(Four_wheeler)'=> 'nullable',

            'International_License_(Light_Vehicle)' => 'nullable',
            'International_License_(Heavy_Vehicle)' => 'nullable',
            'International_License_(Motor_cycle)' => 'nullable',
            'International_License_(Four_wheeler)' => 'nullable',
            'License_Details' => 'nullable|string',

            // Qualification
            'Qualification' => 'nullable|string|max:100',
            'Graduation/Post_Graduation_Details' => 'nullable|string|max:500',

            // Work
            'Previous_Work_Experience' => 'nullable|string|max:10',
            'Total_work_experience' => 'nullable|integer',
            'National_Work_experience_details' => 'nullable|string|max:500',
            'International_Work_experience_details' => 'nullable|string|max:500',

            // Languages & Skills
            'Languages_Known' => 'nullable|string|max:500',
            'Other_Languages_and_Certifications' => 'nullable|string|max:500',
            'Preferred_Job_Role' => 'nullable|string|max:255',
            'Additional_Skills' => 'nullable|string|max:500',
        ]);

        // Prepare data
        $data = [
            'name' => $validated['Name'],
            'gender' => $validated['Gender'],
            'date_of_birth' => $validated['Date_of_Birth'],
            'mobile_number' => $validated['Mobile_Number'],
            'whatsapp_number' => $request->Whatsapp_Number ?? null,
            'email_id' => $validated['Email_ID'],
            'height_cms' => $request->input('Height_(in_cms)'),
            'district' => $request->input('District'),
            'tehsil' => $request->input('Tehsil'),
            'detail_address' => $request->input('Detail_Address_for_Communication'),
            'passport' => $request->input('Passport'),
            'aadhaar_details' => $request->input('Aadhaar_Details'),
            'pincode' => $request->input('Pincode'),
            'driving_license' => $request->input('Driving_License'),

            // Travel licenses (checkboxes)
            'tvl_lv_national' => $request->has('National_License_(Light_Vehicle)') ? 1 : 0,
            'tvl_hv_national' => $request->has('National_License_(Heavy_Vehicle)') ? 1 : 0,
            'ntvl_mc_national' => $request->has('National_License_(Motor_cycle)') ? 1 : 0,
            'ntvl_fw_national' => $request->has('National_License_(Four_wheeler)') ? 1 : 0,



            'tvl_lv_international' => $request->has('International_License_(Light_Vehicle)') ? 1 : 0,
            'tvl_hv_international' => $request->has('International_License_(Heavy_Vehicle)') ? 1 : 0,
            'ntvl_mc_international' => $request->has('International_License_(Motor_cycle)') ? 1 : 0,
            'ntvl_fw_international' => $request->has('International_License_(Four_wheeler)') ? 1 : 0,

            'license_details' => $request->input('License_Details'),
            'qualification' => $request->input('Qualification'),
            'grad_pg_details' => $request->input('Graduation/Post_Graduation_Details'),
            'previous_work_experience' => $request->input('Previous_Work_Experience'),
            'total_work_experience' => $request->input('Total_work_experience'),
            'national_work_experience' => $request->input('National_Work_experience_details'),
            'international_work_experience' => $request->input('International_Work_experience_details'),
            'languages_known' => $request->input('Languages_Known'),
            'other_languages_certifications' => $request->input('Other_Languages_and_Certifications'),
            'preferred_job_role' => $request->input('Preferred_Job_Role'),
            'additional_skills' => $request->input('Additional_Skills'),
        ];

        Candidate::create($data);

        return redirect()->route('login')
        ->with('success', 'You have successfully registered! Please login to continue.');
    }
}
