@extends('layouts.site')

@section('content')
    @php
        $images = collect();
        if ($product->imageUrl()) {
            $images->push(['url' => $product->imageUrl('web') ?? $product->imageUrl(), 'alt' => $product->image_alt ?: $product->name]);
        }
        if ($product->hoverImageUrl()) {
            $images->push(['url' => $product->hoverImageUrl('web') ?? $product->hoverImageUrl(), 'alt' => $product->hover_image_alt ?: $product->name]);
        }
        foreach ($product->gallery() as $galleryImage) {
            $images->push(['url' => $galleryImage->url('web'), 'alt' => $galleryImage->alt ?: $product->name]);
        }
        $images = $images->unique('url')->values();
        if ($images->isEmpty()) {
            $images = collect([['url' => asset('placeholder.svg'), 'alt' => $product->name]]);
        }
        $paragraphs = $product->long_description ? preg_split('/\R{2,}/', trim($product->long_description)) : [];
    @endphp

    <section data-section="product" class="border-b border-line bg-paper">
        <div class="mx-auto max-w-[110rem] px-5 pb-16 pt-28 sm:px-8 md:pb-24 md:pt-36">
            <nav aria-label="Breadcrumb" class="mb-10 text-xs uppercase tracking-[0.18em] text-charcoal-soft/70">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-gold">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('home') }}#catalog" class="transition-colors hover:text-gold">Catalog</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-charcoal">{{ $product->name }}</li>
                </ol>
            </nav>

            <div class="grid gap-12 lg:grid-cols-[1.05fr_1fr] lg:gap-20">
                <div x-data="productGallery({ count: {{ $images->count() }} })">
                    <div class="relative aspect-4/3 overflow-hidden rounded-sm border border-line bg-paper-soft">
                        @foreach($images as $image)
                            <div x-show="index === {{ $loop->index }}" @if(!$loop->first) x-cloak @endif x-transition.opacity.duration.300ms class="absolute inset-0">
                                <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" class="h-full w-full object-cover" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                            </div>
                        @endforeach
                    </div>
                    @if($images->count() > 1)
                        <div class="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-5">
                            @foreach($images as $image)
                                <button type="button" @click="go({{ $loop->index }})" :class="index === {{ $loop->index }} ? 'border-gold' : 'border-line hover:border-charcoal/40'" class="aspect-4/3 overflow-hidden rounded-sm border bg-paper-soft transition-colors" aria-label="View {{ $image['alt'] }}">
                                    <img src="{{ $image['url'] }}" alt="" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:pt-4">
                    <p class="text-xs font-medium uppercase tracking-[0.3em] text-gold">{{ $product->category->name }}</p>
                    <h1 class="mt-4 font-display text-4xl font-semibold leading-[1.05] text-charcoal md:text-6xl">{{ $product->name }}</h1>
                    <p class="mt-6 max-w-xl text-pretty text-base leading-relaxed text-charcoal-soft md:text-lg">{{ $product->description }}</p>

                    @if($paragraphs)
                        <div class="mt-8 max-w-xl space-y-4 text-pretty text-sm leading-relaxed text-charcoal-soft md:text-base">
                            @foreach($paragraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if($product->detailRows())
                        <h2 class="sr-only">Product details</h2>
                        <dl class="mt-8 divide-y divide-line overflow-hidden rounded-sm border border-line">
                            @foreach($product->detailRows() as $label => $value)
                                <div class="flex flex-wrap items-baseline justify-between gap-3 bg-paper px-5 py-4">
                                    <dt class="text-[0.65rem] uppercase tracking-[0.2em] text-gold">{{ $label }}</dt>
                                    <dd class="text-sm text-charcoal-soft">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif

                    <div class="mt-10 flex flex-wrap items-center gap-5">
                        <a href="{{ $product->ctaUrl() }}" class="rounded-full bg-gold px-8 py-4 text-sm font-semibold uppercase tracking-[0.16em] text-ink transition-transform duration-300 hover:scale-[1.02]">Request a Quote</a>
                        <a href="{{ route('home') }}#catalog" class="text-xs font-semibold uppercase tracking-[0.16em] text-charcoal transition-colors hover:text-gold">&larr; Back to catalog</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section data-section="product" class="mx-auto max-w-[110rem] px-5 py-20 sm:px-8 md:py-28">
            <div class="flex items-end justify-between gap-6">
                <div>
                    <p class="mb-4 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold"><span class="h-px w-8 bg-gold/60"></span>More from {{ $product->category->name }}</p>
                    <h2 class="font-display text-3xl font-semibold text-charcoal md:text-4xl">Related products</h2>
                </div>
                <a href="{{ route('home') }}#catalog" class="hidden text-xs font-semibold uppercase tracking-[0.16em] text-charcoal transition-colors hover:text-gold sm:inline">View all &rarr;</a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($related as $relatedProduct)
                    <x-product-card :product="$relatedProduct" :cta-label="$siteCatalog->product_cta_label" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
