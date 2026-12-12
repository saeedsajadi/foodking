<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CatalogSetting;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function edit()
    {
        return view('admin.catalog.edit', ['catalog' => CatalogSetting::current()]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:120'],
            'heading_accent' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:2000'],
            'featured_filter_label' => ['required', 'string', 'max:40'],
            'all_filter_label' => ['required', 'string', 'max:40'],
            'product_cta_label' => ['required', 'string', 'max:40'],
            'empty_state_text' => ['nullable', 'string', 'max:190'],
        ]);

        $catalog = CatalogSetting::current();
        $catalog->update($data);
        AuditLog::record('updated', $catalog, 'Updated catalog settings');

        return back()->with('status', 'Catalog copy saved.');
    }
}
