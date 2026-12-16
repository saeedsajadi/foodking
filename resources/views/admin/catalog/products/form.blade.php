@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('content')
    @php
        $qrInitial = old('qr_path', $product->qr_path ?? '');
        $statusOptions = collect($statuses)->mapWithKeys(fn ($status) => [$status->value => $status->label()])->all();
        $categoryOptions = $categories->pluck('name', 'id')->all();
    @endphp
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-[1.3fr_1fr]">
            <div class="space-y-5 rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-xl font-semibold">Product content</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field name="name" label="Name" :value="$product->name" required />
                    <x-admin.field name="slug" label="Slug" :value="$product->slug" help="Leave blank to generate from the name. Used in /products/{slug}." />
                </div>
                <x-admin.select name="category_id" label="Category" :options="$categoryOptions" :selected="$product->category_id" required />
                <x-admin.textarea name="description" label="Short description" :value="$product->description" :rows="3" required help="Used on product pages and as the meta-description fallback." />
                <x-admin.textarea name="long_description" label="Product page description" :value="$product->long_description" :rows="7" help="Optional long copy. Separate paragraphs with a blank line." />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field name="origin" label="Origin" :value="$product->origin" />
                    <x-admin.field name="packaging" label="Packaging" :value="$product->packaging" />
                    <x-admin.field name="moq" label="MOQ" :value="$product->moq" />
                    <x-admin.field name="info" label="Extra detail" :value="$product->info" />
                </div>
            </div>

            <div class="space-y-5">
                <div class="space-y-4 rounded-lg border border-line bg-paper p-5">
                    <h2 class="font-display text-xl font-semibold">Visibility</h2>
                    <x-admin.select name="status" label="Status" :options="$statusOptions" :selected="$product->status?->value ?? 'draft'" required />
                    <x-admin.field name="sort_order" label="Sort order" type="number" :value="$product->sort_order ?? 0" help="Lower numbers appear first. New products go last by default." />
                    <x-admin.checkbox name="is_featured" label="Featured product" :checked="$product->is_featured" help="Shown in the default Featured view." />
                    @if($product->exists)
                        <p class="text-xs text-charcoal-soft">Order: {{ $product->sort_order }}. Change order by editing the other products; new products go last.</p>
                    @endif
                </div>

                <div class="space-y-4 rounded-lg border border-line bg-paper p-5">
                    <h2 class="font-display text-xl font-semibold">QR scan address</h2>
                    <div x-data="{ qr: @js($qrInitial), base: @js(url('/')), copied: false }">
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">Address printed in the QR code</span>
                            <div class="flex gap-2">
                                <input name="qr_path" x-model="qr" value="{{ $qrInitial }}" placeholder="/q/yourcode" class="w-full rounded-md border border-line bg-white px-3 py-2.5 text-sm outline-none focus:border-gold">
                                <button type="button" @click="qr = '/q/' + Math.random().toString(36).slice(2, 10)" class="whitespace-nowrap rounded-md border border-line px-3 py-2 text-xs">Suggest</button>
                            </div>
                            @error('qr_path')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                        <p class="mt-2 break-all text-xs text-charcoal-soft" x-show="qr">Resolved URL: <span x-text="base + qr" class="text-gold"></span></p>
                        <div class="mt-2 flex gap-2">
                            <button type="button" class="rounded border border-line px-2 py-1 text-[0.65rem] uppercase tracking-[0.1em]" @click="navigator.clipboard.writeText(base + qr); copied = true; setTimeout(() => copied = false, 1500)">Copy URL</button>
                            <span x-show="copied" x-cloak class="text-[0.65rem] text-green-700">Copied</span>
                        </div>
                        <p class="mt-2 text-xs text-charcoal-soft/70">Visiting this path 301-redirects to this product. The host must point to this site. A bare domain cannot identify a product. Leave empty if the printed code already points to /products/{slug}.</p>
                    </div>
                </div>

                <div class="space-y-4 rounded-lg border border-line bg-paper p-5">
                    <h2 class="font-display text-xl font-semibold">SEO</h2>
                    <x-admin.field name="meta_title" label="Meta title" :value="$product->meta_title" help="Fallback: name — category, site name." />
                    <x-admin.textarea name="meta_description" label="Meta description" :value="$product->meta_description" :rows="3" help="Fallback: short description (155 chars)." />
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <x-admin.image-upload name="image" label="Main image" :current="$product->mediaUrl('image', 'thumb')" alt-name="image_alt" :alt-value="$product->image_alt" :required="! $product->exists" />
            <x-admin.image-upload name="hover_image" label="Hover image" :current="$product->mediaUrl('hover_image', 'thumb')" alt-name="hover_image_alt" :alt-value="$product->hover_image_alt" help="Optional; falls back to the name as alt." />
            <div class="rounded-md border border-line bg-white p-4">
                <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">Gallery</span>
                <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp,image/avif" class="block w-full text-sm text-charcoal-soft file:mr-4 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-cream">
                <input name="gallery_alt" value="{{ old('gallery_alt') }}" placeholder="Alt text prefix for new gallery images" class="mt-3 w-full rounded-md border border-line px-3 py-2 text-sm">
                @error('gallery.*')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
            </div>
        </div>

        @if($product->exists && $product->gallery()->isNotEmpty())
            <div class="rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-xl font-semibold">Existing gallery</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach($product->gallery() as $media)
                        <div class="rounded-md border border-line p-3">
                            <img src="{{ $media->url('thumb') }}" alt="" class="h-32 w-full rounded object-cover">
                            <input name="gallery_alt_existing[{{ $media->id }}]" value="{{ old('gallery_alt_existing.'.$media->id, $media->alt) }}" class="mt-2 w-full rounded border border-line px-2 py-1.5 text-xs" placeholder="Alt text">
                            <label class="mt-2 flex items-center gap-2 text-xs text-red-700"><input type="checkbox" name="delete_media[]" value="{{ $media->id }}" class="h-4 w-4 rounded border-line"> Delete</label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $product->exists ? 'Save product' : 'Create product' }}</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Back</a>
            @if($product->exists && $product->isPublished())
                <a href="{{ $product->url() }}" target="_blank" class="text-xs font-semibold uppercase tracking-[0.12em] text-gold">View product page &nearr;</a>
            @endif
        </div>
    </form>
    @if($product->exists)
        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product? Printed QR codes will redirect to the catalog.')" class="mt-4">@csrf @method('DELETE')<button class="rounded-full border border-red-200 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-red-700">Delete product</button></form>
    @endif
@endsection
