@extends('layouts.admin')

@section('title', $item->exists ? 'Edit marquee item' : 'Add marquee item')
@section('content')
    <form method="POST" action="{{ $item->exists ? route('admin.marquee.items.update', $item) : route('admin.marquee.items.store') }}" class="max-w-xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($item->exists) @method('PUT') @endif
        <x-admin.field name="label" label="Label" :value="$item->label" required />
        <x-admin.checkbox name="is_active" label="Active" :checked="$item->exists ? $item->is_active : true" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $item->exists ? 'Save item' : 'Add item' }}</button>
            <a href="{{ route('admin.marquee.edit') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Cancel</a>
        </div>
    </form>
@endsection
