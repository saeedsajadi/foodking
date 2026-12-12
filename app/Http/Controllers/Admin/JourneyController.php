<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\JourneySetting;
use App\Models\JourneyStep;
use Illuminate\Http\Request;

class JourneyController extends Controller
{
    public function edit()
    {
        return view('admin.journey.edit', [
            'journey' => JourneySetting::current(),
            'steps' => JourneyStep::query()->with('media')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);
        $journey = JourneySetting::current();
        $journey->update($data);
        AuditLog::record('updated', $journey, 'Updated journey settings');

        return back()->with('status', 'Journey settings saved.');
    }
}
