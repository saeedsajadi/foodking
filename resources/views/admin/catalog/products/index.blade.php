@extends('layouts.admin')

@section('title', 'Products')
@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <label class="text-xs text-charcoal-soft">Search<input name="q" value="{{ request('q') }}" class="ml-2 rounded-md border border-line bg-white px-3 py-2 text-sm" placeholder="Name, slug, QR…"></label>
            <select name="status" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="category" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="qr" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="">QR: any</option>
                <option value="missing" @selected(request('qr') === 'missing')>Missing QR</option>
            </select>
            <button class="rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Add product</a>
    </div>

    <form method="POST" action="{{ route('admin.products.bulk') }}">
        @csrf
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <select name="action" class="rounded-md border border-line bg-white px-3 py-2 text-sm">
                <option value="publish">Publish</option>
                <option value="draft">Draft</option>
                <option value="archive">Archive</option>
                <option value="feature">Feature</option>
                <option value="unfeature">Unfeature</option>
            </select>
            <button class="rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-cream">Apply to selected</button>
        </div>
    <div class="overflow-x-auto rounded-lg border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft">
                <tr>
                    <th class="px-4 py-3"><input type="checkbox" aria-label="Select all products" onchange="document.querySelectorAll('.product-select').forEach((checkbox) => { checkbox.checked = this.checked; })" class="h-4 w-4 rounded border-line"></th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3">QR</th>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $product->id }}" aria-label="Select {{ $product->name }}" class="product-select h-4 w-4 rounded border-line"></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->imageUrl('thumb') ?? asset('placeholder.svg') }}" alt="" class="h-10 w-12 rounded border border-line object-cover">
                                <div><p class="font-medium">{{ $product->name }}</p><p class="text-xs text-charcoal-soft">/products/{{ $product->slug }}</p></div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $product->category->name }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$product->status->value === 'published' ? 'green' : ($product->status->value === 'archived' ? 'red' : 'amber')">{{ $product->status->label() }}</x-admin.badge></td>
                        <td class="px-4 py-3">{{ $product->is_featured ? 'Yes' : '—' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $product->qr_path ?: '—' }}</td>
                        <td class="px-4 py-3">{{ $product->sort_order }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                            @if($product->isPublished())
                                <a href="{{ $product->url() }}" target="_blank" class="rounded border border-line px-3 py-1.5 text-xs">View</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-charcoal-soft">No products match.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </form>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection
