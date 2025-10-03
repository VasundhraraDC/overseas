@extends('layouts.app') {{-- or your recruiter layout --}}

@section('content')
<div class="max-w-5xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Your Job Posts</h1>

    @if ($jobs->isEmpty())
        <div class="p-6 bg-gray-50 rounded-xl text-gray-500">
            You haven’t posted any jobs yet.
        </div>
    @else
        <div class="space-y-4">
            @foreach ($jobs as $job)
                <div class="p-4 border rounded-xl flex items-center justify-between">
                    <div>
                        <div class="font-semibold">{{ $job->job_title }}</div>
                        <div class="text-sm text-gray-500">{{ $job->company_name }}</div>
                    </div>
                    <div class="flex items-center gap-4">
                        <<span class="text-sm text-gray-600">
  {{ (int) ($job->applications_count ?? 0) }} application{{ (($job->applications_count ?? 0) == 1) ? '' : 's' }}
</span>
                        <span class="text-xs px-2 py-1 rounded-full border">
                            {{ $job->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $jobs->links() }} {{-- Laravel pagination --}}
        </div>
    @endif
</div>
@endsection