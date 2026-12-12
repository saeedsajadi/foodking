<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\StorySection;
use App\Services\ImageService;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function edit()
    {
        return view('admin.story', ['story' => StorySection::current()->load('media')]);
    }

    public function update(Request $request, ImageService $images)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:120'],
            'heading_accent' => ['nullable', 'string', 'max:120'],
            'body_primary' => ['nullable', 'string', 'max:4000'],
            'body_secondary' => ['nullable', 'string', 'max:4000'],
            'quote' => ['nullable', 'string', 'max:500'],
            'badge_title' => ['nullable', 'string', 'max:60'],
            'badge_subtitle' => ['nullable', 'string', 'max:80'],
            'image_alt' => ['required', 'string', 'max:160'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
        ]);

        $story = StorySection::current();
        $story->fill($data);
        unset($data['image']);
        $story->save();

        if ($request->hasFile('image')) {
            foreach ($story->mediaFor('image') as $media) {
                $images->delete($media);
            }
            $story->media()->save($images->storeUpload($request->file('image'), 'image', $story->image_alt));
        }

        AuditLog::record('updated', $story, 'Updated story section');

        return back()->with('status', 'Story updated.');
    }
}
