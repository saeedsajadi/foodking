@extends('layouts.admin')

@section('title', 'Change password')
@section('content')
    <div class="max-w-xl rounded-lg border border-line bg-paper p-6">
        <p class="text-sm text-charcoal-soft">Choose a strong password with at least 12 characters, mixed case, numbers, and symbols.</p>
        <form method="POST" action="{{ route('admin.password.update') }}" class="mt-6 grid gap-4">
            @csrf
            @method('PUT')
            <label class="block">
                <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">Current password</span>
                <input type="password" name="current_password" required autocomplete="current-password" class="w-full rounded-md border border-line bg-white px-3 py-2.5 text-sm outline-none focus:border-gold">
                @error('current_password')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
            </label>
            <x-admin.field name="password" label="New password" type="password" required autocomplete="new-password" />
            <x-admin.field name="password_confirmation" label="Confirm new password" type="password" required autocomplete="new-password" />
            <button type="submit" class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Update password</button>
        </form>
    </div>
@endsection
