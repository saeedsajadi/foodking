<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function edit()
    {
        return view('admin.footer', ['footer' => FooterSetting::current()]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'about' => ['nullable', 'string', 'max:4000'],
            'explore_heading' => ['required', 'string', 'max:60'],
            'contact_heading' => ['required', 'string', 'max:60'],
            'copyright_text' => ['required', 'string', 'max:190'],
        ]);

        $footer = FooterSetting::current();
        $footer->update($data);
        AuditLog::record('updated', $footer, 'Updated footer settings');

        return back()->with('status', 'Footer saved.');
    }
}
