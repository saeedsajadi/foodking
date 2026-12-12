@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'Add category')
@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="max-w-xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($category->exists) @method('PUT') @endif
        <x-admin.field name="name" label="Name" :value="$category->name" required />
        <x-admin.field name="slug" label="Slug" :value="$category->slug" help="Leave blank to generate from the name." />
        <x-admin.field name="sort_order" label="Sort order" type="number" :value="$category->sort_order ?? 0" help="Lower numbers appear first." />
        <x-admin.checkbox name="is_active" label="Active" :checked="$category->exists ? $category->is_active : true" help="Inactive categories disappear from the public filters." />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $category->exists ? 'Save category' : 'Create category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Back</a>
        </div>
    </form>
    @if($category->exists)
        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')" class="mt-4">@csrf @method('DELETE')<button class="text-xs font-semibold uppercase tracking-[0.12em] text-red-700">Delete category</button></form>
    @endif
@endsection
