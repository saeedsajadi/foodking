@props(['moveUp', 'moveDown', 'label' => 'Move'])
<div class="flex items-center gap-1">
    <form method="POST" action="{{ $moveUp }}">@csrf<button type="submit" class="rounded border border-line px-2 py-1 text-xs hover:bg-paper-soft" aria-label="{{ $label }} up">&uarr;</button></form>
    <form method="POST" action="{{ $moveDown }}">@csrf<button type="submit" class="rounded border border-line px-2 py-1 text-xs hover:bg-paper-soft" aria-label="{{ $label }} down">&darr;</button></form>
</div>
