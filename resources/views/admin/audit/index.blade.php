@extends('layouts.admin')

@section('title', 'Audit log')
@section('content')
    <form method="GET" class="mb-5 flex flex-wrap items-end gap-2">
        <select name="event" class="rounded-md border border-line bg-white px-3 py-2 text-sm"><option value="">All events</option>@foreach($events as $event)<option value="{{ $event }}" @selected(request('event') === $event)>{{ $event }}</option>@endforeach</select>
        <select name="user" class="rounded-md border border-line bg-white px-3 py-2 text-sm"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string) request('user') === (string) $user->id)>{{ $user->name }}</option>@endforeach</select>
        <button class="rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Filter</button>
    </form>
    <div class="space-y-2">
        @forelse($logs as $log)
            <details class="rounded-lg border border-line bg-paper p-4">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 text-sm">
                    <span class="font-medium">{{ $log->description }}</span>
                    <span class="text-xs text-charcoal-soft">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->format('M j, Y H:i') }} · {{ $log->event }}</span>
                </summary>
                <div class="mt-3 grid gap-3 text-xs md:grid-cols-2">
                    <div><p class="mb-1 uppercase tracking-[0.12em] text-charcoal-soft">Old</p><pre class="overflow-x-auto rounded bg-paper-soft p-3">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></div>
                    <div><p class="mb-1 uppercase tracking-[0.12em] text-charcoal-soft">New</p><pre class="overflow-x-auto rounded bg-paper-soft p-3">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></div>
                </div>
            </details>
        @empty
            <p class="text-sm text-charcoal-soft">No audit entries.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
