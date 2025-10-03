@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 mb-0">Hired Candidates</h1>
  <a href="{{ route('recruiters.shortlisted.index') }}" class="link-primary text-decoration-none">← Back to Shortlisted</a>
</div>

<form method="GET" class="card mb-3 shadow-sm">
  <div class="card-body row g-3">
    <div class="col-12 col-md-6">
      <label class="form-label">Job</label>
      <select name="job_id" class="form-select" onchange="this.form.submit()">
        <option value="">All jobs</option>
        @foreach($jobs as $j)
          <option value="{{ $j->id }}" @selected(($jobId ?? null) == $j->id)>{{ $j->job_title }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-12 col-md-6 d-flex align-items-end justify-content-end">
      <a href="{{ route('recruiters.hired.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
  </div>
</form>

@if($apps->isEmpty())
  <div class="alert alert-secondary">No hired candidates found for the selected filters.</div>
@else
  <div class="vstack gap-3">
    @foreach($apps as $a)
      <div class="rounded-3 border p-3">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div class="d-flex gap-3">
            @php
              $u = $a->user;
              $fullName = trim(implode(' ', array_filter([$u->first_name ?? null, $u->middle_name ?? null, $u->last_name ?? null])));
              $fullName = $fullName !== '' ? $fullName : ($u->name ?? 'Candidate');
              $avatar = $u->profile_image
                        ? (Str::startsWith($u->profile_image, ['http://','https://']) ? $u->profile_image : asset('storage/'.$u->profile_image))
                        : asset('images/avatar.png');
            @endphp
            <img src="{{ $avatar }}" class="rounded-circle" style="width:56px;height:56px;object-fit:cover">
            <div>
              <div class="fw-semibold">{{ $fullName }}</div>
              <div class="text-muted small">{{ $u->email }}</div>
              <div class="text-muted small mt-1">
                Hired for:
                <span class="fw-semibold">{{ optional($a->jobPost)->job_title }}</span>
              </div>
            </div>
          </div>
          <div class="text-end">
            <a href="{{ route('candidates.show', $u->id) }}" class="btn btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3">
    {{ $apps->links() }}
  </div>
@endif
@endsection