<!doctype html>
<html>
  <body style="font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
    <h2 style="margin-bottom:6px;">Hi {{ $candidateName }},</h2>
    <p style="margin-top:0;">You’ve been invited to an interview for <strong>{{ $job->job_title }}</strong>@if($job->company_name) at <strong>{{ $job->company_name }}</strong>@endif.</p>

    <table cellpadding="6" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:10px">
      <tr>
        <td><strong>Mode</strong></td>
        <td style="text-transform:capitalize">{{ $r->mode }}</td>
      </tr>
      <tr>
        <td><strong>When</strong></td>
        <td>{{ optional($r->interview_at)->timezone($r->timezone ?? 'UTC')->format('d M Y, H:i') }} ({{ $r->timezone ?? 'UTC' }})</td>
      </tr>
      @if($r->mode === 'offline')
        <tr><td><strong>Venue</strong></td><td>{{ $r->venue }}</td></tr>
      @else
        @if($r->platform)<tr><td><strong>Platform</strong></td><td>{{ $r->platform }}</td></tr>@endif
        @if($r->meeting_link)<tr><td><strong>Meeting Link</strong></td><td><a href="{{ $r->meeting_link }}">{{ $r->meeting_link }}</a></td></tr>@endif
      @endif
      @if($r->notes)
        <tr><td><strong>Notes</strong></td><td>{{ $r->notes }}</td></tr>
      @endif
    </table>

    <p style="margin-top:12px;">Please be on time. Good luck!</p>
  </body>
</html>