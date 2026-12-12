@props(['name', 'label', 'current' => null, 'altName' => null, 'altValue' => null, 'help' => null, 'required' => false])
<div class="rounded-md border border-line bg-white p-4" x-data="imageUpload">
    <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">{{ $label }}@if($required) <span class="text-burgundy">*</span>@endif</span>
    @if($current)
        <div class="mb-3 flex items-center gap-4">
            <img src="{{ $current }}" alt="" class="h-20 w-20 rounded-md border border-line object-cover">
            <span class="text-xs text-charcoal-soft">Current image</span>
        </div>
    @endif
    <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,image/avif" @if($required && ! $current) required @endif @change="pick($event)" class="block w-full text-sm text-charcoal-soft file:mr-4 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-cream">
    <div x-show="preview" x-cloak class="mt-3 flex items-center gap-4">
        <img :src="preview" alt="" class="h-20 w-20 rounded-md border border-line object-cover">
        <span class="text-xs text-charcoal-soft" x-text="fileName"></span>
    </div>
    @if($help)<span class="mt-2 block text-xs text-charcoal-soft/70">{{ $help }}</span>@endif
    @error($name)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
    @if($altName)
        <div class="mt-4">
            <x-admin.field :name="$altName" label="Alt text" :value="$altValue" :required="$required" help="Describe the image for accessibility and SEO." />
        </div>
    @endif
</div>
