@extends('layouts.role')

@section('content')
@php
  $fullName = trim(($user->first_name ?? '').' '.($user->middle_name ?? '').' '.($user->last_name ?? ''));
  $address  = trim(collect([
                $user->detail_address_for_communication ?? null,
                $user->tehsil ?? null,
                $user->district ?? null,
                $user->pincode ?? null
             ])->filter()->implode(', '));
  $dob = $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '';
  $languages = $user->languages_known ?? '';
  $qual = $user->qualification ?? '';
  $grad = $user->graduation_post_graduation_details ?? '';
  $totalExp = $user->total_work_experience ?? 0;
  $natExp = $user->national_work_experience_details ?? '';
  $intlExp = $user->international_work_experience_details ?? '';
  $skills = $user->additional_skills ?? '';
  $passport = $user->passport ?? '';
@endphp

<div class="relative">
  {{-- Ambient backdrop --}}
  <div class="pointer-events-none fixed inset-0 -z-10">
    <div class="h-full w-full"
         style="background:
            radial-gradient(1000px 480px at -10% 0%, rgba(99,102,241,.08), transparent 55%),
            radial-gradient(900px 520px at 110% 10%, rgba(6,182,212,.10), transparent 58%),
            radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
            linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);"></div>
  </div>

  <div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- Job header --}}
    <section class="relative overflow-hidden rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
      <div class="absolute inset-0 pointer-events-none"
           style="background:
              radial-gradient(600px 120px at 0% -10%, rgba(99,102,241,.12), transparent 60%),
              radial-gradient(500px 120px at 100% -10%, rgba(6,182,212,.12), transparent 60%);"></div>
      <div class="relative">
        <p class="text-xs font-semibold tracking-wider text-indigo-700/80 uppercase">Applying To</p>
        <h1 class="mt-1 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900">
          {{ $job->job_title }}
        </h1>
        <p class="mt-1 text-slate-600">
          {{ $job->company_name }}
          @if($job->city) • {{ $job->city }}@endif
          @if($job->country) • {{ $job->country }}@endif
        </p>
      </div>
    </section>

    {{-- Errors --}}
    @if ($errors->any())
      <div class="rounded-xl bg-rose-50 p-4 ring-1 ring-rose-200 text-rose-800">
        <div class="font-semibold mb-1">Please fix the following:</div>
        <ul class="list-disc ms-5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form --}}
    <form id="applyForm"
          action="{{ route('jobs.apply.submit', $job->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
      @csrf

      {{-- Applicant --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-indigo-200 bg-indigo-50 text-indigo-700">
            <i class="fa fa-id-card"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Applicant</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Full Name</label>
            <input type="text" name="full_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   value="{{ old('full_name', $fullName) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Email</label>
            <input type="email" name="email" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   value="{{ old('email', $user->email ?? $user->email_id ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Mobile</label>
            <input type="text" name="mobile" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('mobile', $user->mobile_number ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">WhatsApp</label>
            <input type="text" name="whatsapp" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('whatsapp', $user->whatsapp_number ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Date of Birth</label>
            <input type="date" name="dob" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('dob', $dob) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Gender</label>
            <input type="text" name="gender" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('gender', $user->gender ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Passport (Yes/No)</label>
            <input type="text" name="passport" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('passport', $passport) }}">
          </div>
        </div>
      </section>

      {{-- Address --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-cyan-200 bg-cyan-50 text-cyan-700">
            <i class="fa fa-location-dot"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Address</h2>
        </div>
        <div class="grid grid-cols-1 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Current Address</label>
            <input type="text" name="address" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('address', $address) }}">
          </div>
        </div>
      </section>

      {{-- Education & Experience --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-amber-200 bg-amber-50 text-amber-700">
            <i class="fa fa-graduation-cap"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Education & Experience</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Highest Qualification</label>
            <input type="text" name="qualification" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('qualification', $qual) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Total Experience (months)</label>
            <input type="number" min="0" name="total_experience_months" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('total_experience_months', $totalExp) }}">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm text-slate-600">Graduation / PG Details</label>
            <input type="text" name="grad_details" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('grad_details', $grad) }}">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm text-slate-600">Experience (National)</label>
            <textarea name="exp_national" rows="3" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2">{{ old('exp_national', $natExp) }}</textarea>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm text-slate-600">Experience (International)</label>
            <textarea name="exp_international" rows="3" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2">{{ old('exp_international', $intlExp) }}</textarea>
          </div>
        </div>
      </section>

      {{-- Skills --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-emerald-200 bg-emerald-50 text-emerald-700">
            <i class="fa fa-wand-magic-sparkles"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Skills & Languages</h2>
        </div>
        <div class="grid grid-cols-1 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Languages Known</label>
            <input type="text" name="languages" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('languages', $languages) }}">
            <p class="text-xs text-slate-500 mt-1">e.g., English: Read, Write | Hindi: Speak</p>
          </div>

          {{-- Skill tags input --}}
          <div>
            <label class="block text-sm text-slate-600 mb-1">Skills</label>
            <div id="skills-container"
                 class="min-h-[46px] w-full rounded-xl border border-slate-200 px-2 py-2 flex flex-wrap gap-2 cursor-text bg-white"
                 onclick="document.getElementById('skills-input').focus()">
              {{-- tags injected here --}}
              <input type="text" id="skills-input"
                     class="flex-1 min-w-[140px] border-none outline-none focus:ring-0 px-2"
                     placeholder="Type a skill and press Enter or comma">
            </div>
            <input type="hidden" name="skills" id="skills-hidden" value="{{ old('skills', $skills) }}">
          </div>
        </div>
      </section>

      {{-- Job title --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-fuchsia-200 bg-fuchsia-50 text-fuchsia-700">
            <i class="fa fa-briefcase"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Position</h2>
        </div>
        <div>
          <label class="block text-sm text-slate-600">Job Title Applying For</label>
          <input type="text" name="job_title" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                 value="{{ old('job_title', $job->job_title) }}">
        </div>
      </section>

      {{-- Documents --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-slate-200 bg-slate-50 text-slate-700">
            <i class="fa fa-paperclip"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Documents Upload</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Resume / CV</label>
            <input type="file" name="resume" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Passport Copy</label>
            <input type="file" name="passport_copy" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Certificates (Education / Professional)</label>
            <input type="file" name="certificates[]" multiple class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Photograph</label>
            <input type="file" name="photo" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
        </div>
      </section>

      {{-- Declarations --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-emerald-200 bg-emerald-50 text-emerald-700">
            <i class="fa fa-square-check"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Declarations & Consent</h2>
        </div>
        <div class="space-y-3">
          <label class="inline-flex items-start gap-3">
            <input type="checkbox" name="declaration" class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-slate-700">I confirm that the above details are true and correct.</span>
          </label>
          <label class="inline-flex items-start gap-3">
            <input type="checkbox" name="consent" class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-slate-700">I consent to my data being shared with overseas employers for recruitment purposes.</span>
          </label>
        </div>
      </section>

      {{-- Bottom actions --}}
      <div class="flex flex-wrap items-center gap-3 justify-end">
        <a href="{{ url()->previous() }}" class="px-5 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
          Back
        </a>
        <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-6 py-2.5 font-semibold text-white
                       bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-cyan-500
                       shadow-lg hover:brightness-105">
          <i class="fa fa-paper-plane"></i>
          Submit Application
        </button>
      </div>
    </form>
  </div>

  {{-- Sticky submit (lg+) --}}
  <div class="hidden lg:block fixed bottom-4 left-0 right-0">
    <div class="mx-auto max-w-5xl px-4">
      <div class="rounded-2xl bg-white/85 backdrop-blur ring-1 ring-slate-200 shadow-lg flex items-center justify-between px-4 py-3">
        <div class="text-sm text-slate-600">Ready? Submit your application when you’re done.</div>
        <button form="applyForm" type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 font-semibold text-white
                       bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-cyan-500
                       shadow">
          <i class="fa fa-paper-plane"></i> Submit
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Skill tags script --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
  const input = document.getElementById("skills-input");
  const container = document.getElementById("skills-container");
  const hidden = document.getElementById("skills-hidden");

  // seed from hidden (comma/pipe separated)
  let skills = (hidden.value || "")
    .split(/[,|]/).map(s => s.trim()).filter(Boolean);

  function render() {
    // remove existing tags (keep input)
    [...container.querySelectorAll('[data-skill]')].forEach(n => n.remove());
    skills.forEach(skill => {
      const tag = document.createElement("span");
      tag.dataset.skill = skill;
      tag.className = "bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm flex items-center gap-2 ring-1 ring-indigo-200";
      tag.innerHTML = `<span>${skill}</span>
        <button type="button" class="ml-1 rounded-full h-5 w-5 grid place-items-center ring-1 ring-indigo-200 hover:bg-indigo-100">&times;</button>`;
      tag.querySelector("button").addEventListener("click", () => {
        skills = skills.filter(s => s !== skill);
        update();
      });
      container.insertBefore(tag, input);
    });
  }

  function update() {
    hidden.value = skills.join(",");
    render();
  }

  function addSkill(s) {
    const skill = (s || "").trim();
    if (!skill) return;
    if (!skills.includes(skill)) {
      skills.push(skill);
      update();
    }
    input.value = "";
  }

  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === ",") {
      e.preventDefault();
      addSkill(input.value);
    } else if (e.key === "Backspace" && !input.value && skills.length) {
      // quick remove last
      skills.pop(); update();
    }
  });

  // initial render if any
  update();
});
</script>
@endsection
   