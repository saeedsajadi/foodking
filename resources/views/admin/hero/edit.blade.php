@extends('layouts.admin')

@section('title', 'Hero')
@section('content')
    <div class="grid gap-6 xl:grid-cols-[1fr_1.5fr]">
        <form method="POST" action="{{ route('admin.hero.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
            @csrf
            @method('PUT')
            <h2 class="font-display text-xl font-semibold">Hero settings</h2>
            <x-admin.field name="autoplay_seconds" label="Autoplay seconds" type="number" :value="$hero->autoplay_seconds" required help="0 disables auto-advance; 2–15 recommended." />
            <x-admin.field name="scroll_label" label="Scroll label" :value="$hero->scroll_label" required />
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save settings</button>
        </form>

        <div class="rounded-lg border border-line bg-paper">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-display text-xl font-semibold">Slides</h2>
                <a href="{{ route('admin.hero.slides.create') }}" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-cream">Add slide</a>
            </div>
            @forelse($slides as $slide)
                <div class="flex flex-wrap items-center gap-4 border-b border-line px-5 py-4 last:border-0">
                    <img src="{{ $slide->mediaUrl('image', 'thumb') ?? asset('placeholder.svg') }}" alt="" class="h-16 w-24 rounded-md border border-line object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $slide->alt }}</p>
                        <p class="text-xs text-charcoal-soft">{{ $slide->is_active ? 'Active' : 'Inactive' }} · sort {{ $slide->sort_order }}</p>
                    </div>
                    <x-admin.sort-buttons :move-up="route('admin.hero.slides.move', [$slide, 'up'])" :move-down="route('admin.hero.slides.move', [$slide, 'down'])" />
                    <a href="{{ route('admin.hero.slides.edit', $slide) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.hero.slides.destroy', $slide) }}" onsubmit="return confirm('Delete this slide?')">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs text-red-700">Delete</button></form>
                </div>
            @empty
                <p class="px-5 py-8 text-sm text-charcoal-soft">No slides yet.</p>
            @endforelse
        </div>
    </div>
@endsection
