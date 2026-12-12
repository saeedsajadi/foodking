@extends('layouts.admin')

@section('title', 'Users')
@section('content')
    <div class="mb-5 flex justify-end"><a href="{{ route('admin.users.create') }}" class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Add user</a></div>
    <div class="overflow-x-auto rounded-lg border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Active</th><th class="px-4 py-3">Last login</th><th class="px-4 py-3"></th></tr></thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-charcoal-soft">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->role?->label() }}</td>
                        <td class="px-4 py-3">{{ $user->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3 text-xs text-charcoal-soft">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" onsubmit="return confirm('Generate a new temporary password?')" class="inline">@csrf<button class="rounded border border-line px-3 py-1.5 text-xs">Reset password</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
