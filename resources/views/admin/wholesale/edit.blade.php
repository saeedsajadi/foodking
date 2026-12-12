@extends('layouts.admin')

@section('title', 'Wholesale / Contact')
@section('content')
    <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <form method="POST" action="{{ route('admin.wholesale.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
            @csrf
            @method('PUT')
            <h2 class="font-display text-xl font-semibold">Section copy</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="eyebrow" label="Eyebrow" :value="$wholesale->eyebrow" />
                <x-admin.field name="heading" label="Heading" :value="$wholesale->heading" required />
                <x-admin.field name="heading_accent" label="Heading accent (gold italic)" :value="$wholesale->heading_accent" />
            </div>
            <x-admin.textarea name="body" label="Intro paragraph" :value="$wholesale->body" :rows="3" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="submit_label" label="Submit button label" :value="$wholesale->submit_label" required />
                <x-admin.field name="mixed_option_label" label="Mixed option label" :value="$wholesale->mixed_option_label" required />
                <x-admin.field name="success_title" label="Success title" :value="$wholesale->success_title" required />
                <x-admin.field name="reset_label" label="Reset link label" :value="$wholesale->reset_label" required />
            </div>
            <x-admin.textarea name="success_body" label="Success message" :value="$wholesale->success_body" :rows="3" />

            <h2 class="pt-2 font-display text-xl font-semibold">Form labels & placeholders</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($defaults['labels'] as $key => $default)
                    <div class="rounded-md border border-line p-3">
                        <x-admin.field name="labels[{{ $key }}]" :label="$key" :value="$wholesale->form_copy['labels'][$key] ?? $default" />
                        <div class="mt-2"><x-admin.field name="placeholders[{{ $key }}]" label="Placeholder" :value="$wholesale->form_copy['placeholders'][$key] ?? $defaults['placeholders'][$key]" /></div>
                    </div>
                @endforeach
            </div>

            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save wholesale copy</button>
        </form>

        <div class="rounded-lg border border-line bg-paper">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-display text-xl font-semibold">Trade terms</h2>
                <a href="{{ route('admin.trade-terms.create') }}" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-cream">Add term</a>
            </div>
            @forelse($terms as $term)
                <div class="flex items-start gap-3 border-b border-line px-5 py-4 last:border-0">
                    <div class="min-w-0 flex-1"><p class="text-xs uppercase tracking-[0.14em] text-gold">{{ $term->label }}</p><p class="mt-1 text-sm text-charcoal-soft">{{ $term->value }}</p></div>
                    <x-admin.sort-buttons :move-up="route('admin.trade-terms.move', [$term, 'up'])" :move-down="route('admin.trade-terms.move', [$term, 'down'])" />
                    <a href="{{ route('admin.trade-terms.edit', $term) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.trade-terms.destroy', $term) }}" onsubmit="return confirm('Delete this term?')">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs text-red-700">Delete</button></form>
                </div>
            @empty
                <p class="px-5 py-8 text-sm text-charcoal-soft">No trade terms yet.</p>
            @endforelse
        </div>
    </div>
@endsection
