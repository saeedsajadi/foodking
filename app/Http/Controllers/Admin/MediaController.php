<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use App\Services\ImageService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::query()->latest()->paginate(40);

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request, ImageService $images)
    {
        $this->authorize('manage-media');
        $data = $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'collection' => ['required', 'string', 'max:40'],
            'alt' => ['nullable', 'string', 'max:160'],
        ]);

        $images->storeUpload($request->file('file'), $data['collection'], $data['alt'] ?? null);
        AuditLog::record('created', null, 'Uploaded media');

        return back()->with('status', 'Media uploaded.');
    }

    public function destroy(Media $media, ImageService $images)
    {
        $this->authorize('manage-media');

        if ($media->mediable_id !== null) {
            return back()->withErrors(['media' => 'This file is attached to a record. Remove it from that record first.']);
        }

        $images->delete($media);
        AuditLog::record('deleted', null, 'Deleted media');

        return back()->with('status', 'Media deleted.');
    }
}
