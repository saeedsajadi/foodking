@extends('layouts.admin')

@section('title', 'Journey')
@section('content')
    <div class="grid gap-6 xl:grid-cols-[1fr_1.5fr]">
        <form method="POST" action="{{ route('admin.journey.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
            @csrf
            @method('PUT')
            <h2 class="font-display text-xl font-semibold">Journey settings</h2>
            <x-admin.field name="eyebrow" label="Eyebrow" :value="$journey->eyebrow" />
            <x-admin.field name="heading" label="Heading" :value="$journey->heading" required />
            <x-admin.textarea name="note" label="Desktop note" :value="$journey->note" :rows="3" />
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save settings</button>
        </form>

        <div class="rounded-lg border border-line bg-paper">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-display text-xl font-semibold">Steps</h2>
                <a href="{{ route('admin.journey.steps.create') }}" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-cream">Add step</a>
            </div>
            @forelse($steps as $step)
                <div class="flex flex-wrap items-center gap-4 border-b border-line px-5 py-4 last:border-0">
                    <img src="{{ $step->mediaUrl('image', 'thumb') ?? asset('placeholder.svg') }}" alt="" class="h-16 w-24 rounded-md border border-line object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $step->number }} — {{ $step->title }}</p>
                        <p class="text-xs text-charcoal-soft">{{ $step->is_active ? 'Active' : 'Inactive' }} · sort {{ $step->sort_order }}</p>
                    </div>
                    <x-admin.sort-buttons :move-up="route('admin.journey.steps.move', [$step, 'up'])" :move-down="route('admin.journey.steps.move', [$step, 'down'])" />
                    <a href="{{ route('admin.journey.steps.edit', $step) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.journey.steps.destroy', $step) }}" onsubmit="return confirm('Delete this step?')">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs text-red-700">Delete</button></form>
                </div>
            @empty
                <p class="px-5 py-8 text-sm text-charcoal-soft">No steps yet.</p>
            @endforelse
        </div>
    </div>
@endsection
