@extends('layouts.admin')

@section('title', 'Footer')
@section('content')
    <form method="POST" action="{{ route('admin.footer.update') }}" class="space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @method('PUT')
        <x-admin.textarea name="about" label="About text" :value="$footer->about" :rows="4" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="explore_heading" label="Links heading" :value="$footer->explore_heading" required />
            <x-admin.field name="contact_heading" label="Contact heading" :value="$footer->contact_heading" required />
        </div>
        <x-admin.field name="copyright_text" label="Copyright" :value="$footer->copyright_text" required help="Use {year} for the current year." />
        <p class="text-xs text-charcoal-soft">Contact email, phone, and hours are edited in <a href="{{ route('admin.settings.edit') }}" class="text-gold">Settings → Contact</a>.</p>
        <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save footer</button>
    </form>
@endsection
