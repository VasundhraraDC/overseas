@extends('layouts.role')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
  <h2 class="text-xl font-bold mb-4">Applicants — {{ $job->job_title }}</h2>
  @forelse($applications as $app)
    <div class="border rounded-lg p-4 mb-3">
      <div class="font-semibold">{{ $app->user->first_name }} {{ $app->user->last_name }}</div>
      <div class="text-sm text-gray-600">{{ $app->user->email }}</div>
    <a href="{{ route('candidates.show', $app->user_id) }}"
   class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
   View Profile
</a>
    </div>
  @empty
    <p class="text-gray-500">No applicants yet.</p>
  @endforelse
</div>
@endsection