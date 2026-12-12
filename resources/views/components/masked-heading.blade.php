@props(['text' => '', 'delay' => 0, 'class' => ''])
@php
    $words = explode(' ', (string) $text);
    $html = '';
    foreach ($words as $index => $word) {
        $html .= '<span class="mask-line"><span style="--mask-delay: '.($delay + ($index * 0.055)).'s">'.e($word).($index < count($words) - 1 ? '&nbsp;' : '').'</span></span>';
    }
@endphp
<span class="{{ $class }}">{!! $html !!}</span>
