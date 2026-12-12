@extends('layouts.admin')

@section('title', 'Story')
@section('content')
    <form method="POST" action="{{ route('admin.story.update') }}" enctype="multipart/form-data" class="space-y-6 rounded-lg border border-line bg-paper p-5">
        @csrf
        @method('PUT')
        <div class="grid gap-5 xl:grid-cols-2">
            <x-admin.field name="eyebrow" label="Eyebrow" :value="$story->eyebrow" />
            <x-admin.field name="heading" label="Heading" :value="$story->heading" required />
            <x-admin.field name="heading_accent" label="Heading accent (gold italic)" :value="$story->heading_accent" />
        </div>
        <x-admin.textarea name="body_primary" label="Paragraph 1" :value="$story->body_primary" :rows="4" />
        <x-admin.textarea name="body_secondary" label="Paragraph 2" :value="$story->body_secondary" :rows="4" />
        <x-admin.textarea name="quote" label="Quote" :value="$story->quote" :rows="2" help="Curly quotes are added by the site." />
        <div class="grid gap-5 xl:grid-cols-2">
            <x-admin.field name="badge_title" label="Badge title" :value="$story->badge_title" />
            <x-admin.field name="badge_subtitle" label="Badge subtitle" :value="$story->badge_subtitle" />
        </div>
        <x-admin.image-upload name="image" label="Story image" :current="$story->mediaUrl('image', 'thumb')" alt-name="image_alt" :alt-value="$story->image_alt" :required="! $story->mediaUrl('image')" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save story</button>
            <a href="{{ route('home') }}#story" target="_blank" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">View section</a>
        </div>
    </form>
@endsection
