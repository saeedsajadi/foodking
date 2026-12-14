@if($marquee->is_active && $marqueeItems->isNotEmpty())
    <section aria-label="What Food King stands for" data-section="marquee" class="border-y border-line bg-paper-soft py-6">
        <div class="flex overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]">
            <div class="animate-marquee flex shrink-0 items-center" style="--marquee-duration: {{ $marquee->speed_seconds }}s">
                @foreach([0, 1] as $repeat)
                    @foreach($marqueeItems as $item)
                        <span class="flex items-center whitespace-nowrap">
                            <span class="px-8 font-display text-2xl italic text-charcoal/70 md:text-3xl">{{ $item }}</span>
                            <span class="text-gold" aria-hidden="true">&#10022;</span>
                        </span>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
@endif
