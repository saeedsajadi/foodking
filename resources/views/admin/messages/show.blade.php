@extends('layouts.admin')

@section('title', 'Message '.$message->reference)
@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold uppercase tracking-[0.12em] text-charcoal-soft hover:text-gold">&larr; Back to messages</a>
        <div class="flex gap-2">
            <a href="mailto:{{ $message->email }}" class="rounded-full border border-line px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em]">Email the sender</a>
            @can('manage-users')
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?')">@csrf @method('DELETE')<button class="rounded-full border border-red-200 px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-red-700">Delete</button></form>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <div class="space-y-5 rounded-lg border border-line bg-paper p-5">
            <div class="flex flex-wrap items-center gap-3">
                <x-admin.badge :tone="$message->status->value === 'new' ? 'amber' : ($message->status->value === 'won' ? 'green' : 'neutral')">{{ $message->status->label() }}</x-admin.badge>
                <span class="text-xs text-charcoal-soft">Received {{ $message->created_at?->format('M j, Y H:i') }}</span>
                @if($message->read_at)<span class="text-xs text-charcoal-soft">Read {{ $message->read_at->diffForHumans() }}</span>@endif
            </div>
            <h2 class="font-display text-2xl font-semibold">{{ $message->full_name }} <span class="text-charcoal-soft">·</span> {{ $message->company }}</h2>
            <dl class="grid gap-4 sm:grid-cols-2">
                @foreach([
                    'Email' => $message->email,
                    'Country' => $message->destination_country,
                    'Product interest' => $message->product_interest,
                    'Product' => $message->product_name,
                    'Estimated volume' => $message->estimated_volume,
                    'Assigned to' => $message->assignee?->name,
                    'Last contacted' => $message->last_contacted_at?->format('M j, Y'),
                    'IP address' => $message->ip_address,
                ] as $label => $value)
                    <div><dt class="text-[0.6rem] uppercase tracking-[0.18em] text-charcoal-soft">{{ $label }}</dt><dd class="mt-1 text-sm">{{ $value ?: '—' }}</dd></div>
                @endforeach
            </dl>
            @if($message->product)
                <p class="text-sm"><a href="{{ $message->product->url() }}" target="_blank" class="text-gold">View product page &nearr;</a></p>
            @endif
            <div>
                <p class="text-[0.6rem] uppercase tracking-[0.18em] text-charcoal-soft">Message</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-charcoal-soft">{{ $message->message ?: 'No message provided.' }}</p>
            </div>
        </div>

        <div class="space-y-5">
            <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="space-y-4 rounded-lg border border-line bg-paper p-5">
                @csrf
                @method('PATCH')
                <h2 class="font-display text-xl font-semibold">Workflow</h2>
                <x-admin.select name="status" label="Status" :options="collect($statuses)->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all()" :selected="$message->status->value" required />
                <x-admin.select name="assigned_to" label="Assigned to" :options="$staff->pluck('name', 'id')->all()" :selected="$message->assigned_to" placeholder="Unassigned" />
                <x-admin.field name="last_contacted_at" label="Last contacted" type="date" :value="$message->last_contacted_at?->format('Y-m-d')" />
                <button class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Save workflow</button>
            </form>

            <div class="rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-xl font-semibold">Internal notes</h2>
                <div class="mt-4 space-y-3">
                    @forelse($message->notes as $note)
                        <div class="rounded-md bg-paper-soft p-3 text-sm">
                            <p class="whitespace-pre-line">{{ $note->body }}</p>
                            <p class="mt-2 text-xs text-charcoal-soft">{{ $note->user?->name ?? 'Unknown' }} · {{ $note->created_at?->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-charcoal-soft">No notes yet.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('admin.messages.notes.store', $message) }}" class="mt-4 space-y-2">
                    @csrf
                    <textarea name="body" rows="3" required placeholder="Add an internal note…" class="w-full rounded-md border border-line bg-white px-3 py-2 text-sm"></textarea>
                    <button class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Add note</button>
                </form>
            </div>
        </div>
    </div>
@endsection
