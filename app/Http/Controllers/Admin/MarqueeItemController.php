<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MovesSortOrder;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarqueeItem;
use Illuminate\Http\Request;

class MarqueeItemController extends Controller
{
    use MovesSortOrder;

    public function create()
    {
        return view('admin.marquee.item-form', ['item' => new MarqueeItem]);
    }

    public function store(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate(['label' => ['required', 'string', 'max:80']]);
        $item = MarqueeItem::query()->create([
            'label' => $data['label'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $this->nextSortOrder(MarqueeItem::class),
        ]);
        AuditLog::record('created', $item, 'Created marquee item');

        return redirect()->route('admin.marquee.edit')->with('status', 'Marquee item added.');
    }

    public function edit(MarqueeItem $item)
    {
        return view('admin.marquee.item-form', ['item' => $item]);
    }

    public function update(Request $request, MarqueeItem $item)
    {
        $this->authorize('manage-content');
        $data = $request->validate(['label' => ['required', 'string', 'max:80']]);
        $item->update(['label' => $data['label'], 'is_active' => $request->boolean('is_active')]);
        AuditLog::record('updated', $item, 'Updated marquee item');

        return redirect()->route('admin.marquee.edit')->with('status', 'Marquee item updated.');
    }

    public function destroy(MarqueeItem $item)
    {
        $this->authorize('manage-content');
        $item->delete();
        AuditLog::record('deleted', $item, 'Deleted marquee item');

        return redirect()->route('admin.marquee.edit')->with('status', 'Marquee item deleted.');
    }

    public function move(Request $request, MarqueeItem $item)
    {
        $this->authorize('manage-content');
        $this->moveRecord($item, $request->route('direction', 'up'));

        return redirect()->route('admin.marquee.edit')->with('status', 'Marquee order updated.');
    }
}
