@props(['name', 'label', 'value' => null, 'required' => false, 'help' => null, 'rows' => 4, 'placeholder' => null])
<label class="block">
    <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">{{ $label }}@if($required) <span class="text-burgundy">*</span>@endif</span>
    <textarea name="{{ $name }}" rows="{{ $rows }}" @if($required) required @endif placeholder="{{ $placeholder }}" class="w-full rounded-md border bg-white px-3 py-2.5 text-sm text-charcoal outline-none transition-colors focus:border-gold @error($name) border-red-500 @else border-line @enderror">{{ old($name, $value) }}</textarea>
    @if($help)<span class="mt-1 block text-xs text-charcoal-soft/70">{{ $help }}</span>@endif
    @error($name)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
</label>
