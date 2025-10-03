@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12 col-lg-8 mx-auto">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h1 class="h4 mb-0">Schedule Interview (Request approval)</h1>
      <a href="{{ route('recruiters.interviews.index') }}" class="link-primary text-decoration-none">My Requests</a>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        <div class="fw-semibold mb-1">There were problems with your submission:</div>
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('recruiters.interviews.store') }}" class="card shadow-sm">
      @csrf
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Job post <span class="text-danger">*</span></label>
          <select name="job_id" class="form-select" required>
            <option value="" disabled {{ old('job_id') ? '' : 'selected' }}>Choose a job…</option>
            @foreach($jobs as $j)
              <option value="{{ $j->id }}" @selected(old('job_id') == $j->id)>
                {{ $j->job_title }} @if($j->company_name) — {{ $j->company_name }} @endif
              </option>
            @endforeach
          </select>
          @error('job_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label d-block">Mode <span class="text-danger">*</span></label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="mode" id="modeOffline" value="offline" {{ old('mode','offline')==='offline'?'checked':'' }}>
            <label class="form-check-label" for="modeOffline">Offline</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="mode" id="modeOnline" value="online" {{ old('mode')==='online'?'checked':'' }}>
            <label class="form-check-label" for="modeOnline">Online</label>
          </div>
          @error('mode') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div id="rowVenue" class="mb-3">
          <label class="form-label">Venue (for offline)</label>
          <input type="text" name="venue" class="form-control" placeholder="Hotel / Office address…" value="{{ old('venue') }}">
          @error('venue') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div id="rowPlatform" class="mb-3" style="display:none;">
          <div class="row g-3">
            <div class="col-12 col-md-4">
              <label class="form-label">Platform</label>
              <input type="text" name="platform" class="form-control" placeholder="Google Meet, Zoom…" value="{{ old('platform') }}">
              @error('platform') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-8">
              <label class="form-label">Meeting link</label>
              <input type="url" name="platform_link" class="form-control" placeholder="https://meet.google.com/…" value="{{ old('platform_link') }}">
              @error('platform_link') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Requested date & time <span class="text-danger">*</span></label>
          <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}" required>
          @error('scheduled_at') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Notes (optional)</label>
          <textarea name="notes" rows="3" class="form-control" placeholder="Any extra details for the admin…">{{ old('notes') }}</textarea>
          @error('notes') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary">Send for Approval</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const rOffline = document.getElementById('modeOffline');
  const rOnline  = document.getElementById('modeOnline');
  const rowVenue = document.getElementById('rowVenue');
  const rowPlat  = document.getElementById('rowPlatform');

  const venueInput   = document.querySelector('input[name="venue"]');
  const platformInp  = document.querySelector('input[name="platform"]');
  const linkInp      = document.querySelector('input[name="platform_link"]');
  const dtInput      = document.getElementById('scheduled_at');

  // Set min datetime to "now" (browser local) to avoid past times
  try {
    const pad = n => String(n).padStart(2,'0');
    const d = new Date();
    const local = d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate())
      + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    dtInput.min = local;
  } catch(e) {}

  function toggleMode() {
    const isOnline = rOnline.checked;

    rowVenue.style.display = isOnline ? 'none' : '';
    rowPlat.style.display  = isOnline ? '' : 'none';

    // Toggle "required" depending on mode (client-side UX; server still validates)
    venueInput.required  = !isOnline;
    platformInp.required = isOnline;
    linkInp.required     = isOnline;
  }

  rOffline.addEventListener('change', toggleMode);
  rOnline.addEventListener('change', toggleMode);
  toggleMode(); // initial
});
</script>
@endsection