@extends('layouts.admin')

@section('title', 'Site settings')
@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid gap-6">
        @csrf
        @method('PUT')
        <div class="grid gap-6 xl:grid-cols-2">
            <div class="space-y-5 rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-xl font-semibold">Identity</h2>
                <x-admin.field name="site_name" label="Site name" :value="$settings->site_name" required help="Used in the wordmark, metadata, and admin." />
                <x-admin.field name="tagline" label="Tagline" :value="$settings->tagline" required />
                <x-admin.image-upload name="logo" label="Logo" :current="$settings->logoUrl()" alt-name="logo_alt" :alt-value="$settings->logo_alt" help="PNG/WebP, transparent preferred. Used in header, hero, and footer." />
                <x-admin.image-upload name="favicon" label="Favicon" :current="$settings->faviconUrl()" help="PNG 512×512 recommended." />
            </div>

            <div class="space-y-5 rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-xl font-semibold">Contact</h2>
                <x-admin.field name="contact_email" label="Email" type="email" :value="$settings->contact_email" />
                <x-admin.field name="contact_phone" label="Phone (display)" :value="$settings->contact_phone" />
                <x-admin.field name="contact_phone_href" label="Phone link" :value="$settings->contact_phone_href" help="Example: tel:+982100000000" />
                <x-admin.field name="contact_hours" label="Hours" :value="$settings->contact_hours" />
                <x-admin.field name="header_cta_label" label="Header CTA label" :value="$settings->header_cta_label" help="Leave empty to hide the header button." />
                <x-admin.field name="header_cta_href" label="Header CTA link" :value="$settings->header_cta_href" help="Anchor (#wholesale) or full URL." />
            </div>
        </div>

        <div class="space-y-5 rounded-lg border border-line bg-paper p-5">
            <h2 class="font-display text-xl font-semibold">SEO defaults</h2>
            <div class="grid gap-5 xl:grid-cols-2">
                <x-admin.field name="seo_title" label="Meta title" :value="$settings->seo_title" />
                <x-admin.field name="seo_keywords" label="Keywords" :value="implode(', ', $settings->seo_keywords ?? [])" help="Comma-separated." />
            </div>
            <x-admin.textarea name="seo_description" label="Meta description" :value="$settings->seo_description" :rows="3" />
            <div class="grid gap-5 xl:grid-cols-2">
                <x-admin.field name="og_title" label="OpenGraph title" :value="$settings->og_title" />
                <x-admin.field name="og_description" label="OpenGraph description" :value="$settings->og_description" />
            </div>
            <x-admin.image-upload name="og_image" label="OpenGraph image" :current="$settings->ogImageUrl()" help="1200×630 recommended." />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save settings</button>
            <a href="{{ route('admin.theme.edit') }}" class="rounded-full border border-line px-5 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-charcoal-soft hover:border-gold hover:text-gold">Appearance</a>
            <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold uppercase tracking-[0.12em] text-charcoal-soft hover:text-gold">View site &nearr;</a>
        </div>
    </form>
@endsection
