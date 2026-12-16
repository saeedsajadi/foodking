@props(['name', 'label', 'value' => null, 'options' => [], 'placeholder' => 'Inherit', 'help' => null])

@php
    $oldKey = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = (string) old($oldKey, $value ?? '');
    $id = 'font-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $grouped = collect($options)->groupBy(fn (array $font) => $font['group'] ?? 'Fonts', true);
    $selectedFamily = $options[$current]['family'] ?? null;
@endphp

<div class="rounded-md border border-line bg-white px-3 py-2.5">
    <label for="{{ $id }}" class="block text-sm text-charcoal">{{ $label }}</label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        data-font-select="{{ $name }}"
        class="mt-2 w-full rounded border border-line bg-paper px-2 py-2 text-sm text-charcoal outline-none transition-colors focus:border-gold"
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($grouped as $group => $groupFonts)
            <optgroup label="{{ $group }}">
                @foreach($groupFonts as $key => $font)
                    <option value="{{ $key }}" @selected($current === (string) $key) style="font-family: {{ $font['family'] }}">{{ $font['label'] }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <p data-font-sample="{{ $name }}" class="mt-2 truncate text-base text-charcoal" @if($selectedFamily) style="font-family: {{ $selectedFamily }}" @endif>The quick brown fox</p>
    @if($help)
        <p class="mt-1 text-[0.65rem] text-charcoal-soft/70">{{ $help }}</p>
    @endif
    @error($oldKey)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
</div>
