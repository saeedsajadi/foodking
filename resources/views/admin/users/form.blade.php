@extends('layouts.admin')

@section('title', $user->exists ? 'Edit user' : 'Add user')
@section('content')
    @php $roleOptions = collect($roles)->mapWithKeys(fn ($role) => [$role->value => $role->label()])->all(); @endphp
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-xl space-y-5 rounded-lg border border-line bg-paper p-5">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <x-admin.field name="name" label="Name" :value="$user->name" required />
        <x-admin.field name="email" label="Email" type="email" :value="$user->email" required />
        <x-admin.select name="role" label="Role" :options="$roleOptions" :selected="$user->role?->value ?? 'editor'" required />
        <x-admin.checkbox name="is_active" label="Active" :checked="$user->exists ? $user->is_active : true" />
        @if(! $user->exists)
            <x-admin.field name="password" label="Temporary password" type="password" required help="At least 12 characters with mixed case, numbers, and symbols." />
            <x-admin.field name="password_confirmation" label="Confirm temporary password" type="password" required />
            <p class="text-xs text-charcoal-soft">The user must change this password on first login. Email is not used to send it.</p>
        @endif
        <div class="flex gap-3">
            <button class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">{{ $user->exists ? 'Save user' : 'Create user' }}</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-full border border-line px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em]">Back</a>
        </div>
    </form>
    @if($user->exists && ! $user->is(auth()->user()))
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')" class="mt-4">@csrf @method('DELETE')<button class="text-xs font-semibold uppercase tracking-[0.12em] text-red-700">Delete user</button></form>
    @endif
@endsection
