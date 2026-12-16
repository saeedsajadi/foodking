@props(['product'])
@php
    $image = $product->imageUrl('card') ?? $product->imageUrl() ?? asset('placeholder.svg');
    $hover = $product->hoverImageUrl('card') ?? $product->hoverImageUrl() ?? $image;
@endphp
<article {{ $attributes->class(['group product-card relative overflow-hidden rounded-sm border border-line bg-paper shadow-sm']) }} data-product-card data-category="{{ $product->category->slug }}" data-featured="{{ $product->is_featured ? 'true' : 'false' }}">
    <a href="{{ $product->url() }}" class="relative block aspect-4/3 overflow-hidden bg-paper-soft" aria-label="View {{ $product->name }}">
        <img src="{{ $image }}" alt="{{ $product->image_alt ?: $product->name }}" class="product-main-image absolute inset-0 h-full w-full object-cover" loading="lazy">
        <img src="{{ $hover }}" alt="{{ $product->hover_image_alt ?: $product->name }}" class="product-hover-image absolute inset-0 h-full w-full object-cover" loading="lazy">
        <span class="pointer-events-none absolute inset-0 bg-linear-to-t from-ink/60 via-transparent to-transparent"></span>
        <span class="absolute left-3 top-3 rounded-full border border-cream/30 bg-ink/50 px-3 py-1 text-[0.6rem] font-medium uppercase tracking-[0.18em] text-cream backdrop-blur">{{ $product->category->name }}</span>
        <div class="absolute inset-x-0 bottom-0 border-t border-cream/15 bg-ink/45 px-3 py-2.5 backdrop-blur-md">
            <h3 class="font-display text-base font-semibold leading-snug text-cream">{{ $product->name }}</h3>
        </div>
    </a>
</article>
