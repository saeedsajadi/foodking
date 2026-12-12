@extends('layouts.admin')

@section('title', 'Dashboard')
@section('content')
    <p class="mb-5 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Email notifications are disabled in v1 — monitor the Messages inbox for new enquiries.</p>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['New messages', $stats['new_messages'], 'text-gold'],
            ['Unread messages', $stats['unread_messages'], 'text-burgundy'],
            ['Published products', $stats['published_products'], 'text-green-700'],
            ['Draft products', $stats['draft_products'], 'text-charcoal'],
        ] as [$label, $value, $tone])
            <div class="rounded-lg border border-line bg-paper p-5">
                <p class="text-xs uppercase tracking-[0.16em] text-charcoal-soft">{{ $label }}</p>
                <p class="mt-2 font-display text-3xl font-semibold {{ $tone }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.3fr_1fr]">
        <div class="rounded-lg border border-line bg-paper">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-display text-lg font-semibold">Recent messages</h2>
                @can('manage-messages')<a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold uppercase tracking-[0.12em] text-gold">View all</a>@endcan
            </div>
            @forelse($recentMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center justify-between gap-4 border-b border-line px-5 py-3 text-sm last:border-0 hover:bg-paper-soft">
                    <div>
                        <p class="font-medium text-charcoal">{{ $message->full_name }} @if($message->isUnread())<span class="ml-2 inline-block h-2 w-2 rounded-full bg-burgundy"></span>@endif</p>
                        <p class="text-xs text-charcoal-soft">{{ $message->company }} · {{ $message->product_interest }}</p>
                    </div>
                    <div class="text-right text-xs text-charcoal-soft">
                        <p>{{ $message->created_at?->format('M j, H:i') }}</p>
                        <p class="uppercase tracking-[0.1em]">{{ $message->status?->label() }}</p>
                    </div>
                </a>
            @empty
                <p class="px-5 py-8 text-sm text-charcoal-soft">No messages yet.</p>
            @endforelse
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-lg font-semibold">Content health</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center justify-between gap-4"><span class="text-charcoal-soft">Products without a long description</span><span class="font-semibold">{{ $health['products_without_long_description'] }}</span></li>
                    <li class="flex items-center justify-between gap-4"><span class="text-charcoal-soft">Products without SEO title</span><span class="font-semibold">{{ $health['products_without_seo'] }}</span></li>
                    <li class="flex items-center justify-between gap-4"><span class="text-charcoal-soft">Products without a QR address</span><span class="font-semibold">{{ $health['products_without_qr'] }}</span></li>
                    <li class="flex items-center justify-between gap-4"><span class="text-charcoal-soft">Unread messages</span><span class="font-semibold">{{ $health['unread_messages'] }}</span></li>
                </ul>
                @can('manage-content')<a href="{{ route('admin.products.index', ['qr' => 'missing']) }}" class="mt-4 inline-block text-xs font-semibold uppercase tracking-[0.12em] text-gold">Review products</a>@endcan
            </div>

            <div class="rounded-lg border border-line bg-paper p-5">
                <h2 class="font-display text-lg font-semibold">Recent activity</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse($recentAudit as $log)
                        <li>
                            <p class="text-charcoal">{{ $log->description }}</p>
                            <p class="text-xs text-charcoal-soft">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</p>
                        </li>
                    @empty
                        <li class="text-charcoal-soft">No activity yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
