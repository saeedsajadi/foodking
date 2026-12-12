@props(['name', 'label', 'checked' => false, 'help' => null])
<label class="flex items-start gap-3 rounded-md border border-line bg-white px-3 py-2.5">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked((bool) old($name, $checked)) class="mt-0.5 h-4 w-4 rounded border-line text-gold focus:ring-gold">
    <span>
        <span class="block text-sm font-medium text-charcoal">{{ $label }}</span>
        @if($help)<span class="block text-xs text-charcoal-soft/70">{{ $help }}</span>@endif
    </span>
</label>
