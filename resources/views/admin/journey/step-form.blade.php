@extends('layouts.admin')

@section('title', $step->exists ? 'Edit journey step' : 'Add journey step')
@section('content')
    <form method="POST" action="{{ $step->exists ? route('admin.journey.steps.update', $step) : route('admin.journey.steps.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($step->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="number" label="Number" :value="$step->number ?? '01'" required />
            <x-admin.field name="title" label="Title" :value="$step->title" required />
        </div>
        <x-admin.textarea name="body" label="Body" :value="$step->body" :rows="4" required />
        <x-admin.image-upload name="image" label="Step image" :current="$step->mediaUrl('image', 'thumb')" alt-name="image_alt" :alt-value="$step->image_alt" :required="! $step->exists" />
        <x-admin.checkbox name="is_active" label="Active" :checked="$step->exists ? $step->is_active : true" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $step->exists ? 'Save step' : 'Add step' }}</button>
            <a href="{{ route('admin.journey.edit') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Cancel</a>
        </div>
    </form>
@endsection
