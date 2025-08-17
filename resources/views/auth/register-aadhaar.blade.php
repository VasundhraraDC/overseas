@extends('layouts.auth-wide')

@section('title', 'Candidate Registration')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-center">Candidate Registration</h3>

    {{-- Aadhaar QR Upload (kept) --}}
    <div class="mb-4">
        <label for="qr_image" class="form-label fw-semibold">Upload Aadhaar QR</label>
        <input type="file" id="qr_image" class="form-control" accept="image/*">
        <button type="button" id="scan_qr" class="btn btn-primary mt-2">Scan & Autofill</button>
        <div class="form-text">Upload the QR from Aadhaar to auto-fill available details.</div>
    </div>

    <form action="{{ route('register.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf

        {{-- Basic Details --}}
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="Name" placeholder="Your answer" class="form-control" required>
            </div>

           

            <div class="col-md-6">
                <label class="form-label">Gender<span class="text-danger">*</span></label>
                <input type="text" name="Gender" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                <input type="tel" name="Mobile_Number" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Whatsapp Number <span class="text-danger">*</span></label>
                <input type="tel" name="Whatsapp_Number" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Email ID <span class="text-danger">*</span></label>
                <input type="email" name="Email_ID" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                <input type="text" name="Date_of_Birth" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Height (in cms) <span class="text-danger">*</span></label>
                <input type="number" name="Height_(in_cms)" class="form-control" placeholder="Your answer" min="0" step="1" required>
            </div>

           {{-- Address Section --}}
            <h5 class="fw-bold mt-4 mb-3">ADDRESS OF THE CANDIDATE</h5>

            <div class="col-md-6">
                <label class="form-label">District <span class="text-danger">*</span></label>
                <input type="text" name="District" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tehsil <span class="text-danger">*</span></label>
                <input type="text" name="Tehsil" placeholder="Your answer" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Detail Address for Communication <span class="text-danger">*</span></label>
                <textarea name="Detail_Address_for_Communication" class="form-control" rows="2" required></textarea>
                <div class="form-text">
                    Please enter the detailed address for communication as per address proof (Aadhaar/Passport)
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label d-block">Passport <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" id="passport_yes" type="radio" name="Passport" value="Yes" required>
                    <label class="form-check-label" for="passport_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" id="passport_no" type="radio" name="Passport" value="No">
                    <label class="form-check-label" for="passport_no">No</label>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Aadhaar Details <span class="text-danger">*</span></label>
                <input type="num" name="Aadhaar_Details" class="form-control" maxlength="12" required>
                <div class="form-text">Please enter Aadhaar Number — NOTE: If not available please enter 'NO'</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Pincode</label>
                <input type="text" name="Pincode" class="form-control" maxlength="10">
            </div>
        </div>

        <hr class="my-4">

        {{-- Driving License --}}
        <div class="mb-3">
            <label class="form-label">Driving License <span class="text-danger">*</span></label>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" id="dl_tvl" type="radio" name="Driving_License" value="Transport Vehicle License" required>
                        <label class="form-check-label" for="dl_tvl">Transport Vehicle License</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" id="dl_ntvl" type="radio" name="Driving_License" value="Non Transport Vehicle License">
                        <label class="form-check-label" for="dl_ntvl">Non Transport Vehicle License</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" id="dl_none" type="radio" name="Driving_License" value="Not Available">
                        <label class="form-check-label" for="dl_none">Not Available</label>
                    </div>
                </div>
            </div>
        </div>

        {{-- License Details --}}
        <div class="mb-3">
            <h5 class="fw-bold mt-4 mb-3">License Details</h5>

            {{-- Transport Vehicle License Details --}}
            <div class="border rounded p-3 mb-3">
                <div class="fw-semibold mb-2">Transport Vehicle License Details</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="fw-semibold mb-2">Light Vehicle</div>
                        <div class="form-check">
                            <input class="form-check-input" id="tvl_lv_nat" type="checkbox" name="National_License_(Light_Vehicle)">
                            <label class="form-check-label" for="tvl_lv_nat">National License</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" id="tvl_lv_int" type="checkbox" name="International_License_(Light_Vehicle)">
                            <label class="form-check-label" for="tvl_lv_int">International License</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-semibold mb-2">Heavy Vehicle</div>
                        <div class="form-check">
                            <input class="form-check-input" id="tvl_hv_nat" type="checkbox" name="National_License_(Heavy_Vehicle)">
                            <label class="form-check-label" for="tvl_hv_nat">National License</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" id="tvl_hv_int" type="checkbox" name="International_License_(Heavy_Vehicle)">
                            <label class="form-check-label" for="tvl_hv_int">International License</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Non-Transport Vehicle License Details --}}
            <div class="border rounded p-3">
                <div class="fw-semibold mb-2">Non-Transport Vehicle License</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="fw-semibold mb-2">Motor cycle</div>
                        <div class="form-check">
                            <input class="form-check-input" id="ntvl_mc_nat" type="checkbox" name="National_License_(Motor_cycle)">
                            <label class="form-check-label" for="ntvl_mc_nat">National License</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" id="ntvl_mc_int" type="checkbox" name="International_License_(Motor cycle)">
                            <label class="form-check-label" for="ntvl_mc_int">International License</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-semibold mb-2">Four wheeler</div>
                        <div class="form-check">
                            <input class="form-check-input" id="ntvl_fw_nat" type="checkbox" name="National_License_(Four_wheeler)">
                            <label class="form-check-label" for="ntvl_fw_nat">National License</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" id="ntvl_fw_int" type="checkbox" name="International_License_(Four_wheeler)">
                            <label class="form-check-label" for="ntvl_fw_int">International License</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Other information regarding License, if any.</label>
                <textarea name="License_Details" class="form-control" rows="2" placeholder="Your answer"></textarea>
            </div>
        </div>

        <hr class="my-4">

        {{-- Qualifications and Work Experience --}}
<h5 class="fw-bold mt-4 mb-3">Qualifications and Work Experience</h5>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Qualification <span class="text-danger">*</span></label>
        <select name="Qualification" class="form-select" required>
            <option value="">Please select the highest Qualification</option>
            <option>10th</option>
            <option>12th</option>
            <option>Graduation</option>
            <option>Post Graduation</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Graduation/Post Graduation Details</label>
        <input type="text" name="Graduation/Post_Graduation_Details" class="form-control"
               placeholder="Your answer">
        <div class="form-text">
            Please enter the Graduation/Post Graduation Details, if applicable in the following format:
            Degree - Specific field (if any) - Year of completion.
        </div>
    </div>
</div> {{-- End Qualifications row --}}

<hr class="my-4">

{{-- National and International Work Experience --}}
<h5 class="fw-bold mt-4 mb-3">National and International Work Experience</h5>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label d-block">Previous Work Experience <span class="text-danger">*</span></label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" id="pwe_yes" type="radio" name="Previous_Work_Experience" value="Yes" required>
            <label class="form-check-label" for="pwe_yes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" id="pwe_no" type="radio" name="Previous_Work_Experience" value="No">
            <label class="form-check-label" for="pwe_no">No</label>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Total work experience <span class="text-danger">*</span></label>
        <input type="number" name="Total_work_experience" class="form-control" min="0" step="1"
               placeholder="Your answer" required>
        <div class="form-text">Please enter the total work experience in months</div>
    </div>

    <div class="col-12">
        <label class="form-label">National Work experience details <span class="text-danger">*</span></label>
        <textarea name="National_Work_experience_details" class="form-control" rows="2" required
                  placeholder="Your answer"></textarea>
        <div class="form-text">
            Enter the experience details in this format only:<br>
            Designation - Name of the Organization/Employer - Duration of the work (in number of months)<br>
            If not available please enter 'NA'
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">International Work experience details <span class="text-danger">*</span></label>
        <textarea name="International_Work_experience_details" class="form-control" rows="2" required
                  placeholder="Your answer"></textarea>
        <div class="form-text">
            Enter the experience details in this format only:<br>
            Designation - Name of the Country - Name of the Organization/Employer - Duration of the work (in number of months)<br>
            If not available please enter 'NA'
        </div>
    </div>
</div> {{-- End Work Experience row --}}


        <hr class="my-4">

        {{-- Languages Proficiency --}}
        <h5 class="fw-bold mt-4 mb-3">Languages Proficiency</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Languages Known</th>
                        <th class="text-center">Read</th>
                        <th class="text-center">Write</th>
                        <th class="text-center">Speak</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>English</td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="English" data-skill="Read"></td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="English" data-skill="Write"></td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="English" data-skill="Speak"></td>
                    </tr>
                    <tr>
                        <td>Hindi</td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="Hindi" data-skill="Read"></td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="Hindi" data-skill="Write"></td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" data-lang="Hindi" data-skill="Speak"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Hidden text area to capture languages as a single field (to match your model name) --}}
        <textarea name="Languages_Known" class="form-control d-none" id="languages_known_store"></textarea>

        <div class="mt-3">
            <label class="form-label">Other Languages and Certifications</label>
            <textarea name="Other_Languages_and_Certifications" class="form-control" rows="2"
                      placeholder="Your answer"></textarea>
            <div class="form-text">
                If the candidate knows any other language, then you are requested to enter the information in this format:
                Language - Proficiency in the language(Read, Write, Speak) - Certification if any.
            </div>
        </div>

        <hr class="my-4">

        {{-- Job Role and Skills --}}
        <h5 class="fw-bold mt-4 mb-3">Job Role and Skills</h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Preferred Job Role <span class="text-danger">*</span></label>
                <select name="Preferred_Job_Role" class="form-select" required>
                    <option value="">Select a role</option>
                    <option>Carpenter</option>
                    <option>Cashiers</option>
                    <option>Cleaner</option>
                    <option>Conceirge</option>
                    <option>Construction Worker</option>
                    <option>Crane Operator</option>
                    <option>Delivery Personel</option>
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
            </div>

            <div class="col-md-6">
                <label class="form-label">Additional Skills</label>
                <textarea name="Additional_Skills" class="form-control" rows="2"
                          placeholder="Your answer"></textarea>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success px-4">Register</button>
        </div>
    </form>
</div>

{{-- JS: Bootstrap validation + Aadhaar QR autofill + Languages serialization --}}
@push('scripts')
<script>
(function () {
    'use strict';
    // Bootstrap validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function (event) {
            serializeLanguages(); // pack language checkboxes into hidden field
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Languages: pack selections into "Languages Known" textarea (hidden)
    function serializeLanguages() {
        const checks = document.querySelectorAll('input[type="checkbox"][data-lang][data-skill]');
        const map = {};
        checks.forEach(c => {
            const lang = c.getAttribute('data-lang');
            const skill = c.getAttribute('data-skill');
            map[lang] = map[lang] || { Read: false, Write: false, Speak: false };
            map[lang][skill] = c.checked || map[lang][skill];
        });
        const parts = [];
        Object.keys(map).forEach(lang => {
            const s = [];
            if (map[lang].Read) s.push('Read');
            if (map[lang].Write) s.push('Write');
            if (map[lang].Speak) s.push('Speak');
            if (s.length) parts.push(`${lang}: ${s.join(', ')}`);
        });
        document.getElementById('languages_known_store').value = parts.join(' | ');
    }

    // Aadhaar QR Scan & Autofill
    document.getElementById('scan_qr').addEventListener('click', function () {
        const file = document.getElementById('qr_image').files[0];
        if (!file) {
            alert('Please select a QR image first');
            return;
        }
        const formData = new FormData();
        formData.append('qr_image', file);

        fetch('{{ route("aadhaar.parseQrImage") }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (!res.data) {
                alert(res.error || 'Unable to read Aadhaar QR');
                return;
            }
            // Fill matching inputs by exact "name" (spaces & parentheses allowed)
            for (const key in res.data) {
                const val = res.data[key] ?? '';
                // Try input
                let el = document.querySelector(`[name="${key}"]`);
                if (!el) continue;

                if (el.tagName === 'SELECT') {
                    Array.from(el.options).forEach(o => {
                        if ((o.value || o.text).toLowerCase() === String(val).toLowerCase()) {
                            o.selected = true;
                        }
                    });
                } else if (el.type === 'radio') {
                    const radios = document.querySelectorAll(`input[type="radio"][name="${key}"]`);
                    radios.forEach(r => {
                        if (String(r.value).toLowerCase() === String(val).toLowerCase()) r.checked = true;
                    });
                } else {
                    el.value = val;
                }
            }
        })
        .catch(() => alert('QR scan failed. Please try again.'));
    });
})();
</script>
@endpush
@endsection
