@extends('layouts.admin')

@section('title', 'Catalog copy')
@section('content')
    <form method="POST" action="{{ route('admin.catalog.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @method('PUT')
        <div class="flex flex-wrap gap-3 text-xs">
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-line px-4 py-2">Products</a>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-line px-4 py-2">Categories</a>
        </div>
        <div class="grid gap-5 xl:grid-cols-2">
            <x-admin.field name="eyebrow" label="Eyebrow" :value="$catalog->eyebrow" />
            <x-admin.field name="heading" label="Heading" :value="$catalog->heading" required />
            <x-admin.field name="heading_accent" label="Heading accent (gold italic)" :value="$catalog->heading_accent" />
            <x-admin.field name="featured_filter_label" label="Featured filter label" :value="$catalog->featured_filter_label" required />
            <x-admin.field name="all_filter_label" label="All-products filter label" :value="$catalog->all_filter_label" required />
            <x-admin.field name="product_cta_label" label="Product card CTA label" :value="$catalog->product_cta_label" required />
            <x-admin.field name="empty_state_text" label="Empty-state text" :value="$catalog->empty_state_text" />
        </div>
        <x-admin.textarea name="body" label="Intro paragraph" :value="$catalog->body" :rows="3" />
        <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save catalog copy</button>
    </form>
@endsection
