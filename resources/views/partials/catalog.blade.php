@php
    $productData = $products->map(fn ($product) => [
        'slug' => $product->slug,
        'category' => $product->category->slug,
        'featured' => (bool) $product->is_featured,
    ])->values();
@endphp
<section id="catalog" data-section="catalog" class="mx-auto max-w-[110rem] border-y border-line bg-paper px-5 py-28 sm:px-8 md:py-40">
    <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
        <x-reveal :delay="0.1">
            <div>
                <p class="mb-5 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold">
                    <span class="h-px w-8 bg-gold/60"></span>
                    {{ $catalog->eyebrow }}
                </p>
                <h2 class="max-w-2xl font-display text-4xl font-semibold leading-[1.02] text-charcoal md:text-6xl">
                    <x-masked-heading :text="$catalog->heading" class="block" />
                    <x-masked-heading :text="$catalog->heading_accent" class="block italic text-gold" :delay="0.06" />
                </h2>
            </div>
        </x-reveal>
        <x-reveal :delay="0.1">
            <p class="max-w-sm text-pretty text-sm leading-relaxed text-charcoal-soft">{{ $catalog->body }}</p>
        </x-reveal>
    </div>

    <div x-data="catalogFilter({ products: {{ Illuminate\Support\Js::from($productData) }} })">
        <div class="mt-12 flex flex-wrap gap-2.5">
            <button type="button" @click="setFilter('featured')" :class="active === 'featured' ? 'border-gold bg-gold text-ink' : 'border-line text-charcoal-soft hover:border-charcoal/40 hover:text-charcoal'" class="min-h-10 rounded-full border px-4 py-2 text-xs font-medium uppercase tracking-[0.16em] transition-all duration-300">{{ $catalog->featured_filter_label }}</button>
            @foreach($categories as $category)
                <button type="button" @click="setFilter('{{ $category->slug }}')" :class="active === '{{ $category->slug }}' ? 'border-gold bg-gold text-ink' : 'border-line text-charcoal-soft hover:border-charcoal/40 hover:text-charcoal'" class="min-h-10 rounded-full border px-4 py-2 text-xs font-medium uppercase tracking-[0.16em] transition-all duration-300">{{ $category->name }}</button>
            @endforeach
            <button type="button" @click="setFilter('all')" :class="active === 'all' ? 'border-gold bg-gold text-ink' : 'border-line text-charcoal-soft hover:border-charcoal/40 hover:text-charcoal'" class="min-h-10 rounded-full border px-4 py-2 text-xs font-medium uppercase tracking-[0.16em] transition-all duration-300">{{ $catalog->all_filter_label }}</button>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $product)
                <x-product-card
                    :product="$product"
                    :cta-label="$catalog->product_cta_label"
                    x-show="isVisible('{{ $product->category->slug }}', {{ $product->is_featured ? 'true' : 'false' }})"
                    x-transition.opacity.duration.300ms
                />
            @endforeach
        </div>

        <div x-show="visibleCount === 0" x-cloak class="mt-10 rounded-sm border border-line bg-paper-soft px-6 py-12 text-center text-sm text-charcoal-soft">
            {{ $catalog->empty_state_text ?: 'No products are available in this view yet.' }}
        </div>
    </div>
</section>
