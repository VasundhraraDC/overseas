@extends('layouts.app')

@push('styles')
<style>
  /* ---------- Design tokens ---------- */
  :root{
    --bg: #f7f9fc;
    --card: 255,255,255;
    --ink: #0f172a;
    --muted: #64748b;
    --ring: rgba(15,23,42,.08);
    --brand1: #6366f1;
    --brand2: #22c55e;
    --brand3: #06b6d4;
    --grad: linear-gradient(100deg, #6366f1 0%, #a855f7 40%, #06b6d4 85%);
  }

  /* Ambient app background */
  .surface::before{
    content:""; position:fixed; inset:0; z-index:-1; pointer-events:none;
    background:
      radial-gradient(1100px 520px at -10% 0%, rgba(99,102,241,.08), transparent 55%),
      radial-gradient(1100px 520px at 110% 0%, rgba(34,197,94,.08), transparent 58%),
      linear-gradient(180deg, var(--bg) 0%, #fff 70%);
  }

  /* Page shell */
  .editor-shell{ display:grid; grid-template-columns: 260px 1fr; gap:24px; }
  @media (max-width: 1024px){ .editor-shell{ grid-template-columns: 1fr; } }

  /* Header (gradient) */
  .fx-hero{
    position:relative; isolation:isolate; border-radius:22px;
    background: var(--grad);
    box-shadow: 0 20px 48px rgba(2,6,23,.18);
  }
  .fx-hero::after{
    content:""; position:absolute; inset:-1px; z-index:-1; border-radius:inherit;
    background: conic-gradient(from 0deg at 50% 50%, rgba(255,255,255,.35), transparent 40%, rgba(255,255,255,.25));
    filter: blur(28px);
    opacity:.45;
  }

  /* Cards */
  .card{
    background: rgba(var(--card), .96);
    backdrop-filter: blur(12px);
    border: 1px solid var(--ring);
    border-radius: 18px;
  }

  /* Inputs */
  .label{ font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:800; }
  .input, .textarea{
    width:100%; border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px; font-size:15px; background:#fff;
  }
  .input:focus, .textarea:focus{ outline:none; border-color:#60a5fa; box-shadow:0 0 0 4px rgba(59,130,246,.15); }
  .textarea{ min-height:96px; }
  .hint{ color:var(--muted); font-size:.8rem; }
  .err{ color:#b91c1c; font-size:.82rem; margin-top:.25rem; }

  /* Side section nav */
  .side-nav{
    position: sticky; top:84px; padding:10px; border:1px solid var(--ring);
    background:rgba(255,255,255,.9); backdrop-filter: blur(10px);
    border-radius:16px;
  }
  .side-nav a{
    display:flex; align-items:center; gap:.6rem; padding:.55rem .7rem;
    border-radius:10px; color:#334155; font-weight:700; text-decoration:none; border:1px solid transparent;
  }
  .side-nav a:hover{ background:#f1f5f9; border-color:#e2e8f0; }
  .side-nav a.active{ background:#eef2ff; border-color:#c7d2fe; color:#3730a3; }

  /* Collapsibles */
  details.card summary{ list-style:none; cursor:pointer; }
  details.card summary::-webkit-details-marker{ display:none; }
  .summary-row{ display:flex; align-items:center; justify-content:space-between; gap:.75rem; }
  .chev{ transition: transform .2s ease; }
  details[open] .chev{ transform: rotate(180deg); }

  /* Upload dropzone */
  .dropzone{
    border:1px dashed #cbd5e1; border-radius:14px; background:#fff; padding:14px; cursor:pointer; transition:.15s background;
    display:flex; align-items:center; justify-content:space-between;
  }
  .dropzone:hover{ background:#f8fafc; }
  .dropzone.dragover{ background:#eef6ff; border-color:#93c5fd; }

  /* Buttons */
  .btn-primary-modern{
    display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
    border:none; border-radius:12px; font-weight:800; color:#fff; padding:10px 16px;
    background:linear-gradient(90deg, #2563eb, #0ea5e9);
    box-shadow: 0 12px 28px rgba(37,99,235,.35);
  }
  .btn-primary-modern:hover{ filter:brightness(1.05); box-shadow:0 16px 36px rgba(37,99,235,.42); }
  .btn-muted{
    display:inline-flex; align-items:center; gap:.5rem; background:#f1f5f9; color:#0f172a;
    border:1px solid #e2e8f0; border-radius:12px; padding:10px 16px; font-weight:800;
  }

  /* FAB save */
  .save-fab{ position:fixed; right:18px; bottom:18px; z-index:60; display:none; }
  .save-fab.show{ display:inline-flex; }

  /* Avatar */
  .avatar{ height:96px; width:96px; border-radius:18px; object-fit:cover; box-shadow:0 2px 10px rgba(2,6,23,.15); }
</style>
@endpush

@section('content')
@php
  /** @var \App\Models\User|\App\Models\Candidate $c */
  $c = $candidate ?? Auth::user();
  $avatar = $c && $c->profile_image ? asset('storage/'.$c->profile_image) : asset('images/avatar.png');
@endphp

<div class="surface">
  <div class="mx-auto w-full max-w-6xl px-4 md:px-6 py-6 space-y-6">

    {{-- HEADER --}}
    <section class="fx-hero p-6 md:p-8 text-white">
      <div class="flex items-center gap-5">
        <img id="avatarPreview" src="{{ $avatar }}" alt="Profile photo" class="avatar ring-2 ring-white">
        <div class="min-w-0">
          <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Edit Profile</h1>
          <p class="opacity-95">Update your details, documents, and profile photo.</p>
        </div>
        <div class="ms-auto hidden sm:block">
          <a href="{{ route('candidates.profile') }}" class="btn-muted"><i class="bi bi-arrow-left"></i> Back to Profile</a>
        </div>
      </div>
    </section>

    {{-- SHELL --}}
    <div class="editor-shell">
      {{-- SIDE NAV --}}
      <aside class="side-nav">
        <nav class="flex flex-col gap-1">
          <a href="#basic"><i class="bi bi-person-badge"></i> Basic</a>
          <a href="#contact"><i class="bi bi-envelope"></i> Contact</a>
          <a href="#address"><i class="bi bi-geo-alt"></i> Address</a>
          <a href="#id-license"><i class="bi bi-card-checklist"></i> ID & License</a>
          <a href="#education"><i class="bi bi-mortarboard"></i> Education</a>
          <a href="#skills"><i class="bi bi-stars"></i> Skills</a>
          <a href="#profile-image"><i class="bi bi-image"></i> Photo</a>
          <a href="#documents"><i class="bi bi-files"></i> Documents</a>
        </nav>
      </aside>

      {{-- MAIN --}}
      <main class="space-y-6">

        {{-- Validation summary --}}
        @if ($errors->any())
          <div class="card p-4 ring-1 ring-slate-200">
            <div class="text-rose-700 fw-bold mb-1"><i class="bi bi-exclamation-triangle"></i> Please fix the following:</div>
            <ul class="mb-0 ms-3 text-rose-700">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="editForm" action="{{ route('candidates.profile.update') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- BASIC --}}
          <details id="basic" class="card p-6 md:p-8 ring-1 ring-slate-200" open>
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-person-badge"></i> Basic Details
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-4">
                <label class="label mb-1">First Name</label>
                <input type="text" name="first_name" class="input" value="{{ old('first_name', $c->first_name) }}">
                @error('first_name') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Middle Name</label>
                <input type="text" name="middle_name" class="input" value="{{ old('middle_name', $c->middle_name) }}">
                @error('middle_name') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Last Name</label>
                <input type="text" name="last_name" class="input" value="{{ old('last_name', $c->last_name) }}">
                @error('last_name') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-3">
                <label class="label mb-1">Gender</label>
                <input type="text" name="gender" class="input" value="{{ old('gender', $c->gender) }}">
                @error('gender') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-3">
                <label class="label mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" class="input"
                       value="{{ old('date_of_birth', $c->date_of_birth ? \Illuminate\Support\Carbon::parse($c->date_of_birth)->format('Y-m-d') : '') }}">
                @error('date_of_birth') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-3">
                <label class="label mb-1">Height (cm)</label>
                <input type="number" name="height_in_cms" class="input" value="{{ old('height_in_cms', $c->height_in_cms) }}">
                @error('height_in_cms') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- CONTACT --}}
          <details id="contact" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-envelope"></i> Contact
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-4">
                <label class="label mb-1">Email</label>
                <input type="email" name="email" class="input" value="{{ old('email', $c->email) }}">
                @error('email') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Mobile Number</label>
                <input type="text" name="mobile_number" class="input" pattern="^[0-9]{10}$" inputmode="numeric"
                       value="{{ old('mobile_number', $c->mobile_number) }}">
                <div class="hint mt-1">Use 10 digits (e.g., 9876543210)</div>
                @error('mobile_number') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Whatsapp Number</label>
                <input type="text" name="whatsapp_number" class="input" value="{{ old('whatsapp_number', $c->whatsapp_number) }}">
                @error('whatsapp_number') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- ADDRESS --}}
          <details id="address" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-geo-alt"></i> Address
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-4">
                <label class="label mb-1">District</label>
                <input type="text" name="district" class="input" value="{{ old('district', $c->district) }}">
                @error('district') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Tehsil</label>
                <input type="text" name="tehsil" class="input" value="{{ old('tehsil', $c->tehsil) }}">
                @error('tehsil') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Pincode</label>
                <input type="text" name="pincode" class="input" value="{{ old('pincode', $c->pincode) }}">
                @error('pincode') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-12">
                <label class="label mb-1 d-block">Detail Address for Communication</label>
                <textarea name="detail_address_for_communication" class="textarea">{{ old('detail_address_for_communication', $c->detail_address_for_communication) }}</textarea>
                @error('detail_address_for_communication') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-12">
                <label class="label mb-1 d-block">Address of Candidate (optional)</label>
                <textarea name="address_of_candidate" class="textarea">{{ old('address_of_candidate', $c->address_of_candidate) }}</textarea>
                @error('address_of_candidate') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- ID & LICENSE --}}
          <details id="id-license" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-card-checklist"></i> ID & License
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-4">
                <label class="label mb-1">Passport (Yes/No)</label>
                <input type="text" name="passport" class="input" value="{{ old('passport', $c->passport) }}">
                @error('passport') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Aadhaar Details</label>
                <input type="text" name="aadhaar_details" class="input" value="{{ old('aadhaar_details', $c->aadhaar_details) }}">
                @error('aadhaar_details') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Driving License</label>
                <input type="text" name="driving_license" class="input" value="{{ old('driving_license', $c->driving_license) }}">
                @error('driving_license') <div class="err">{{ $message }}</div> @enderror
              </div>

              {{-- Switch groups --}}
              <div class="col-md-3">
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="tvl_lv_national" id="tvl_lv_national" value="1" {{ old('tvl_lv_national', $c->tvl_lv_national) ? 'checked' : '' }}>
                  <label class="form-check-label" for="tvl_lv_national">TVL Light Vehicle — National</label>
                </div>
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="tvl_lv_international" id="tvl_lv_international" value="1" {{ old('tvl_lv_international', $c->tvl_lv_international) ? 'checked' : '' }}>
                  <label class="form-check-label" for="tvl_lv_international">TVL Light Vehicle — International</label>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="tvl_hv_national" id="tvl_hv_national" value="1" {{ old('tvl_hv_national', $c->tvl_hv_national) ? 'checked' : '' }}>
                  <label class="form-check-label" for="tvl_hv_national">TVL Heavy Vehicle — National</label>
                </div>
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="tvl_hv_international" id="tvl_hv_international" value="1" {{ old('tvl_hv_international', $c->tvl_hv_international) ? 'checked' : '' }}>
                  <label class="form-check-label" for="tvl_hv_international">TVL Heavy Vehicle — International</label>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="ntvl_mc_national" id="ntvl_mc_national" value="1" {{ old('ntvl_mc_national', $c->ntvl_mc_national) ? 'checked' : '' }}>
                  <label class="form-check-label" for="ntvl_mc_national">NTVL Motorcycle — National</label>
                </div>
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="ntvl_mc_international" id="ntvl_mc_international" value="1" {{ old('ntvl_mc_international', $c->ntvl_mc_international) ? 'checked' : '' }}>
                  <label class="form-check-label" for="ntvl_mc_international">NTVL Motorcycle — International</label>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="ntvl_fw_national" id="ntvl_fw_national" value="1" {{ old('ntvl_fw_national', $c->ntvl_fw_national) ? 'checked' : '' }}>
                  <label class="form-check-label" for="ntvl_fw_national">NTVL Four-wheeler — National</label>
                </div>
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="ntvl_fw_international" id="ntvl_fw_international" value="1" {{ old('ntvl_fw_international', $c->ntvl_fw_international) ? 'checked' : '' }}>
                  <label class="form-check-label" for="ntvl_fw_international">NTVL Four-wheeler — International</label>
                </div>
              </div>

              <div class="col-12">
                <label class="label mb-1 d-block">Other information regarding License</label>
                <textarea name="license_details" class="textarea">{{ old('license_details', $c->license_details) }}</textarea>
                @error('license_details') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- EDUCATION & EXPERIENCE --}}
          <details id="education" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-mortarboard"></i> Education & Experience
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-4">
                <label class="label mb-1">Qualification</label>
                <input type="text" name="qualification" class="input" value="{{ old('qualification', $c->qualification) }}">
                @error('qualification') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-8">
                <label class="label mb-1">Graduation/Post Graduation Details</label>
                <input type="text" name="graduation_post_graduation_details" class="input"
                       value="{{ old('graduation_post_graduation_details', $c->graduation_post_graduation_details) }}">
                @error('graduation_post_graduation_details') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-4">
                <label class="label mb-1">Previous Work Experience (Yes/No)</label>
                <input type="text" name="previous_work_experience" class="input"
                       value="{{ old('previous_work_experience', $c->previous_work_experience) }}">
                @error('previous_work_experience') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4">
                <label class="label mb-1">Total Work Experience (months)</label>
                <input type="number" name="total_work_experience" class="input"
                       value="{{ old('total_work_experience', $c->total_work_experience) }}">
                @error('total_work_experience') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-12">
                <label class="label mb-1 d-block">National Work Experience Details</label>
                <textarea name="national_work_experience_details" class="textarea">{{ old('national_work_experience_details', $c->national_work_experience_details) }}</textarea>
                @error('national_work_experience_details') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-12">
                <label class="label mb-1 d-block">International Work Experience Details</label>
                <textarea name="international_work_experience_details" class="textarea">{{ old('international_work_experience_details', $c->international_work_experience_details) }}</textarea>
                @error('international_work_experience_details') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- SKILLS & PREFERENCES --}}
          <details id="skills" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-stars"></i> Skills & Preferences
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-6">
                <label class="label mb-1">Languages Known</label>
                <input type="text" name="languages_known" class="input" value="{{ old('languages_known', $c->languages_known) }}">
                @error('languages_known') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label class="label mb-1">Other Languages and Certifications</label>
                <input type="text" name="other_languages_and_certifications" class="input"
                       value="{{ old('other_languages_and_certifications', $c->other_languages_and_certifications) }}">
                @error('other_languages_and_certifications') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="label mb-1">Preferred Job Role</label>
                <input type="text" name="preferred_job_role" class="input" value="{{ old('preferred_job_role', $c->preferred_job_role) }}">
                @error('preferred_job_role') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label class="label mb-1 d-block">Additional Skills</label>
                <textarea name="additional_skills" class="textarea">{{ old('additional_skills', $c->additional_skills) }}</textarea>
                @error('additional_skills') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- PROFILE IMAGE --}}
          <details id="profile-image" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-image"></i> Profile Image
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-6">
                <label class="dropzone" for="profile_image" data-dropzone="profile_image">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2xl overflow-hidden" style="height:64px;width:64px;">
                      <img id="thumb" src="{{ $avatar }}" alt="Preview" style="height:64px;width:64px;object-fit:cover;">
                    </div>
                    <div>
                      <div class="fw-semibold">Click or drop to choose a new photo</div>
                      <div class="hint">JPG/PNG up to ~2MB works best</div>
                    </div>
                  </div>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input id="profile_image" type="file" name="profile_image" class="d-none" accept="image/*">
                @if($c->profile_image)
                  <div class="hint mt-1">Current: <code>{{ basename($c->profile_image) }}</code> — <a href="{{ asset('storage/'.$c->profile_image) }}" target="_blank">View</a></div>
                @endif
                @error('profile_image') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- DOCUMENTS --}}
          <details id="documents" class="card p-6 md:p-8 ring-1 ring-slate-200">
            <summary class="summary-row">
              <h5 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-files"></i> Documents
              </h5>
              <i class="bi bi-chevron-down chev"></i>
            </summary>

            <div class="row g-4 mt-2">
              <div class="col-md-6">
                <label class="label mb-1">Resume / CV</label>
                <label class="dropzone" data-dropzone="resume_file">
                  <span class="fw-semibold">Click or drop to upload</span>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input type="file" name="resume_file" id="resume_file" class="d-none" accept=".pdf,.doc,.docx">
                @if(!empty($c->resume_file))
                  <div class="hint mt-1"><a href="{{ asset('storage/'.$c->resume_file) }}" target="_blank">View current resume</a></div>
                @endif
                @error('resume_file') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="label mb-1">Passport Copy</label>
                <label class="dropzone" data-dropzone="passport_copy">
                  <span class="fw-semibold">Click or drop to upload</span>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input type="file" name="passport_copy" id="passport_copy" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
                @if(!empty($c->passport_copy))
                  <div class="hint mt-1"><a href="{{ asset('storage/'.$c->passport_copy) }}" target="_blank">View current passport copy</a></div>
                @endif
                @error('passport_copy') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="label mb-1">Visa / Work Permit</label>
                <label class="dropzone" data-dropzone="visa_or_work_permit">
                  <span class="fw-semibold">Click or drop to upload</span>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input type="file" name="visa_or_work_permit" id="visa_or_work_permit" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
                @if(!empty($c->visa_or_work_permit))
                  <div class="hint mt-1"><a href="{{ asset('storage/'.$c->visa_or_work_permit) }}" target="_blank">View current visa/work permit</a></div>
                @endif
                @error('visa_or_work_permit') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="label mb-1">Education Certificates</label>
                <label class="dropzone" data-dropzone="education_certificates">
                  <span class="fw-semibold">Click or drop to upload</span>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input type="file" name="education_certificates" id="education_certificates" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
                @if(!empty($c->education_certificates))
                  <div class="hint mt-1"><a href="{{ asset('storage/'.$c->education_certificates) }}" target="_blank">View current certificate(s)</a></div>
                @endif
                @error('education_certificates') <div class="err">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="label mb-1">Photograph</label>
                <label class="dropzone" data-dropzone="photograph">
                  <span class="fw-semibold">Click or drop to upload</span>
                  <i class="bi bi-upload fs-5 text-slate-500"></i>
                </label>
                <input type="file" name="photograph" id="photograph" class="d-none" accept=".jpg,.jpeg,.png">
                @if(!empty($c->photograph))
                  <div class="hint mt-1"><a href="{{ asset('storage/'.$c->photograph) }}" target="_blank">View current photo</a></div>
                @endif
                @error('photograph') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </details>

          {{-- Actions --}}
          <div class="card p-4 d-flex flex-wrap gap-2 ring-1 ring-slate-200">
            <a href="{{ route('candidates.profile') }}" class="btn-muted"><i class="bi bi-x-circle"></i> Cancel</a>
            <button type="submit" class="btn-primary-modern"><i class="bi bi-check2-circle"></i> Save Changes</button>
          </div>

          {{-- Floating Save --}}
          <button type="submit" class="btn-primary-modern save-fab" id="saveFab">
            <i class="bi bi-save2"></i> Save
          </button>
        </form>

        <div class="sm:hidden">
          <a href="{{ route('candidates.profile') }}" class="btn-muted w-100 mt-2"><i class="bi bi-arrow-left"></i> Back to Profile</a>
        </div>
      </main>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const form = document.getElementById('editForm');
  const saveFab = document.getElementById('saveFab');

  // ----- Scroll spy for side nav
  const links = Array.from(document.querySelectorAll('.side-nav a'));
  const ids = links.map(a => a.getAttribute('href')).filter(Boolean).map(h => h.replace('#',''));
  const sections = ids.map(id => document.getElementById(id));

  function onScrollSpy(){
    let activeIndex = 0, fromTop = window.scrollY + 120;
    sections.forEach((sec, i) => { if (sec && sec.offsetTop <= fromTop) activeIndex = i; });
    links.forEach((a,i)=>a.classList.toggle('active', i===activeIndex));
  }
  document.addEventListener('scroll', onScrollSpy, { passive:true });
  onScrollSpy();

  // Smooth jump
  links.forEach(a=>{
    a.addEventListener('click', (e)=>{
      const id = a.getAttribute('href');
      if(!id || id.charAt(0) !== '#') return;
      e.preventDefault();
      const el = document.querySelector(id);
      if (el) window.scrollTo({ top: el.offsetTop - 70, behavior:'smooth' });
    });
  });

  // ----- Image preview
  const imgInput = document.getElementById('profile_image');
  const thumb = document.getElementById('thumb');
  const avatarPreview = document.getElementById('avatarPreview');
  if(imgInput){
    imgInput.addEventListener('change', () => {
      const file = imgInput.files && imgInput.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (e) => { if (thumb) thumb.src = e.target.result; if (avatarPreview) avatarPreview.src = e.target.result; };
      reader.readAsDataURL(file);
    });
  }

  // ----- Drag & drop across dropzones
  document.querySelectorAll('[data-dropzone]').forEach(zone=>{
    const inputId = zone.getAttribute('data-dropzone');
    const input = document.getElementById(inputId);
    if (!input) return;
    zone.addEventListener('click', ()=> input.click());
    ['dragenter','dragover'].forEach(ev=> zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.add('dragover'); }));
    ['dragleave','drop'].forEach(ev=> zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.remove('dragover'); }));
    zone.addEventListener('drop', e=>{ if (e.dataTransfer.files?.length){ input.files = e.dataTransfer.files; input.dispatchEvent(new Event('change', { bubbles:true })); } });
  });

  // ----- Unsaved changes (dirty) + floating save
  let initial = new FormData(form);
  function isDirty(){
    const now = new FormData(form);
    for (const [k,v] of now.entries()){
      const a = v instanceof File ? (v.name || '') : v;
      const bRaw = initial.get(k);
      const b = bRaw instanceof File ? (bRaw.name || '') : bRaw;
      if ((a || '') !== (b || '')) return true;
    }
    return false;
  }
  function updateDirtyUI(){
    if (isDirty()) saveFab.classList.add('show'); else saveFab.classList.remove('show');
  }
  form.addEventListener('input', updateDirtyUI, true);
  form.addEventListener('change', updateDirtyUI, true);

  window.addEventListener('beforeunload', function (e) {
    if (!isDirty()) return;
    e.preventDefault(); e.returnValue = '';
  });

  form.addEventListener('submit', ()=> {
    window.removeEventListener('beforeunload', ()=>{});
    saveFab.classList.remove('show');
  });
})();
</script>
@endpush
   