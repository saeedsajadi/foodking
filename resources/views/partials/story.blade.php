@php
    $storyImage = $story->mediaUrl('image', 'web') ?? asset('images/story-orchard.png');
@endphp
<section id="story" data-section="story" data-story class="relative mx-auto max-w-[110rem] border-t border-line bg-paper px-5 py-28 sm:px-8 md:py-40">
    <div class="grid items-center gap-12 md:grid-cols-2 md:gap-20">
        <div class="relative">
            <div class="relative aspect-4/5 overflow-hidden rounded-sm">
                <div data-story-image class="story-image absolute inset-[-12%]">
                    <img src="{{ $storyImage }}" alt="{{ $story->image_alt }}" class="h-full w-full object-cover" loading="lazy">
                </div>
                <div class="absolute inset-0 ring-1 ring-inset ring-charcoal/10"></div>
            </div>
            <x-reveal :delay="0.1" :x="40" class="absolute -bottom-6 right-2 rounded-sm border border-gold/40 bg-ink/90 px-5 py-4 backdrop-blur sm:-bottom-8 sm:-right-4 sm:px-8 sm:py-6">
                <p class="font-display text-3xl font-semibold text-gold-soft">{{ $story->badge_title }}</p>
                <p class="mt-1 text-xs uppercase tracking-[0.24em] text-cream/70">{{ $story->badge_subtitle }}</p>
            </x-reveal>
        </div>

        <div>
            <x-reveal :delay="0.1">
                <p class="mb-6 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold">
                    <span class="h-px w-8 bg-gold/60"></span>
                    {{ $story->eyebrow }}
                </p>
            </x-reveal>
            <h2 class="font-display text-4xl font-semibold leading-[1.05] text-charcoal md:text-6xl">
                <x-masked-heading :text="$story->heading" class="block" />
                <x-masked-heading :text="$story->heading_accent" class="block italic text-gold" :delay="0.06" />
            </h2>

            <x-reveal :delay="0.15" :x="40">
                <p class="mt-8 max-w-lg text-pretty text-base leading-relaxed text-charcoal-soft md:text-lg">{{ $story->body_primary }}</p>
            </x-reveal>
            @if($story->body_secondary)
                <x-reveal :delay="0.25" :x="-40">
                    <p class="mt-5 max-w-lg text-pretty text-base leading-relaxed text-charcoal-soft/80">{{ $story->body_secondary }}</p>
                </x-reveal>
            @endif

            @if($story->quote)
                <x-reveal :delay="0.3" :x="40">
                    <blockquote class="mt-10 border-l-2 border-gold pl-6 font-display text-2xl italic leading-snug text-charcoal md:text-3xl">&ldquo;{{ $story->quote }}&rdquo;</blockquote>
                </x-reveal>
            @endif
        </div>
    </div>
</section>
