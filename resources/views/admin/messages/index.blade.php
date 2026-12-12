@extends('layouts.admin')

@section('title', 'Messages')
@section('content')
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <label class="text-xs text-charcoal-soft">Search<input name="q" value="{{ request('q') }}" class="ml-2 rounded-md border border-line bg-white px-3 py-2 text-sm" placeholder="Reference, name, email…"></label>
            <select name="status" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="read" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="">Read: any</option>
                <option value="unread" @selected(request('read') === 'unread')>Unread</option>
                <option value="read" @selected(request('read') === 'read')>Read</option>
            </select>
            <button class="rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Filter</button>
        </form>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.messages.mark-all-read') }}">@csrf<button class="rounded-full border border-line px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em]">Mark all read</button></form>
            <a href="{{ route('admin.messages.export', request()->query()) }}" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Export CSV</a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft"><tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">From</th><th class="px-4 py-3">Interest</th><th class="px-4 py-3">Received</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Assigned</th></tr></thead>
            <tbody>
                @forelse($messages as $message)
                    <tr class="border-b border-line last:border-0 {{ $message->isUnread() ? 'bg-gold/5' : '' }}">
                        <td class="px-4 py-3"><a href="{{ route('admin.messages.show', $message) }}" class="font-medium text-charcoal hover:text-gold">{{ $message->reference }}</a>@if($message->isUnread())<span class="ml-2 inline-block h-2 w-2 rounded-full bg-burgundy" title="Unread"></span>@endif</td>
                        <td class="px-4 py-3"><p class="font-medium">{{ $message->full_name }}</p><p class="text-xs text-charcoal-soft">{{ $message->company }} · {{ $message->email }}</p></td>
                        <td class="px-4 py-3">{{ $message->product_name ?: $message->product_interest }}</td>
                        <td class="px-4 py-3 text-xs text-charcoal-soft">{{ $message->created_at?->format('M j, Y H:i') }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$message->status->value === 'new' ? 'amber' : ($message->status->value === 'won' ? 'green' : 'neutral')">{{ $message->status->label() }}</x-admin.badge></td>
                        <td class="px-4 py-3 text-xs">{{ $message->assignee?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-charcoal-soft">No messages match.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
