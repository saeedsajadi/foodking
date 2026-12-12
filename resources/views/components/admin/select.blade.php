@props(['name', 'label', 'options' => [], 'selected' => null, 'required' => false, 'help' => null, 'placeholder' => null])
<label class="block">
    <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">{{ $label }}@if($required) <span class="text-burgundy">*</span>@endif</span>
    <select name="{{ $name }}" @if($required) required @endif class="w-full rounded-md border bg-white px-3 py-2.5 text-sm text-charcoal outline-none transition-colors focus:border-gold @error($name) border-red-500 @else border-line @enderror">
        @if($placeholder)<option value="">{{ $placeholder }}</option>@endif
        @foreach($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) old($name, $selected) === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if($help)<span class="mt-1 block text-xs text-charcoal-soft/70">{{ $help }}</span>@endif
    @error($name)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
</label>
