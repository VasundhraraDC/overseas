@extends('layouts.auth')
@section('title', 'Registration Form')

@section('content')
<style>
    html {
        overflow-y: scroll; /* Always show scrollbar */
    }
    body {
        background-color: #f4f6f9;
    }
    .card {
        border-radius: 8px;
    }
    .section-title {
        font-weight: bold;
        font-size: 18px;
        color: #1565c0;
        border-bottom: 2px solid #1565c0;
        padding-bottom: 5px;
        margin-top: 20px;
        margin-bottom: 15px;
    }
</style>

<div class="container-fluid my-4">
    <div class="container">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Candidate Registration</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="row g-3">
                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <!-- Gender -->
                        <div class="col-md-6">
                            <label class="form-label d-block">Gender *</label>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="gender" value="Male">
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="gender" value="Female">
                                <label class="form-check-label">Female</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="gender" value="Other">
                                <label class="form-check-label">Other</label>
                            </div>
                        </div>
                        <!-- Mobile -->
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number *</label>
                            <input type="text" class="form-control" name="mobile" required>
                        </div>
                        <!-- WhatsApp -->
                        <div class="col-md-6">
                            <label class="form-label">Whatsapp Number *</label>
                            <input type="text" class="form-control" name="whatsapp" required>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label">Email ID *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <!-- DOB -->
                        <div class="col-md-3">
                            <label class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                        <!-- Height -->
                        <div class="col-md-3">
                            <label class="form-label">Height (in cms) *</label>
                            <input type="number" class="form-control" name="height" required>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="section-title">Address of the Candidate</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">District *</label>
                            <input type="text" class="form-control" name="district" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tehsil *</label>
                            <input type="text" class="form-control" name="tehsil" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Detail Address *</label>
                            <textarea class="form-control" rows="2" name="address" required></textarea>
                            <div class="form-text">As per Aadhaar/Passport</div>
                        </div>
                    </div>

                    <!-- Identification -->
                    <div class="section-title">Identification Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label d-block">Passport *</label>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="passport" value="Yes">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="passport" value="No">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aadhaar Details *</label>
                            <input type="text" class="form-control" name="aadhaar" placeholder="Enter Aadhaar or 'NO'" required>
                        </div>
                    </div>

                    <!-- Driving License -->
                    <div class="section-title">Driving License</div>
                    <div class="mb-3">
                        <div class="form-check form-check-inline">
                            <input type="radio" class="form-check-input" name="dl_type" value="Transport">
                            <label class="form-check-label">Transport Vehicle License</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" class="form-check-input" name="dl_type" value="NonTransport">
                            <label class="form-check-label">Non Transport Vehicle License</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" class="form-check-input" name="dl_type" value="NA">
                            <label class="form-check-label">Not Available</label>
                        </div>
                    </div>

                    <!-- Transport License Details -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Light Vehicle - National</label>
                            <input type="text" class="form-control" name="lv_national">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Light Vehicle - International</label>
                            <input type="text" class="form-control" name="lv_international">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Heavy Vehicle - National</label>
                            <input type="text" class="form-control" name="hv_national">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Heavy Vehicle - International</label>
                            <input type="text" class="form-control" name="hv_international">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Motor Cycle - National</label>
                            <input type="text" class="form-control" name="mc_national">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Motor Cycle - International</label>
                            <input type="text" class="form-control" name="mc_international">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Four Wheeler - National</label>
                            <input type="text" class="form-control" name="fw_national">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Four Wheeler - International</label>
                            <input type="text" class="form-control" name="fw_international">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Other License Info</label>
                            <textarea class="form-control" rows="2" name="other_license"></textarea>
                        </div>
                    </div>

                    <!-- Qualification -->
                    <div class="section-title">Qualification</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Highest Qualification *</label>
                            <select class="form-select" name="qualification" required>
                                <option value="">Select</option>
                                <option>10th</option>
                                <option>12th</option>
                                <option>Graduation</option>
                                <option>Post Graduation</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Graduation/Post Graduation Details</label>
                            <textarea class="form-control" rows="1" name="grad_details"></textarea>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="section-title">Languages Known</div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Language</th>
                                <th>Read</th>
                                <th>Write</th>
                                <th>Speak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>English</td>
                                <td><input type="checkbox" name="english_read"></td>
                                <td><input type="checkbox" name="english_write"></td>
                                <td><input type="checkbox" name="english_speak"></td>
                            </tr>
                            <tr>
                                <td>Hindi</td>
                                <td><input type="checkbox" name="hindi_read"></td>
                                <td><input type="checkbox" name="hindi_write"></td>
                                <td><input type="checkbox" name="hindi_speak"></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="mb-3">
                        <label class="form-label">Other Languages & Certifications</label>
                        <textarea class="form-control" rows="2" name="other_languages"></textarea>
                    </div>

                    <!-- Job Role -->
                    <div class="section-title">Preferred Job Role *</div>
                    <select class="form-select mb-3" name="job_role" required>
                        <option value="">Select Job Role</option>
                        <option>Carpenter</option>
                        <option>Cashiers</option>
                        <option>Cleaner</option>
                        <option>Concierge</option>
                        <option>Construction Worker</option>
                        <option>Crane Operator</option>
                        <option>Delivery Personnel</option>
                        <option>Doctor</option>
                        <option>Drilling Supervisor</option>
                        <option>Driver (Heavy Vehicle)</option>
                        <option>Driver (Light Vehicle)</option>
                        <option>Electrician</option>
                        <option>Freight and Cargo Handler</option>
                        <option>Ground Staff</option>
                        <option>Hotel Manager</option>
                        <option>House Helper</option>
                        <option>Mason</option>
                        <option>Medical Technician</option>
                        <option>Motor Cycle rider</option>
                        <option>Nurse</option>
                        <option>Painter</option>
                        <option>Pharmacist</option>
                        <option>Pipeline technician</option>
                        <option>Plumber</option>
                        <option>Rig Operator</option>
                        <option>Security Guard</option>
                        <option>Site Supervisor</option>
                        <option>Tour guide</option>
                        <option>Waiter</option>
                        <option>Welder</option>
                    </select>

                    <!-- Additional Skills -->
                    <div class="mb-3">
                        <label class="form-label">Additional Skills</label>
                        <textarea class="form-control" rows="2" name="skills"></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-5 py-2">Submit Registration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
