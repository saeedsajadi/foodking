@props(['tone' => 'neutral'])
@php
    $classes = match ($tone) {
        'green' => 'bg-green-50 text-green-700 border-green-200',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
        'red' => 'bg-red-50 text-red-700 border-red-200',
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-paper-soft text-charcoal-soft border-line',
    };
@endphp
<span {{ $attributes->class(['inline-flex rounded-full border px-2.5 py-0.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em]', $classes]) }}>{{ $slot }}</span>
