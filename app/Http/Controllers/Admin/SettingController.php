<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteSetting;
use App\Services\ImageService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['settings' => SiteSetting::current()->load('media')]);
    }

    public function update(Request $request, ImageService $images)
    {
        $this->authorize('manage-settings');

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:40'],
            'tagline' => ['required', 'string', 'max:120'],
            'logo_alt' => ['required', 'string', 'max:160'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_phone_href' => ['nullable', 'string', 'max:60'],
            'contact_hours' => ['nullable', 'string', 'max:120'],
            'header_cta_label' => ['nullable', 'string', 'max:60'],
            'header_cta_href' => ['nullable', 'string', 'max:2048'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'seo_keywords' => ['nullable', 'string', 'max:1000'],
            'og_title' => ['nullable', 'string', 'max:190'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ]);

        $settings = SiteSetting::current();
        $keywords = $data['seo_keywords'] ?? '';
        $data['seo_keywords'] = array_values(array_filter(array_map('trim', explode(',', $keywords))));
        unset($data['logo'], $data['og_image'], $data['favicon']);

        $settings->fill($data)->save();

        foreach (['logo' => 'logo', 'og_image' => 'og_image', 'favicon' => 'favicon'] as $input => $collection) {
            if ($request->hasFile($input)) {
                foreach ($settings->mediaFor($collection) as $media) {
                    $images->delete($media);
                }
                $media = $images->storeUpload($request->file($input), $collection, $input === 'logo' ? $settings->logo_alt : null);
                $settings->media()->save($media);
            }
        }

        AuditLog::record('updated', $settings, 'Updated site settings');

        return back()->with('status', 'Settings saved.');
    }
}
