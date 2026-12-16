<section id="journey" data-section="journey" class="relative border-y border-line bg-paper-soft">
    <div class="mx-auto flex w-full max-w-[110rem] items-end justify-between px-5 pb-8 pt-24 sm:px-8 md:hidden md:pt-0">
        <div>
            <x-reveal :x="-40" :delay="0.1">
                <p class="mb-4 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold">
                    <span class="h-px w-8 bg-gold/60"></span>
                    {{ $journey->eyebrow }}
                </p>
            </x-reveal>
            <x-reveal :x="-40" :delay="0.15">
                <h2 class="font-display text-4xl font-semibold leading-none text-charcoal">{{ $journey->heading }}</h2>
            </x-reveal>
        </div>
    </div>

    <div class="flex flex-col gap-5 px-5 pb-20 pt-16 sm:px-8 md:hidden">
        @foreach($steps as $step)
            @php $src = $step->mediaUrl('image', 'card') ?? asset('images/journey-groves.png'); @endphp
            <x-reveal :delay="$loop->index * 0.08">
                <article class="relative h-[58vh] w-full overflow-hidden rounded-sm">
                    <img src="{{ $src }}" alt="{{ $step->image_alt }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/20 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col justify-between p-7">
                        <span class="font-display text-5xl font-semibold text-gold-soft/90">{{ $step->number }}</span>
                        <div>
                            <h3 class="font-display text-3xl font-semibold text-cream">{{ $step->title }}</h3>
                            <p class="mt-3 max-w-sm text-pretty text-sm leading-relaxed text-cream/80">{{ $step->body }}</p>
                        </div>
                    </div>
                    <div class="absolute inset-0 ring-1 ring-inset ring-cream/10"></div>
                </article>
            </x-reveal>
        @endforeach
    </div>

    <div data-journey class="relative hidden h-svh md:block">
        <div class="sticky top-0 flex h-svh flex-col overflow-hidden">
            <div class="mx-auto flex w-full max-w-[110rem] items-end justify-between px-5 pb-8 pt-24 sm:px-8">
                <div>
                    <x-reveal :x="-40" :delay="0.1">
                        <p class="mb-4 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold">
                            <span class="h-px w-8 bg-gold/60"></span>
                            {{ $journey->eyebrow }}
                        </p>
                    </x-reveal>
                    <x-reveal :x="-40" :delay="0.15">
                        <h2 class="font-display text-4xl font-semibold leading-none text-charcoal md:text-6xl">{{ $journey->heading }}</h2>
                    </x-reveal>
                </div>
                @if($journey->note)
                    <x-reveal :x="40" :delay="0.2">
                        <p class="hidden max-w-xs text-right text-sm text-charcoal-soft md:block">{{ $journey->note }}</p>
                    </x-reveal>
                @endif
            </div>

            <div class="relative flex flex-1 items-center">
                <div data-journey-track class="journey-track flex h-full w-max shrink-0 items-center gap-6 px-5 sm:gap-8 sm:px-8">
                    @foreach($steps as $step)
                        @php $src = $step->mediaUrl('image', 'web') ?? asset('images/journey-groves.png'); @endphp
                        <article class="relative h-[62vh] w-[62vw] shrink-0 overflow-hidden rounded-sm lg:w-[46vw]">
                            <img src="{{ $src }}" alt="{{ $step->image_alt }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                            <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/20 to-transparent"></div>
                            <div class="absolute inset-0 flex flex-col justify-between p-7 md:p-9">
                                <span class="font-display text-6xl font-semibold text-gold-soft/90 md:text-7xl">{{ $step->number }}</span>
                                <div>
                                    <h3 class="font-display text-3xl font-semibold text-cream md:text-4xl">{{ $step->title }}</h3>
                                    <p class="mt-3 max-w-sm text-pretty text-sm leading-relaxed text-cream/80 md:text-base">{{ $step->body }}</p>
                                </div>
                            </div>
                            <div class="absolute inset-0 ring-1 ring-inset ring-cream/10"></div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="mx-auto w-full max-w-[110rem] px-5 pb-10 sm:px-8">
                <div class="h-px w-full bg-line">
                    <div data-journey-progress class="journey-progress h-px bg-gold"></div>
                </div>
            </div>
        </div>
    </div>
</section>
