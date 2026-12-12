<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarqueeItem;
use App\Models\MarqueeSetting;
use Illuminate\Http\Request;

class MarqueeController extends Controller
{
    public function edit()
    {
        return view('admin.marquee.edit', [
            'marquee' => MarqueeSetting::current(),
            'items' => MarqueeItem::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'speed_seconds' => ['required', 'integer', 'min:10', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $marquee = MarqueeSetting::current();
        $marquee->update([
            'speed_seconds' => $data['speed_seconds'],
            'is_active' => $request->boolean('is_active'),
        ]);
        AuditLog::record('updated', $marquee, 'Updated marquee settings');

        return back()->with('status', 'Marquee settings saved.');
    }
}
