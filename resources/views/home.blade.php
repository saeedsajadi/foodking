@extends('layouts.site')

@section('content')
    <h1 class="sr-only">{{ $settings->site_name }} — {{ $settings->tagline }}</h1>
    @include('partials.hero')
    @include('partials.marquee')
    @include('partials.story')
    @include('partials.journey')
    @include('partials.catalog')
    @include('partials.wholesale')
@endsection
