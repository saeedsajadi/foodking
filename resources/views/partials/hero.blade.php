@php
    $logo = $settings?->logoUrl() ?? asset('images/fk-logo-full-transparent.png');
    $logoAlt = $settings?->logo_alt ?? 'Food King crest';
    $slideCount = $slides->count();
    // The admin appearance preview freezes the carousel so editing stays calm.
    $autoplay = request()->boolean('preview') ? 0 : (int) ($hero->autoplay_seconds ?? 5);
@endphp
<section id="top" data-section="hero" data-hero class="relative h-[100svh] w-full overflow-hidden bg-ink">
    <div class="absolute inset-0 z-10" x-data="heroCarousel({ count: {{ $slideCount }}, autoplay: {{ $autoplay }} })" @mouseenter="pause()" @mouseleave="resume()" @focusin="pause()" @focusout="resume()">
        <div data-hero-image class="hero-image-wrap absolute inset-0">
            @forelse($slides as $slide)
                @php $src = $slide->mediaUrl('image', 'web') ?? asset('images/hero-dates.png'); @endphp
                <div x-show="index === {{ $loop->index }}" @if(!$loop->first) x-cloak @endif x-transition.opacity.duration.800ms class="absolute inset-0">
                    <img src="{{ $src }}" alt="{{ $slide->alt }}" class="h-full w-full object-cover" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                </div>
            @empty
                <div class="absolute inset-0 bg-ink"></div>
            @endforelse
        </div>

        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-ink/75 via-ink/45 to-ink"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-ink/70 via-transparent to-transparent"></div>

        @if($slideCount > 1)
            <button type="button" @click="prev()" class="absolute left-4 top-1/2 z-30 flex h-14 w-14 -translate-y-1/2 items-center justify-center rounded-full bg-ink/60 text-cream transition-all duration-300 hover:scale-110 hover:bg-ink/80 hover:shadow-[0_0_20px_color-mix(in_oklab,var(--color-gold)_40%,transparent)] focus:outline-none focus:ring-2 focus:ring-gold active:scale-95" aria-label="Previous slide">
                <span class="text-3xl font-bold text-cream">‹</span>
            </button>
            <button type="button" @click="next()" class="absolute right-4 top-1/2 z-30 flex h-14 w-14 -translate-y-1/2 items-center justify-center rounded-full bg-ink/60 text-cream transition-all duration-300 hover:scale-110 hover:bg-ink/80 hover:shadow-[0_0_20px_color-mix(in_oklab,var(--color-gold)_40%,transparent)] focus:outline-none focus:ring-2 focus:ring-gold active:scale-95" aria-label="Next slide">
                <span class="text-3xl font-bold text-cream">›</span>
            </button>
        @endif
    </div>

    <div class="absolute left-1/2 top-1/2 z-20 -translate-x-1/2 -translate-y-1/2 pointer-events-none">
        <div data-hero-logo class="hero-logo">
            <img src="{{ $logo }}" alt="{{ $logoAlt }}" width="448" height="448" class="h-[28rem] w-[28rem] object-contain drop-shadow-[0_4px_20px_rgba(40,10,10,0.4)]">
        </div>
    </div>

    <div class="absolute bottom-8 right-5 z-10 hidden items-center gap-3 sm:right-8 md:flex">
        <span class="text-[0.65rem] uppercase tracking-[0.3em] text-cream/50">{{ $hero->scroll_label ?? 'Scroll' }}</span>
        <span class="relative h-12 w-px overflow-hidden bg-cream/20">
            <span class="absolute inset-x-0 top-0 h-4 animate-[scroll-line_1.8s_ease-in-out_infinite] bg-gold" aria-hidden="true"></span>
        </span>
    </div>
</section>
