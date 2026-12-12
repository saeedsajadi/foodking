@extends('layouts.admin')

@section('title', $link->exists ? 'Edit navigation link' : 'Add navigation link')
@section('content')
    @php $locationOptions = collect($locations)->mapWithKeys(fn ($location) => [$location->value => $location->label()])->all(); @endphp
    <form method="POST" action="{{ $link->exists ? route('admin.navigation.update', $link) : route('admin.navigation.store') }}" class="max-w-xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($link->exists) @method('PUT') @endif
        <x-admin.select name="location" label="Location" :options="$locationOptions" :selected="$link->location?->value ?? 'header'" required />
        <x-admin.field name="label" label="Label" :value="$link->label" required />
        <x-admin.field name="href" label="Link" :value="$link->href" required help="Use #story, #journey, #catalog, #wholesale, or a full https:// URL." />
        <x-admin.checkbox name="is_active" label="Active" :checked="$link->exists ? $link->is_active : true" />
        <x-admin.checkbox name="open_in_new_tab" label="Open in a new tab" :checked="$link->open_in_new_tab" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $link->exists ? 'Save link' : 'Add link' }}</button>
            <a href="{{ route('admin.navigation.index') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Back</a>
        </div>
    </form>
    @if($link->exists)
        <form method="POST" action="{{ route('admin.navigation.destroy', $link) }}" onsubmit="return confirm('Delete this link?')" class="mt-4">@csrf @method('DELETE')<button class="text-xs font-semibold uppercase tracking-[0.12em] text-red-700">Delete link</button></form>
    @endif
@endsection
