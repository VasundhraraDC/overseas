@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
  <h2 class="text-2xl font-bold mb-4">Inbox</h2>

  @if($unreadCount > 0)
    <p class="mb-4 text-sm text-blue-600">{{ $unreadCount }} unread messages</p>
  @endif

  <div class="bg-white rounded-xl shadow p-4">
    <ul class="divide-y">
      @forelse($messages as $m)
        <li class="py-3">
          <div class="flex items-start justify-between">
            <div>
              <div class="font-semibold">
                @if($m->type === 'job_match')
                  New Opportunity
                  @if($m->jobPost)
                    – {{ $m->jobPost->job_title }}
                  @endif
                @else
                  {{ optional($m->sender)->first_name }} {{ optional($m->sender)->last_name }}
                @endif
              </div>
              @if($m->subject)
                <div class="text-gray-700">{{ $m->subject }}</div>
              @endif
              @if($m->body)
                <p class="text-gray-500 text-sm mt-1">{{ $m->body }}</p>
              @endif
            </div>
            <span class="text-gray-400 text-xs">{{ $m->created_at->diffForHumans() }}</span>
          </div>
        </li>
      @empty
        <li class="py-3 text-gray-500">No messages yet.</li>
      @endforelse
    </ul>
  </div>

  <div class="mt-4">
    {{ $messages->links() }}
  </div>
</div>
@endsection