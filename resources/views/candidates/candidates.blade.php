@extends('layouts.role')

@push('styles')
<style>
  /* Soft ambient background */
  .dash-surface::before{
    content:""; position:fixed; inset:0; z-index:-1; pointer-events:none;
    background:
      radial-gradient(900px 480px at -10% 0%, rgba(29,78,216,.08), transparent 55%),
      radial-gradient(800px 520px at 110% 10%, rgba(14,165,233,.10), transparent 58%),
      radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
      linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);
  }

  /* Force the CTA to the top-right, override any conflicting left/right rules */
  .header-card { position: relative; }
  .header-card .apply-now{
    position: absolute !important;
    top: 1rem !important;
    right: 1rem !important;
    left: auto !important;
    z-index: 30;
  }

  /* Skeleton shimmer */
  .skeleton{ position:relative; overflow:hidden; background:#e5e7eb; border-radius:.5rem; }
  .skeleton::after{ content:""; position:absolute; inset:0; transform:translateX(-100%);
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.5), transparent);
    animation: shimmer 1.5s infinite; }
  @keyframes shimmer{ 100%{ transform:translateX(100%);} }

  .btn-resume { display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
    padding:.65rem 1rem; border-radius:14px; font-weight:700; line-height:1; white-space:nowrap; transition:all .18s ease; }
  .btn-resume-ghost{ background:#fff; color:#111827; box-shadow:0 1px 0 rgba(2,6,23,.04), 0 1px 2px rgba(2,6,23,.08); border:1px solid #e5e7eb; }
  .btn-resume-ghost:hover{ background:#f8fafc; }
  .btn-resume-primary{ background:#111827; color:#fff; box-shadow:0 6px 14px rgba(2,6,23,.15); }
  .btn-resume-primary:hover{ background:#0f172a; }

  .pc-card { padding:1.25rem; }
  .pc-card h2{ margin-bottom:.75rem; }
  .pc-card .pc-list{ margin-top:.5rem; }
  .pc-card .pc-actions{ margin-top:1rem; }
  .pc-bar{ height:.4rem; border-radius:9999px; }
  .pc-grid{ gap:.75rem; }

  .equal-rows{ grid-auto-rows:1fr; }
  .h-card{ height:100%; }
</style>
@endpush

@section('content')
@php
  $candidate = $user ?? Auth::user();
  $pc = isset($profileCompletion) ? max(0, min(100, (int)$profileCompletion)) : 0;
  $ss = $sectionStatus ?? ['basic'=>false,'work'=>false,'skills'=>false,'docs'=>false];
@endphp

<div class="dash-surface">
  <div class="mx-auto w-full max-w-7xl px-4 py-6 space-y-6">

    {{-- Header card --}}
    <section class="header-card relative isolate overflow-hidden rounded-2xl bg-white/90 p-6 shadow-sm ring-1 ring-slate-200 backdrop-blur">
      <a href="{{ route('jobs.browse') }}"
         class="apply-now inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-white font-semibold shadow-lg
                hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-300 transition"
         style="position:absolute;top:1rem;right:1rem;left:auto;z-index:30">
        Apply Now
      </a>

      <div class="grid gap-6 md:grid-cols-2 md:items-center">
        {{-- LEFT: identity --}}
        <div class="flex items-center gap-4">
          @if($candidate && $candidate->profile_image)
            <img src="{{ asset('storage/' . $candidate->profile_image) }}" alt="Profile photo"
                 class="h-20 w-20 rounded-2xl object-cover ring-2 ring-white shadow" />
          @else
            <img src="{{ asset('images/avatar.png') }}" alt="Profile photo"
                 class="h-20 w-20 rounded-2xl object-cover ring-2 ring-white shadow" />
          @endif

          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-xl font-extrabold tracking-tight text-slate-900">
                {{ $candidate?->first_name ?? 'Candidate' }} {{ $candidate?->last_name ?? '' }}
              </h1>
              {{-- tiny Edit / View icons --}}
              <a href="{{ route('candidates.profile.edit') }}"
                 class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500 ring-1 ring-slate-200 hover:bg-slate-100 hover:text-indigo-600"
                 title="Edit Profile" aria-label="Edit Profile">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16.862 3.487l3.651 3.651m-9.193 9.193l-4.32.669.669-4.32 8.845-8.845a1.875 1.875 0 112.651 2.651L10.66 16.33z"/>
                </svg>
              </a>
              <a href="{{ route('candidates.profile') }}"
                 class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500 ring-1 ring-slate-200 hover:bg-slate-100 hover:text-slate-800"
                 title="View Profile" aria-label="View Profile">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                  <circle cx="12" cy="12" r="3" stroke-width="2"/>
                </svg>
              </a>
            </div>

            <p class="text-sm text-slate-600">{{ $candidate?->email ?? $candidate?->email_id ?? '—' }}</p>
            <div class="mt-1 flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/15">
                ✓ Profile Complete
              </span>
              <span class="text-xs text-slate-400">
                Last updated: {{ $candidate?->updated_at ? $candidate->updated_at->diffForHumans() : 'N/A' }}
              </span>
            </div>
          </div>
        </div>

        {{-- RIGHT: (room for future toolbar) --}}
      </div>
    </section>

    {{-- KPI strip --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200 hover:shadow">
        <p class="text-3xl font-extrabold leading-none text-slate-900">{{ $activeApplicationsCount }}</p>
        <p class="mt-1 text-sm text-slate-600">Active Applications</p>
      </div>
      <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200 hover:shadow">
        <p class="text-3xl font-extrabold leading-none text-slate-900">{{ $profileViews }}</p>
        <p class="mt-1 text-sm text-slate-600">Profile Views</p>
      </div>
      <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200 hover:shadow">
        <p class="text-3xl font-extrabold leading-none text-orange-500">95%</p>
        <p class="mt-1 text-sm text-slate-600">Match Score</p>
      </div>
      <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200 hover:shadow">
        <p class="text-3xl font-extrabold leading-none text-slate-900">3</p>
        <p class="mt-1 text-sm text-slate-600">Interviews Scheduled</p>
      </div>
    </section>

    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      {{-- LEFT rail --}}
      <div class="space-y-6 lg:col-span-2">
        {{-- AI Recommendations --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
          <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">AI Job Recommendations</h2>
            <a href="{{ route('jobs.browse') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Browse All</a>
          </div>
          <div id="jobRecs" class="grid gap-4 sm:grid-cols-2">
            {{-- skeleton loaders --}}
            @for($i=0;$i<4;$i++)
              <div class="rounded-xl border border-slate-200 p-5">
                <div class="h-5 w-2/3 skeleton mb-2"></div>
                <div class="h-4 w-1/2 skeleton mb-4"></div>
                <div class="flex gap-2">
                  <div class="h-6 w-16 skeleton rounded"></div>
                  <div class="h-6 w-14 skeleton rounded"></div>
                  <div class="h-6 w-20 skeleton rounded"></div>
                </div>
              </div>
            @endfor
          </div>
        </div>

        {{-- Application Status --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
          <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Recent Applications</h2>
            <a href="{{ route('jobs.browse') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Find More Jobs</a>
          </div>
          @forelse($recentApplications as $app)
            @php
              $jobTitle = $app->jobPost?->job_title ?? 'Job';
              $company  = $app->jobPost?->company_name ?? '';
              $status   = strtolower($app->status ?? 'submitted');
              $badge = match($status){
                'submitted' => 'bg-indigo-100 text-indigo-700 ring-indigo-600/15',
                'review'    => 'bg-amber-100  text-amber-700  ring-amber-600/15',
                'interview' => 'bg-emerald-100 text-emerald-700 ring-emerald-600/15',
                'rejected'  => 'bg-rose-100 text-rose-700 ring-rose-600/15',
                'hired'     => 'bg-teal-100 text-teal-700 ring-teal-600/15',
                default     => 'bg-slate-100 text-slate-700 ring-slate-600/15',
              };
            @endphp
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between border rounded-xl p-4 mb-3">
              <div>
                <div class="font-semibold text-slate-900">{{ $jobTitle }}</div>
                <div class="text-sm text-slate-500">{{ $company }}</div>
              </div>
              <span class="self-start rounded-md px-3 py-1 text-sm font-semibold ring-1 {{ $badge }}">
                {{ ucfirst($status) }}
              </span>
            </div>
          @empty
            <p class="text-slate-500">You haven’t applied to any jobs yet.</p>
          @endforelse
        </div>
      </div>

      {{-- RIGHT rail (stacked cards) --}}
      <div class="space-y-6">
        {{-- Profile Completion --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
          <h2 class="mb-4 font-bold text-slate-900">Profile Completion</h2>

          <div class="mb-2 h-2 w-full rounded-full bg-slate-200">
            <div class="h-2 rounded-full bg-indigo-600" style="width: {{ $pc }}%"></div>
          </div>
          <p class="text-sm text-slate-600">Progress: <b>{{ $pc }}%</b></p>

          <ul class="mt-3 space-y-1 text-sm text-slate-700">
            <li>{!! $ss['basic']  ? '✅' : '⚠️' !!} Basic Info</li>
            <li>{!! $ss['work']   ? '✅' : '⚠️' !!} Work Experience</li>
            <li>{!! $ss['skills'] ? '✅' : '⚠️' !!} Skills Assessment</li>
            <li>{!! $ss['docs']   ? '✅' : '⚠️' !!} Documents</li>
          </ul>

          <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a
              href="{{ route('candidates.resume.preview') }}"
              class="rounded-lg bg-white px-4 py-2.5 text-center font-semibold text-slate-800 ring-1 ring-slate-200 shadow-sm hover:bg-slate-50">
              Preview Resume
            </a>

            <button
              id="downloadResumeBtnSide"
              type="button"
              class="rounded-lg bg-slate-900 px-4 py-2.5 text-center font-semibold text-white hover:bg-slate-800"
              data-url="{{ route('candidates.downloadResume', $candidate?->id ?? auth()->id()) }}">
              📄 Download Resume
            </button>
          </div>
        </div>

        {{-- Recent Messages --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
          <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Recent Messages</h2>
            @if(!empty($unreadCount) && $unreadCount > 0)
              <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                {{ $unreadCount }} unread
              </span>
            @endif
          </div>

          <ul class="space-y-3">
            @forelse($recentMessages as $m)
              <li class="p-3 border rounded-lg">
                <b>
                  @if($m->type === 'job_match')
                    New Opportunity
                    @if($m->jobPost)
                      – {{ $m->jobPost->job_title }}
                    @endif
                  @else
                    {{ optional($m->sender)->first_name }} {{ optional($m->sender)->last_name }}
                  @endif
                </b>
                @if($m->subject)
                  – {{ $m->subject }}
                @endif
                <span class="text-gray-400 text-xs">{{ $m->created_at->diffForHumans() }}</span>
              </li>
            @empty
              <li class="p-3 border rounded-lg text-gray-500">
                No messages yet.
              </li>
            @endforelse
          </ul>

          <a href="{{ route('messages.inbox') ?? '#' }}" class="text-indigo-600 text-sm mt-3 block">
            View All Messages
          </a>
        </div>

        {{-- QUICK ACTIONS (added) --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
          <h2 class="font-bold text-slate-900 mb-4">Quick Actions</h2>
          <div class="flex flex-col gap-3">
            <a href="{{ route('jobs.browse') }}"
               class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
              <span class="flex items-center gap-2">🔎 <span>Browse All Jobs</span></span>
              <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
            </a>

            <a href="{{ route('candidates.resume.preview') }}"
               class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
              <span class="flex items-center gap-2">📄 <span>Resume Builder</span></span>
              <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
            </a>

            <a href="#" class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
              <span class="flex items-center gap-2">🎤 <span>Interview Prep</span></span>
              <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
            </a>

            <a href="#" class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
              <span class="flex items-center gap-2">📊 <span>View Analytics</span></span>
              <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
            </a>
          </div>
        </div>
      </div>
    </section>

    @include('layouts.footer')
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  // ---- Resume download (AJAX -> force download) ----
  function wire(btnId) {
    var btn = document.getElementById(btnId);
    if (!btn) return;

    btn.addEventListener('click', async function (e) {
      e.preventDefault();
      e.stopPropagation();

      const url = btn.dataset.url;
      if (!url) return;

      const original = btn.innerText;
      btn.disabled = true;
      btn.innerText = 'Generating…';

      try {
        const resp = await fetch(url, {
          method: 'GET',
          credentials: 'include',
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        if (!resp.ok) {
          alert('Could not generate resume. Please complete your profile and try again.');
          return;
        }

        const ct = resp.headers.get('content-type') || '';
        if (!ct.includes('application/pdf')) {
          alert('Server returned an unexpected response. Please try again.');
          return;
        }

        const blob = await resp.blob();
        const urlObj = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = urlObj;
        a.download = 'resume.pdf';
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(urlObj);
      } catch (err) {
        console.error(err);
        alert('Network error while generating resume.');
      } finally {
        btn.disabled = false;
        btn.innerText = original;
      }
    });
  }

  // existing download button on sidebar
  wire('downloadResumeBtnSide');

  // ---- Helpers (robust normalization from old file) ----
  function escapeHtml(s) {
    return (s == null ? '' : String(s))
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }
  function normScore(raw){
    if (typeof raw !== 'number') return null;
    const n = raw <= 1 ? Math.round(raw * 100) : Math.round(raw);
    return Math.max(0, Math.min(100, n));
  }
  function pick(obj, keys, fallback=null){
    for (const k of keys) if (obj && obj[k] != null) return obj[k];
    return fallback;
  }
  function parseSkills(row){
    const raw = pick(row, ['skills','job_skills','skills_required','requirements'], []);
    if (Array.isArray(raw)) return raw.map(String).map(s=>s.trim()).filter(Boolean);
    return (raw==null?'':String(raw)).split(/[,\n]/).map(s=>s.trim()).filter(Boolean);
  }
  function joinLoc(row){
    return row.location || [row.city, row.state, row.country].filter(Boolean).join(', ');
  }

  // ---- AI Job Recommendations (live UI + old logic) ----
  async function loadRecs() {
    const box = document.getElementById('jobRecs');
    if (!box) return;

    try {
      const url = "{{ route('api.recommendations') }}";
      const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
      if (!res.ok) throw new Error('Bad response: ' + res.status);

      const data  = await res.json();
      let items   = Array.isArray(data) ? data
                   : Array.isArray(data.results) ? data.results
                   : Array.isArray(data.data) ? data.data
                   : [];

      items = items.map(r => {
        const s = (typeof r.match_percent === 'number')
          ? r.match_percent
          : (typeof r.score === 'number' ? (r.score <= 1 ? r.score*100 : r.score) : null);
        return { ...r, _score: normScore(s) };
      })
      .filter(r => r._score == null || r._score >= 10)
      .sort((a,b) => (b._score ?? -1) - (a._score ?? -1))
      .slice(0, 6);

      if (!items.length) {
        box.innerHTML = '<p class="text-slate-500 text-sm">No recommendations available right now.</p>';
        return;
      }

      box.innerHTML = items.map(row => {
        const jobId   = pick(row, ['job_id','id'], '');
        const title   = pick(row, ['title','job_title'], 'Job Title');
        const company = pick(row, ['company','company_name'], '');
        const loc     = joinLoc(row);
        const skills  = parseSkills(row).slice(0, 4);
        const score   = (typeof row._score === 'number') ? row._score + '%' : '';
        const link    = jobId
          ? "{{ route('jobs.view', ':id') }}".replace(':id', encodeURIComponent(jobId))
          : '#';

        return `
          <article class="rounded-xl border border-slate-200 p-5 hover:border-slate-300">
            <h3 class="font-semibold text-slate-900">${escapeHtml(title)}</h3>
            <p class="text-sm text-slate-500">${escapeHtml(company)}${loc ? ' · ' + escapeHtml(loc) : ''}</p>

            ${skills.length ? `
              <div class="mt-3 flex flex-wrap gap-2">
                ${skills.map(s => `<span class="inline-block text-xs bg-slate-900 text-white px-2.5 py-1 rounded-full">${escapeHtml(s)}</span>`).join('')}
              </div>` : ''}

            <div class="mt-3 flex items-center justify-between">
              ${score ? `<span class="text-xs text-emerald-700 font-bold">Match ${escapeHtml(score)}</span>` : '<span></span>'}
              <a href="${link}" class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800">View</a>
            </div>
          </article>`;
      }).join('');
    } catch (e) {
      console.error(e);
      if (box) box.innerHTML = '<p class="text-rose-600 text-sm">Failed to load recommendations.</p>';
    }
  }

  document.addEventListener('DOMContentLoaded', loadRecs);
})();
</script>
@endpush
  