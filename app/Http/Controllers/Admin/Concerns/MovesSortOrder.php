<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;

trait MovesSortOrder
{
    protected function nextSortOrder(string $modelClass): int
    {
        return (int) $modelClass::query()->max('sort_order') + 1;
    }

    protected function moveRecord(Model $record, string $direction): void
    {
        $items = $record::query()->orderBy('sort_order')->orderBy('id')->get();
        $index = $items->search(fn (Model $item) => $item->is($record));

        if ($index === false) {
            return;
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if (! isset($items[$target])) {
            return;
        }

        $currentOrder = $record->sort_order;
        $targetOrder = $items[$target]->sort_order;

        if ($currentOrder === $targetOrder) {
            foreach ($items as $position => $item) {
                $item->forceFill(['sort_order' => $position + 1])->saveQuietly();
            }
            $items = $record::query()->orderBy('sort_order')->orderBy('id')->get();
            $index = $items->search(fn (Model $item) => $item->is($record));
            $target = $direction === 'up' ? $index - 1 : $index + 1;
            if (! isset($items[$target])) {
                return;
            }
            $currentOrder = $record->fresh()->sort_order;
            $targetOrder = $items[$target]->sort_order;
        }

        $record->forceFill(['sort_order' => $targetOrder])->save();
        $items[$target]->forceFill(['sort_order' => $currentOrder])->save();
    }
}
