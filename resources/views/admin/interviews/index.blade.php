@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 mb-0">Interview Requests (Admin)</h1>
</div>

<form method="GET" class="card mb-3 shadow-sm">
  <div class="card-body row g-3">
    <div class="col-12 col-md-5">
      <label class="form-label">Search (Agency name or ID)</label>
      <input type="text" name="q" value="{{ old('q', $q ?? '') }}" class="form-control" placeholder="e.g., Star Overseas or 42">
    </div>
    <div class="col-12 col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="">All</option>
        <option value="pending"  @selected(($status??'')==='pending')>Pending</option>
        <option value="approved" @selected(($status??'')==='approved')>Approved</option>
        <option value="rejected" @selected(($status??'')==='rejected')>Rejected</option>
      </select>
    </div>
    <div class="col-12 col-md-4 d-flex align-items-end gap-2">
      <button class="btn btn-primary">Apply</button>
      <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
  </div>
</form>

@if (session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Agency</th>
          <th>Job</th>
          <th>When</th>
          <th>Mode</th>
          <th>Where / Link</th>
          <th>Requested</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($requests as $r)
        <tr>
          <td>#{{ $r->id }}</td>
          <td>
            @php
              $agency = $r->recruiter->agency_name ?? ('Recruiter #'.$r->recruiter_id);
            @endphp
            {{ $agency }}
          </td>
          <td>
            <div class="fw-semibold">{{ optional($r->jobPost)->job_title }}</div>
            @if(optional($r->jobPost)->company_name)
              <div class="text-muted small">{{ $r->jobPost->company_name }}</div>
            @endif
          </td>
          <td>
            @if($r->interview_at)
              {{ $r->interview_at->format('d M Y, H:i') }}
            @else
              —
            @endif
          </td>
          <td class="text-capitalize">{{ $r->mode }}</td>
          <td class="small">
            @if($r->mode === 'offline')
              {{ $r->venue ?: '—' }}
            @else
              @if($r->platform) <div>{{ $r->platform }}</div> @endif
              @if($r->meeting_link) <a href="{{ $r->meeting_link }}" target="_blank">{{ $r->meeting_link }}</a> @endif
            @endif
          </td>
          <td class="text-muted small">{{ $r->created_at->diffForHumans() }}</td>
          <td class="text-end">
            @if($r->status === 'approved')
              <span class="badge text-bg-success">Approved</span>
            @elseif($r->status === 'rejected')
              <span class="badge text-bg-danger" @if($r->rejection_reason) title="{{ $r->rejection_reason }}" @endif>Rejected</span>
            @else
              <form action="{{ route('admin.interviews.approve', $r->id) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success btn-sm" onclick="return confirm('Approve this request?')">Approve</button>
              </form>

              <form action="{{ route('admin.interviews.reject', $r->id) }}" method="POST" class="d-inline ms-1">
                @csrf
                <input type="hidden" name="reason" value="">
                <button class="btn btn-outline-danger btn-sm" onclick="return confirmReject(this)">Reject</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No interview requests found.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">
    {{ $requests->links() }}
  </div>
</div>
@endsection

@section('scripts')
<script>
function confirmReject(btn){
  const reason = prompt('Optional: add a reject reason (or leave blank).');
  if (reason === null) return false;
  btn.closest('form').querySelector('input[name="reason"]').value = reason;
  return true;
}
</script>
@endsection