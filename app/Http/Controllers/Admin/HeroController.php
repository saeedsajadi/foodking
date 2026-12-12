<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HeroSetting;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function edit()
    {
        return view('admin.hero.edit', [
            'hero' => HeroSetting::current(),
            'slides' => HeroSlide::query()->with('media')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'autoplay_seconds' => ['required', 'integer', 'min:0', 'max:15'],
            'scroll_label' => ['required', 'string', 'max:40'],
        ]);

        $hero = HeroSetting::current();
        $hero->update($data);
        AuditLog::record('updated', $hero, 'Updated hero settings');

        return back()->with('status', 'Hero settings saved.');
    }
}
