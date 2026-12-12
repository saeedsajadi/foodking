@props(['delay' => 0, 'x' => 0, 'y' => 26, 'scale' => 0.9])
<div {{ $attributes->class(['reveal']) }} style="--reveal-delay: {{ $delay }}s; --reveal-x: {{ $x }}px; --reveal-y: {{ $y }}px; --reveal-scale: {{ $scale }};">
    {{ $slot }}
</div>
