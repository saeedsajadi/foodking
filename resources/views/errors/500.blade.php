@extends('layouts.site')

@section('content')
    <section class="mx-auto flex min-h-[70vh] max-w-[110rem] flex-col items-center justify-center px-5 py-28 text-center sm:px-8">
        <p class="text-xs font-medium uppercase tracking-[0.3em] text-gold">500</p>
        <h1 class="mt-5 font-display text-5xl font-semibold text-charcoal md:text-7xl">Something went wrong</h1>
        <p class="mt-5 max-w-md text-pretty text-base leading-relaxed text-charcoal-soft">We could not complete that request. Please try again shortly.</p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="rounded-full bg-gold px-7 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-ink">Back home</a>
        </div>
    </section>
@endsection
