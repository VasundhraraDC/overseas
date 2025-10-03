@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Post a New Job</h2>

    <form action="{{ route('jobs.store') }}" method="POST">
        @csrf

        {{-- 1. Job Basics --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Job Basics</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label>Job Title</label>
                <input type="text" name="job_title" class="form-control" required>
            </div>
            <div>
                <label>Reference ID</label>
                <input type="text" name="job_reference" class="form-control">
            </div>
            <div>
                <label>Category</label>
                <input type="text" name="category" class="form-control" required>
            </div>
            <div>
                <label>Sub-Category</label>
                <input type="text" name="sub_category" class="form-control">
            </div>
            <div>
                <label>Job Type</label>
                <select name="job_type" class="form-control" required>
                    <option>Full-time</option>
                    <option>Part-time</option>
                    <option>Contract</option>
                    <option>Internship</option>
                    <option>Freelance</option>
                </select>
            </div>
            <div>
                <label>Work Mode</label>
                <select name="work_mode" class="form-control">
                    <option>On-site</option>
                    <option>Remote</option>
                    <option>Hybrid</option>
                </select>
            </div>
        </div>

        {{-- 2. Location & Time --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Location & Time</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Country</label><input type="text" name="country" class="form-control" required></div>
            <div><label>State</label><input type="text" name="state" class="form-control"></div>
            <div><label>City</label><input type="text" name="city" class="form-control" required></div>
            <div><label>ZIP Code</label><input type="text" name="zip" class="form-control"></div>
            <div><label>Working Hours</label><input type="text" name="working_hours" class="form-control"></div>
            <div><label>Time Zone</label><input type="text" name="time_zone" class="form-control"></div>
        </div>

        {{-- 3. Compensation --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Compensation & Benefits</h3>
        <div class="grid grid-cols-3 gap-4">
            <div><label>Salary Min</label><input type="text" name="salary_min" class="form-control"></div>
            <div><label>Salary Max</label><input type="text" name="salary_max" class="form-control"></div>
            <div>
                <label>Salary Period</label>
                <select name="salary_period" class="form-control">
                    <option value="month">Per Month</option>
                    <option value="year">Per Year</option>
                    <option value="hour">Per Hour</option>
                </select>
            </div>
        </div>
        <div>
            <label>Benefits</label>
            <textarea name="benefits" class="form-control"></textarea>
        </div>

        {{-- 4. Experience & Qualifications --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Experience & Qualifications</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control"></div>
            <div>
                <label>Education Level</label>
                <select name="education_level" class="form-control">
                    <option>High School</option>
                    <option>Bachelor</option>
                    <option>Master</option>
                    <option>PhD</option>
                </select>
            </div>
        </div>
        <div>
            <label>Skills</label>
            <textarea name="skills" class="form-control" placeholder="e.g. PHP, Laravel, React"></textarea>
        </div>
        <div>
            <label>Certifications</label>
            <input type="text" name="certifications" class="form-control">
        </div>
        <div>
            <label>Languages</label>
            <input type="text" name="languages" class="form-control">
        </div>

        {{-- 5. Job Description --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Job Description</h3>
        <div>
            <label>Summary</label>
            <textarea name="summary" class="form-control"></textarea>
        </div>
        <div>
            <label>Responsibilities</label>
            <textarea name="responsibilities" class="form-control"></textarea>
        </div>
        <div>
            <label>Deliverables</label>
            <textarea name="deliverables" class="form-control"></textarea>
        </div>
        <div>
            <label>Working Conditions</label>
            <input type="text" name="working_conditions" class="form-control">
        </div>

        {{-- 6. Company Info --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Company Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Company Name</label><input type="text" name="company_name" class="form-control" required></div>
            <div><label>Company Size</label><input type="text" name="company_size" class="form-control"></div>
            <div><label>Website</label><input type="url" name="company_website" class="form-control"></div>
            <div><label>Industry</label><input type="text" name="industry_sector" class="form-control"></div>
        </div>
        <div>
            <label>Company Description</label>
            <textarea name="company_description" class="form-control"></textarea>
        </div>

        {{-- 7. Application Process --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Application Process</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Application Deadline</label><input type="date" name="application_deadline" class="form-control"></div>
            <div>
                <label>Application Method</label>
                <select name="apply_method" class="form-control">
                    <option value="email">Email</option>
                    <option value="portal">Portal</option>
                </select>
            </div>
            <div><label>Contact Person</label><input type="text" name="apply_contact_person" class="form-control"></div>
            <div><label>Email</label><input type="email" name="apply_email" class="form-control"></div>
        </div>
        <div>
            <label>Documents Required</label>
            <input type="text" name="documents_required" class="form-control" placeholder="e.g. Resume, Cover Letter">
        </div>

        {{-- 8. Visa / Relocation --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Visa & Relocation</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label><input type="checkbox" name="visa_sponsorship" value="1"> Visa Sponsorship Available</label>
            </div>
            <div>
                <label><input type="checkbox" name="relocation_assistance" value="1"> Relocation Assistance Provided</label>
            </div>
        </div>

        {{-- 9. Settings --}}
        <h3 class="text-xl font-semibold mt-6 mb-2">Job Settings</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Preferred Start Date</label><input type="date" name="preferred_start_date" class="form-control"></div>
            <div><label>Probation Period</label><input type="text" name="probation_period" class="form-control"></div>
            <div>
                <label>Travel Required?</label>
                <select name="travel_required" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
            <div>
                <label>Visibility</label>
                <select name="visibility" class="form-control">
                    <option>Public</option>
                    <option>Private</option>
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status" class="form-control">
                    <option>Draft</option>
                    <option>Active</option>
                    <option>Closed</option>
                </select>
            </div>
            <div>
                <label>Posting Duration (days)</label>
                <input type="number" name="posting_duration" class="form-control" value="30">
            </div>
        </div>

        {{-- Submit --}}
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Post Job</button>
        </div>
    </form>
</div>
@endsection
