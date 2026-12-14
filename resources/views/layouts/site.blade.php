<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    @php
        $seo = $seo ?? [];
        $title = $seo['title'] ?? ($settings->seo_title ?? 'Food King');
        $description = $seo['description'] ?? ($settings->seo_description ?? 'Pure. Premium. Perfect.');
        $canonical = $seo['canonical'] ?? url()->current();
        $ogImage = $seo['ogImage'] ?? null;
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $themeMetaColor ?? '#fbf8f3' }}">
    <script>document.documentElement.classList.add('js');</script>
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    @if(!empty($seo['keywords']))
        <meta name="keywords" content="{{ implode(', ', $seo['keywords']) }}">
    @endif
    @if(!empty($canonical))
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    @if($canonical)
        <meta property="og:url" content="{{ $canonical }}">
    @endif
    <meta property="og:site_name" content="{{ $settings->site_name ?? 'Food King' }}">
    <meta property="og:title" content="{{ $seo['ogTitle'] ?? $title }}">
    <meta property="og:description" content="{{ $seo['ogDescription'] ?? $description }}">
    <meta property="og:type" content="{{ $seo['ogType'] ?? 'website' }}">
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['ogTitle'] ?? $title }}">
    <meta name="twitter:description" content="{{ $seo['ogDescription'] ?? $description }}">
    @if($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <link rel="icon" type="image/png" href="{{ $settings?->faviconUrl() ?? asset('images/fk-emblem-transparent.png') }}">
    <link rel="apple-touch-icon" href="{{ $settings?->faviconUrl() ?? asset('images/fk-emblem-transparent.png') }}">
    @if(!empty($seo['noindex']) || !app()->environment('production'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    @foreach(($seo['jsonLd'] ?? []) as $jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @if(!empty($themeCss))
        <style id="fk-theme">{!! $themeCss !!}</style>
    @endif
</head>
<body class="antialiased bg-paper text-charcoal font-body">
    <div id="fk-cursor" data-hidden="true" aria-hidden="true"><div class="dot"></div></div>
    @include('partials.header')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
