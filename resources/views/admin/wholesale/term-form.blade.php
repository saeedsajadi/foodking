@extends('layouts.admin')

@section('title', $term->exists ? 'Edit trade term' : 'Add trade term')
@section('content')
    <form method="POST" action="{{ $term->exists ? route('admin.trade-terms.update', $term) : route('admin.trade-terms.store') }}" class="max-w-xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($term->exists) @method('PUT') @endif
        <x-admin.field name="label" label="Label" :value="$term->label" required />
        <x-admin.field name="value" label="Value" :value="$term->value" required />
        <x-admin.checkbox name="is_active" label="Active" :checked="$term->exists ? $term->is_active : true" />
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $term->exists ? 'Save term' : 'Add term' }}</button>
            <a href="{{ route('admin.wholesale.edit') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Back</a>
        </div>
    </form>
@endsection
