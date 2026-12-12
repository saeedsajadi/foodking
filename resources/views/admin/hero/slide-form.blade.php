@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit hero slide' : 'Add hero slide')
@section('content')
    <form method="POST" action="{{ $slide->exists ? route('admin.hero.slides.update', $slide) : route('admin.hero.slides.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($slide->exists) @method('PUT') @endif
        <x-admin.image-upload name="image" label="Slide image" :current="$slide->mediaUrl('image', 'thumb')" alt-name="alt" :alt-value="$slide->alt" :required="! $slide->exists" help="Landscape 1920×1080 or larger recommended." />
        <x-admin.checkbox name="is_active" label="Active" :checked="$slide->exists ? $slide->is_active : true" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $slide->exists ? 'Save slide' : 'Add slide' }}</button>
            <a href="{{ route('admin.hero.edit') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Cancel</a>
        </div>
    </form>
@endsection
