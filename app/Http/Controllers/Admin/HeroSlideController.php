<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MovesSortOrder;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HeroSlide;
use App\Services\ImageService;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    use MovesSortOrder;

    public function create()
    {
        return view('admin.hero.slide-form', ['slide' => new HeroSlide]);
    }

    public function store(Request $request, ImageService $images)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'alt' => ['required', 'string', 'max:160'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slide = HeroSlide::query()->create([
            'alt' => $data['alt'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $this->nextSortOrder(HeroSlide::class),
        ]);

        $slide->media()->save($images->storeUpload($request->file('image'), 'image', $slide->alt));
        AuditLog::record('created', $slide, 'Created hero slide');

        return redirect()->route('admin.hero.edit')->with('status', 'Slide added.');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.hero.slide-form', ['slide' => $slide->load('media')]);
    }

    public function update(Request $request, HeroSlide $slide, ImageService $images)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'alt' => ['required', 'string', 'max:160'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slide->update([
            'alt' => $data['alt'],
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('image')) {
            foreach ($slide->mediaFor('image') as $media) {
                $images->delete($media);
            }
            $slide->media()->save($images->storeUpload($request->file('image'), 'image', $slide->alt));
        }

        AuditLog::record('updated', $slide, 'Updated hero slide');

        return redirect()->route('admin.hero.edit')->with('status', 'Slide updated.');
    }

    public function destroy(HeroSlide $slide, ImageService $images)
    {
        $this->authorize('manage-content');
        foreach ($slide->media as $media) {
            $images->delete($media);
        }
        $slide->delete();
        AuditLog::record('deleted', $slide, 'Deleted hero slide');

        return redirect()->route('admin.hero.edit')->with('status', 'Slide deleted.');
    }

    public function move(Request $request, HeroSlide $slide)
    {
        $this->authorize('manage-content');
        $this->moveRecord($slide, $request->route('direction', 'up'));

        return redirect()->route('admin.hero.edit')->with('status', 'Slide order updated.');
    }
}
