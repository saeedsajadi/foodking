@extends('layouts.admin')

@section('title', 'Marquee')
@section('content')
    <div class="grid gap-6 xl:grid-cols-[1fr_1.5fr]">
        <form method="POST" action="{{ route('admin.marquee.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
            @csrf
            @method('PUT')
            <h2 class="font-display text-xl font-semibold">Marquee settings</h2>
            <x-admin.field name="speed_seconds" label="Loop duration (seconds)" type="number" :value="$marquee->speed_seconds" required help="10–120." />
            <x-admin.checkbox name="is_active" label="Show marquee" :checked="$marquee->is_active" />
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save settings</button>
        </form>

        <div class="rounded-lg border border-line bg-paper">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-display text-xl font-semibold">Items</h2>
                <a href="{{ route('admin.marquee.items.create') }}" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-cream">Add item</a>
            </div>
            @forelse($items as $item)
                <div class="flex items-center gap-4 border-b border-line px-5 py-3 last:border-0">
                    <p class="min-w-0 flex-1 truncate text-sm">{{ $item->label }}</p>
                    <span class="text-xs text-charcoal-soft">{{ $item->is_active ? 'Active' : 'Inactive' }}</span>
                    <x-admin.sort-buttons :move-up="route('admin.marquee.items.move', [$item, 'up'])" :move-down="route('admin.marquee.items.move', [$item, 'down'])" />
                    <a href="{{ route('admin.marquee.items.edit', $item) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.marquee.items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs text-red-700">Delete</button></form>
                </div>
            @empty
                <p class="px-5 py-8 text-sm text-charcoal-soft">No items yet.</p>
            @endforelse
        </div>
    </div>
@endsection
