@extends('layouts.admin')

@section('title', 'Navigation')
@section('content')
    <div class="mb-5 flex justify-end"><a href="{{ route('admin.navigation.create') }}" class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Add link</a></div>
    <div class="overflow-x-auto rounded-lg border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft"><tr><th class="px-4 py-3">Location</th><th class="px-4 py-3">Label</th><th class="px-4 py-3">Href</th><th class="px-4 py-3">Active</th><th class="px-4 py-3">New tab</th><th class="px-4 py-3">Order</th><th class="px-4 py-3"></th></tr></thead>
            <tbody>
                @forelse($links as $link)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3">{{ $link->location->label() }}</td>
                        <td class="px-4 py-3 font-medium">{{ $link->label }}</td>
                        <td class="px-4 py-3 text-xs text-charcoal-soft">{{ $link->href }}</td>
                        <td class="px-4 py-3">{{ $link->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">{{ $link->open_in_new_tab ? 'Yes' : '—' }}</td>
                        <td class="px-4 py-3">{{ $link->sort_order }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.sort-buttons :move-up="route('admin.navigation.move', [$link, 'up'])" :move-down="route('admin.navigation.move', [$link, 'down'])" />
                            <a href="{{ route('admin.navigation.edit', $link) }}" class="rounded border border-line px-3 py-1.5 text-xs">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-charcoal-soft">No links yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $links->links() }}</div>
@endsection
