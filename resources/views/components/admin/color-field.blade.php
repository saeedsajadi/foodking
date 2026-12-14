@props(['name', 'label', 'value' => null, 'default' => null, 'hex' => '#000000', 'help' => null])

@php
    $oldKey = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = (string) old($oldKey, $value ?? '');
    $id = 'color-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $picker = preg_match('/^#[0-9a-fA-F]{6}$/', $current) === 1 ? $current : $hex;
@endphp

<div class="rounded-md border border-line bg-white px-3 py-2.5">
    <div class="flex items-center gap-2">
        <input
            type="color"
            value="{{ $picker }}"
            data-color-picker="{{ $name }}"
            data-default-hex="{{ $hex }}"
            aria-label="{{ $label }} color picker"
            class="h-9 w-9 shrink-0 cursor-pointer rounded border border-line bg-white p-0.5"
        >
        <label for="{{ $id }}" class="min-w-0 flex-1 text-sm text-charcoal">{{ $label }}</label>
        <button type="button" data-color-clear="{{ $name }}" class="rounded px-1.5 py-1 text-xs text-charcoal-soft transition-colors hover:text-burgundy" title="Clear override and inherit" aria-label="Clear {{ $label }} override">&times;</button>
    </div>
    <input
        id="{{ $id }}"
        type="text"
        name="{{ $name }}"
        value="{{ $current }}"
        placeholder="{{ $default }}"
        data-color-text="{{ $name }}"
        data-default-hex="{{ $hex }}"
        autocomplete="off"
        spellcheck="false"
        class="mt-2 w-full rounded border border-line bg-paper px-2 py-1 font-mono text-[0.7rem] text-charcoal outline-none transition-colors focus:border-gold"
    >
    @if($help)
        <p class="mt-1 text-[0.65rem] text-charcoal-soft/70">{{ $help }}</p>
    @endif
    @error($oldKey)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
</div>
