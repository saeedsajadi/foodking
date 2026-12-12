@extends('layouts.admin')

@section('title', 'Categories')
@section('content')
    <div class="mb-5 flex items-center justify-between">
        <a href="{{ route('admin.catalog.edit') }}" class="text-xs font-semibold uppercase tracking-[0.12em] text-charcoal-soft hover:text-gold">Catalog copy</a>
        <a href="{{ route('admin.categories.create') }}" class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Add category</a>
    </div>
    <div class="overflow-x-auto rounded-lg border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">Products</th><th class="px-4 py-3">Active</th><th class="px-4 py-3">Order</th><th class="px-4 py-3"></th></tr></thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-charcoal-soft">{{ $category->slug }}</td>
                        <td class="px-4 py-3">{{ $category->products_count }}</td>
                        <td class="px-4 py-3">{{ $category->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">{{ $category->sort_order }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.categories.edit', $category) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-charcoal-soft">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
