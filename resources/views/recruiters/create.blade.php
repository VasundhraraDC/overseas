@extends('layouts.recruiter')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white rounded-2xl shadow p-6">
    <div class="flex items-start justify-between mb-4">
      <div>
        <h2 class="text-xl font-semibold">Contact Candidate</h2>
        <p class="text-sm text-gray-500">
          You are messaging:
          <span class="font-medium text-gray-800">
            {{ trim(($candidate->first_name ?? '').' '.($candidate->last_name ?? '')) ?: ('Candidate #'.$candidate->id) }}
          </span>
        </p>
      </div>
      <a href="{{ url()->previous() }}" class="text-sm text-blue-600 hover:underline">← Back</a>
    </div>

    {{-- Flash / validation --}}
    @if ($errors->any())
      <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
        <b>Fix the following:</b>
        <ul class="list-disc ml-5 mt-1">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if (session('success'))
      <div class="mb-4 rounded-md border border-green-200 bg-green-50 p-3 text-sm text-green-800">
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('recruiters.messages.store') }}" class="space-y-4">
      @csrf

      {{-- Hidden candidate --}}
      <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">

      {{-- Optional: pick a job (preselected if came from a job card) --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Related Job (optional)</label>
        <select name="job_id" class="w-full rounded-lg border-gray-300">
          <option value="">— None —</option>
          @foreach($jobs as $j)
            <option value="{{ $j->id }}"
              @if(optional($prefillJob)->id === $j->id) selected @endif>
              {{ $j->job_title }} @if($j->status) — {{ ucfirst($j->status) }} @endif
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
        <input type="text" name="subject" class="w-full rounded-lg border-gray-300"
               placeholder="Interview invite / Opportunity for {{ $candidate->preferred_job_role ?? 'your profile' }}"
               value="{{ old('subject') }}">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
        <textarea name="message" rows="6" class="w-full rounded-lg border-gray-300"
                  placeholder="Write your message to the candidate...">{{ old('message') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">This will appear in the candidate’s dashboard “Recent Messages”.</p>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ url()->previous() }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
        <button type="submit"
                class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
          Send Message
        </button>
      </div>
    </form>
  </div>
</div>
@endsection