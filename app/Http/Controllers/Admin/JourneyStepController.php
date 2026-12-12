<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MovesSortOrder;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\JourneyStep;
use App\Services\ImageService;
use Illuminate\Http\Request;

class JourneyStepController extends Controller
{
    use MovesSortOrder;

    public function create()
    {
        return view('admin.journey.step-form', ['step' => new JourneyStep]);
    }

    public function store(Request $request, ImageService $images)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'number' => ['required', 'string', 'max:8'],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
            'image_alt' => ['required', 'string', 'max:160'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
        ]);

        $step = JourneyStep::query()->create([
            'number' => $data['number'],
            'title' => $data['title'],
            'body' => $data['body'],
            'image_alt' => $data['image_alt'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $this->nextSortOrder(JourneyStep::class),
        ]);
        $step->media()->save($images->storeUpload($request->file('image'), 'image', $step->image_alt));
        AuditLog::record('created', $step, 'Created journey step');

        return redirect()->route('admin.journey.edit')->with('status', 'Step added.');
    }

    public function edit(JourneyStep $step)
    {
        return view('admin.journey.step-form', ['step' => $step->load('media')]);
    }

    public function update(Request $request, JourneyStep $step, ImageService $images)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'number' => ['required', 'string', 'max:8'],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
            'image_alt' => ['required', 'string', 'max:160'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
        ]);

        $step->update([
            'number' => $data['number'],
            'title' => $data['title'],
            'body' => $data['body'],
            'image_alt' => $data['image_alt'],
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('image')) {
            foreach ($step->mediaFor('image') as $media) {
                $images->delete($media);
            }
            $step->media()->save($images->storeUpload($request->file('image'), 'image', $step->image_alt));
        }

        AuditLog::record('updated', $step, 'Updated journey step');

        return redirect()->route('admin.journey.edit')->with('status', 'Step updated.');
    }

    public function destroy(JourneyStep $step, ImageService $images)
    {
        $this->authorize('manage-content');
        foreach ($step->media as $media) {
            $images->delete($media);
        }
        $step->delete();
        AuditLog::record('deleted', $step, 'Deleted journey step');

        return redirect()->route('admin.journey.edit')->with('status', 'Step deleted.');
    }

    public function move(Request $request, JourneyStep $step)
    {
        $this->authorize('manage-content');
        $this->moveRecord($step, $request->route('direction', 'up'));

        return redirect()->route('admin.journey.edit')->with('status', 'Step order updated.');
    }
}
