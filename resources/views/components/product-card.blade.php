@props(['product'])
@php
    $image = $product->imageUrl('card') ?? $product->imageUrl() ?? asset('placeholder.svg');
    $hover = $product->hoverImageUrl('card') ?? $product->hoverImageUrl() ?? $image;
@endphp
<article {{ $attributes->class(['group product-card relative overflow-hidden rounded-sm border border-line bg-ink shadow-sm']) }} data-product-card data-category="{{ $product->category->slug }}" data-featured="{{ $product->is_featured ? 'true' : 'false' }}">
    <a href="{{ $product->url() }}" class="block" aria-label="View {{ $product->name }}">
        <div class="relative aspect-square overflow-hidden bg-white">
            <img src="{{ $image }}" alt="{{ $product->image_alt ?: $product->name }}" class="product-main-image absolute inset-0 m-auto h-4/5 w-4/5 object-contain" loading="lazy">
            <img src="{{ $hover }}" alt="{{ $product->hover_image_alt ?: $product->name }}" class="product-hover-image absolute inset-0 m-auto h-4/5 w-4/5 object-contain" loading="lazy">
        </div>
        <div class="border-t border-cream/10 bg-ink px-3 py-3.5 text-center">
            <h3 class="truncate font-display text-[0.95rem] font-semibold leading-snug text-cream transition-colors duration-300 group-hover:text-gold">{{ $product->name }}</h3>
        </div>
    </a>
</article>
