@props(['product', 'ctaLabel' => 'Enquire'])
@php
    $image = $product->imageUrl('card') ?? $product->imageUrl() ?? asset('placeholder.svg');
    $hover = $product->hoverImageUrl('card') ?? $product->hoverImageUrl() ?? $image;
    $meta = collect([$product->origin, $product->packaging, $product->info])->filter()->implode(' · ');
@endphp
<article {{ $attributes->class(['group product-card relative flex flex-col overflow-hidden rounded-sm border border-line bg-paper shadow-sm']) }} data-product-card data-category="{{ $product->category->slug }}" data-featured="{{ $product->is_featured ? 'true' : 'false' }}">
    <a href="{{ $product->url() }}" class="relative block aspect-4/3 overflow-hidden bg-paper-soft" aria-label="View {{ $product->name }}">
        <img src="{{ $image }}" alt="{{ $product->image_alt ?: $product->name }}" class="product-main-image absolute inset-0 h-full w-full object-cover" loading="lazy">
        <img src="{{ $hover }}" alt="{{ $product->hover_image_alt ?: $product->name }}" class="product-hover-image absolute inset-0 h-full w-full object-cover" loading="lazy">
        <span class="absolute inset-0 bg-linear-to-t from-ink/50 via-transparent to-transparent"></span>
        <span class="absolute left-4 top-4 rounded-full border border-cream/30 bg-ink/50 px-3 py-1 text-[0.6rem] font-medium uppercase tracking-[0.18em] text-cream backdrop-blur">{{ $product->category->name }}</span>
        @if($product->moq)
            <span class="absolute bottom-4 right-4 translate-y-2 rounded-full bg-gold px-3 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.14em] text-ink opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">{{ $product->moq }}</span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-display text-xl font-semibold text-charcoal">
            <a href="{{ $product->url() }}" class="transition-colors hover:text-gold">{{ $product->name }}</a>
        </h3>
        <p class="mt-3 flex-1 text-pretty text-sm leading-relaxed text-charcoal-soft">{{ $product->description }}</p>
        @if($meta)
            <p class="mt-3 text-xs uppercase tracking-[0.16em] text-gold">{{ $meta }}</p>
        @endif
        <div class="mt-5 flex items-center justify-end border-t border-line pt-4">
            <a href="{{ $product->ctaUrl() }}" class="text-xs font-semibold uppercase tracking-[0.16em] text-charcoal transition-colors hover:text-gold">{{ $ctaLabel }} &rarr;</a>
        </div>
    </div>
</article>
