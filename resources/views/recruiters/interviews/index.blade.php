@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 mb-0">My Interview Requests</h1>
  <a href="{{ route('recruiters.interviews.create') }}" class="btn btn-primary">New Request</a>
</div>

@if (session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Job</th>
          <th>Mode</th>
          <th>When</th>
          <th>Where / Link</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($requests as $r)
        @php
          $isApproved = !is_null($r->approved_at);
          $isRejected = !is_null($r->rejected_at);
        @endphp
        <tr>
          <td>#{{ $r->id }}</td>
          <td>
            <div class="fw-semibold">{{ $r->job->job_title ?? 'Job #'.$r->job_id }}</div>
            @if(!empty($r->job->company_name))
              <div class="text-muted small">{{ $r->job->company_name }}</div>
            @endif
          </td>
          <td class="text-capitalize">{{ $r->mode }}</td>
          <td>{{ \Carbon\Carbon::parse($r->scheduled_at)->format('d M Y, H:i') }}</td>
          <td class="small">
            @if($r->mode === 'offline')
              {{ $r->venue ?: '—' }}
            @else
              @if($r->platform) <div>{{ $r->platform }}</div> @endif
              @if($r->platform_link) <a href="{{ $r->platform_link }}" target="_blank">{{ $r->platform_link }}</a> @endif
            @endif
          </td>
          <td>
           @if($r->approved_at)
  <form action="{{ route('recruiters.interviews.send', $r->id) }}" method="POST" class="d-inline">
    @csrf
    <button class="btn btn-success btn-sm"
            onclick="return confirm('Send interview details to all shortlisted candidates?')">
      Notify All Shortlisted
    </button>
  </form>
@else
  <button class="btn btn-success btn-sm" disabled title="Waiting for admin approval">
    Notify All Shortlisted
  </button>
@endif
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-muted text-center py-4">No requests yet.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">
    {{ $requests->links() }}
  </div>
</div>
@endsection