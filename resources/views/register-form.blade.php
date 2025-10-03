{{-- debug: reg v1 --}}

@extends('layouts.auth')
@section('title', 'Registration Form')

@section('content')
<style>
  /* Page backdrop */
  body { background: radial-gradient(1200px 600px at 10% -10%, #e9f0ff 0%, transparent 60%), #f7f8fb; }

  /* Glass card */
  .app-card {
    border: 0;
    border-radius: 16px;
    background: rgba(255,255,255,.9);
    box-shadow: 0 20px 35px -15px rgba(28, 39, 75, .25), 0 2px 8px rgba(28,39,75,.06);
    backdrop-filter: blur(4px);
  }
  .app-card .card-header {
    border: 0;
    border-radius: 16px 16px 0 0;
    background: linear-gradient(135deg,#0d6efd,#3f8cff);
    padding: 1rem 1.25rem;
  }

  /* Section headings */
  .section-title {
    position: relative;
    font-weight: 800;
    font-size: 1.05rem;
    letter-spacing:.2px;
    color: #0d47a1;
    margin: 1.75rem 0 .75rem;
    padding-left: .75rem;
  }
  .section-title::before{
    content:"";
    position:absolute; inset:0 auto 0 0;
    width: 4px; border-radius: 999px;
    background: linear-gradient(#0d6efd,#00bcd4);   
  }

  /* Floating labels – tighter */
  .form-floating>.form-control,
  .form-floating>.form-select { height: calc(3.25rem + 2px); }
  .form-floating>label{ color:#667085; }

  /* Drag & drop avatar */
  .avatar-drop {
    border: 2px dashed #cbd5e1;
    border-radius: 14px;
    padding: 1rem;
    background: #f8fafc;
    transition: .2s;
    text-align: center;
  }
  .avatar-drop.dragover{ border-color:#0d6efd; background:#eff6ff; }
  .avatar-preview{
    width: 84px; height:84px; border-radius:50%;
    object-fit: cover; display: none; margin: .5rem auto 0;
    box-shadow: 0 8px 20px rgba(13,110,253,.15);
  }
  .avatar-hint small{ color:#6b7280; }

  /* Fancy pill radios (Bootstrap 5 “btn-check”) */
  .btn-choice{ border-radius: 999px; padding:.55rem 1rem; }
  .btn-check:checked + .btn-choice{ box-shadow: inset 0 0 0 2px rgba(13,110,253,.35); }

  /* Table switches */
  .table td, .table th{ vertical-align: middle; }
  .table thead th{ font-weight: 700; color:#334155; background:#f8fafc; }

  /* Helper subtle hr */
  .soft-hr{ height:1px; border:0; background:linear-gradient(90deg,transparent,#e5e7eb,transparent); margin:1rem 0 1.25rem; }

  /* Submit button */
  .btn-gradient {
    background: linear-gradient(90deg,#0d6efd,#3f8cff);
    border: 0; color:#fff; font-weight:700;
    box-shadow: 0 10px 20px -10px rgba(13,110,253,.6);
  }
  .btn-gradient:hover{ filter: brightness(1.05); }
</style>

<div class="container py-4 py-md-5">
  <div class="container px-0 px-sm-2">
    <div class="card app-card shadow-lg">
      <div class="card-header text-white">
        <div class="d-flex align-items-center gap-2">
          <span class="badge rounded-pill bg-light text-primary fw-bold">New</span>
          <h4 class="mb-0 fw-bold">Candidate Registration</h4>
        </div>
        <div class="text-white-50 small mt-1">Create your profile to get matched with overseas opportunities.</div>
      </div>

      <div class="card-body p-3 p-md-4 p-lg-5">
        <form method="POST" enctype="multipart/form-data" novalidate>
          @csrf
          <div class="row g-4">

            {{-- Profile Picture --}}
            <div class="col-md-6">
              <div class="avatar-drop" id="avatarDrop">
                <i class="fa-regular fa-image text-primary fs-3"></i>
                <div class="mt-1 fw-semibold">Profile Picture</div>
                <div class="avatar-hint"><small>Drag & drop or click to upload (JPG/PNG)</small></div>
                <input type="file" name="profile_image" id="profile_image" class="form-control mt-3"
                       accept="image/*" capture="user" />
                <img id="avatarPreview" class="avatar-preview" alt="Preview">
              </div>
            </div>

            {{-- Name --}}
            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="name" id="name" placeholder=" " required>
                <label for="name">Name *</label>
              </div>
            </div>

            {{-- Gender --}}
            <div class="col-md-6">
              <div class="section-title mt-2">Gender *</div>
              <div class="d-flex flex-wrap gap-2">
                <input class="btn-check" type="radio" id="g_m" name="gender" value="Male" autocomplete="off">
                <label class="btn btn-outline-primary btn-choice" for="g_m"><i class="fa-solid fa-person me-1"></i> Male</label>

                <input class="btn-check" type="radio" id="g_f" name="gender" value="Female" autocomplete="off">
                <label class="btn btn-outline-primary btn-choice" for="g_f"><i class="fa-solid fa-person-dress me-1"></i> Female</label>

                <input class="btn-check" type="radio" id="g_o" name="gender" value="Other" autocomplete="off">
                <label class="btn btn-outline-primary btn-choice" for="g_o"><i class="fa-solid fa-venus-mars me-1"></i> Other</label>
              </div>
            </div>

            {{-- Mobile --}}
            <div class="col-md-6">
              <div class="form-floating">
                <input type="tel" class="form-control" name="mobile" id="mobile" placeholder=" "
                       inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>
                <label for="mobile">Mobile Number *</label>
              </div>
              <div class="form-text">10 digits, India format</div>
            </div>

            {{-- WhatsApp --}}
            <div class="col-md-6">
              <div class="form-floating">
                <input type="tel" class="form-control" name="whatsapp" id="whatsapp" placeholder=" "
                       inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>
                <label for="whatsapp">Whatsapp Number *</label>
              </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
              <div class="form-floating">
                <input type="email" class="form-control" name="email" id="email" placeholder=" " required>
                <label for="email">Email ID *</label>
              </div>
            </div>

            {{-- DOB --}}
            <div class="col-md-3">
              <div class="form-floating">
                <input type="date" class="form-control" name="dob" id="dob" placeholder=" " required>
                <label for="dob">Date of Birth *</label>
              </div>
            </div>

            {{-- Height --}}
            <div class="col-md-3">
              <div class="form-floating">
                <input type="number" class="form-control" name="height" id="height" placeholder=" " min="100" max="230" required>
                <label for="height">Height (in cms) *</label>
              </div>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Address --}}
          <div class="section-title">Address of the Candidate</div>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="district" id="district" placeholder=" " required>
                <label for="district">District *</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="tehsil" id="tehsil" placeholder=" " required>
                <label for="tehsil">Tehsil *</label>
              </div>
            </div>
            <div class="col-12">
              <div class="form-floating">
                <textarea class="form-control" name="address" id="address" placeholder=" " style="height: 100px" required></textarea>
                <label for="address">Detail Address *</label>
              </div>
              <div class="form-text">As per Aadhaar/Passport</div>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Identification --}}
          <div class="section-title">Identification Details</div>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="section-title mt-1 mb-2">Passport *</div>
              <div class="d-flex flex-wrap gap-2">
                <input class="btn-check" type="radio" id="pp_yes" name="passport" value="Yes" autocomplete="off">
                <label class="btn btn-outline-success btn-choice" for="pp_yes"><i class="fa-solid fa-passport me-1"></i> Yes</label>

                <input class="btn-check" type="radio" id="pp_no" name="passport" value="No" autocomplete="off">
                <label class="btn btn-outline-danger btn-choice" for="pp_no"><i class="fa-regular fa-circle-xmark me-1"></i> No</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="aadhaar" id="aadhaar" placeholder="Enter Aadhaar or 'NO'" maxlength="12">
                <label for="aadhaar">Aadhaar Details *</label>
              </div>
              <div class="form-text">Enter 12-digit Aadhaar or type <b>NO</b>.</div>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Driving License --}}
          <div class="section-title">Driving License</div>
          <div class="mb-2 d-flex flex-wrap gap-2">
            <input class="btn-check" type="radio" name="dl_type" id="dl_t" value="Transport">
            <label class="btn btn-outline-primary btn-choice" for="dl_t"><i class="fa-solid fa-truck me-1"></i> Transport</label>

            <input class="btn-check" type="radio" name="dl_type" id="dl_nt" value="NonTransport">
            <label class="btn btn-outline-primary btn-choice" for="dl_nt"><i class="fa-solid fa-car-side me-1"></i> Non Transport</label>

            <input class="btn-check" type="radio" name="dl_type" id="dl_na" value="NA">
            <label class="btn btn-outline-secondary btn-choice" for="dl_na"><i class="fa-regular fa-circle me-1"></i> Not Available</label>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="lv_national" id="lv_national" placeholder=" "><label for="lv_national">Light Vehicle - National</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="lv_international" id="lv_international" placeholder=" "><label for="lv_international">Light Vehicle - International</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="hv_national" id="hv_national" placeholder=" "><label for="hv_national">Heavy Vehicle - National</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="hv_international" id="hv_international" placeholder=" "><label for="hv_international">Heavy Vehicle - International</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="mc_national" id="mc_national" placeholder=" "><label for="mc_national">Motor Cycle - National</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="mc_international" id="mc_international" placeholder=" "><label for="mc_international">Motor Cycle - International</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="fw_national" id="fw_national" placeholder=" "><label for="fw_national">Four Wheeler - National</label></div></div>
            <div class="col-md-6"><div class="form-floating"><input class="form-control" name="fw_international" id="fw_international" placeholder=" "><label for="fw_international">Four Wheeler - International</label></div></div>
            <div class="col-12">
              <div class="form-floating">
                <textarea class="form-control" rows="2" name="other_license" id="other_license" placeholder=" " style="height: 90px"></textarea>
                <label for="other_license">Other License Info</label>
              </div>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Qualification --}}
          <div class="section-title">Qualification</div>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-floating">
                <select class="form-select" name="qualification" id="qualification" required>
                  <option value="">Select</option>
                  <option>10th</option>
                  <option>12th</option>
                  <option>Graduation</option>
                  <option>Post Graduation</option>
                </select>
                <label for="qualification">Highest Qualification *</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <textarea class="form-control" rows="1" name="grad_details" id="grad_details" placeholder=" " style="height: 90px"></textarea>
                <label for="grad_details">Graduation/Post Graduation Details</label>
              </div>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Languages --}}
          <div class="section-title">Languages Known</div>
          <div class="table-responsive">
            <table class="table align-middle mb-2">
              <thead>
                <tr>
                  <th style="width:30%">Language</th>
                  <th class="text-center">Read</th>
                  <th class="text-center">Write</th>
                  <th class="text-center">Speak</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-semibold">English</td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="english_read"></td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="english_write"></td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="english_speak"></td>
                </tr>
                <tr>
                  <td class="fw-semibold">Hindi</td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="hindi_read"></td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="hindi_write"></td>
                  <td class="text-center"><input class="form-check-input" type="checkbox" name="hindi_speak"></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="mb-3">
            <div class="form-floating">
              <textarea class="form-control" rows="2" name="other_languages" id="other_languages" placeholder=" " style="height: 90px"></textarea>
              <label for="other_languages">Other Languages & Certifications</label>
            </div>
          </div>

          <hr class="soft-hr">

          {{-- Job Role --}}
          <div class="section-title">Preferred Job Role *</div>
          <div class="form-floating mb-3">
            <select class="form-select" name="job_role" id="job_role" required>
              <option value="">Select Job Role</option>
              <option>Carpenter</option><option>Cashiers</option><option>Cleaner</option><option>Concierge</option>
              <option>Construction Worker</option><option>Crane Operator</option><option>Delivery Personnel</option>
              <option>Doctor</option><option>Drilling Supervisor</option><option>Driver (Heavy Vehicle)</option>
              <option>Driver (Light Vehicle)</option><option>Electrician</option><option>Freight and Cargo Handler</option>
              <option>Ground Staff</option><option>Hotel Manager</option><option>House Helper</option><option>Mason</option>
              <option>Medical Technician</option><option>Motor Cycle rider</option><option>Nurse</option><option>Painter</option>
              <option>Pharmacist</option><option>Pipeline technician</option><option>Plumber</option><option>Rig Operator</option>
              <option>Security Guard</option><option>Site Supervisor</option><option>Tour guide</option><option>Waiter</option><option>Welder</option>
            </select>
            <label for="job_role">Preferred Job Role *</label>
          </div>

          {{-- Additional Skills --}}
          <div class="mb-3">
            <div class="form-floating">
              <textarea class="form-control" rows="2" name="skills" id="skills" placeholder=" " style="height: 100px"></textarea>
              <label for="skills">Additional Skills</label>
            </div>
          </div>

          {{-- Submit --}}
          <div class="text-center pt-2">
            <button type="submit" class="btn btn-gradient px-5 py-2 rounded-3">
              <i class="fa-solid fa-paper-plane me-1"></i> Submit Registration
            </button>
            <div class="small text-muted mt-2">By submitting, you agree to our Terms & Privacy Policy.</div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Lightweight UX helpers (preview + small input constraints) --}}
<script>
  // Avatar drag & drop + live preview
  (function() {
    const drop = document.getElementById('avatarDrop');
    const input = document.getElementById('profile_image');
    const preview = document.getElementById('avatarPreview');

    const showPreview = file => {
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        preview.src = e.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    };

    input.addEventListener('change', () => showPreview(input.files[0]));

    ['dragenter','dragover'].forEach(evt =>
      drop.addEventListener(evt, e => { e.preventDefault(); drop.classList.add('dragover'); }, false)
    );
    ['dragleave','drop'].forEach(evt =>
      drop.addEventListener(evt, e => { e.preventDefault(); drop.classList.remove('dragover'); }, false)
    );
    drop.addEventListener('drop', e => {
      const file = e.dataTransfer.files && e.dataTransfer.files[0];
      if (file) { input.files = e.dataTransfer.files; showPreview(file); }
    });
  })();

  // Small helpers for number-only fields
  const onlyDigits = sel => document.querySelectorAll(sel).forEach(el=>{
    el.addEventListener('input', () => el.value = el.value.replace(/\D/g,'').slice(0, el.maxLength || 12));
  });
  onlyDigits('#mobile,#whatsapp,#aadhaar');
</script>
@endsection
