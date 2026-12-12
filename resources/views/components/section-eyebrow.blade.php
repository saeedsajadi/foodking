@props(['text'])
<p {{ $attributes->class(['mb-6 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold']) }}>
    <span class="h-px w-8 bg-gold/60"></span>
    {{ $text }}
</p>
