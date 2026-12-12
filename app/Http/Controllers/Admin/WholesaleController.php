<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\TradeTerm;
use App\Models\WholesaleSetting;
use Illuminate\Http\Request;

class WholesaleController extends Controller
{
    public function edit()
    {
        $setting = WholesaleSetting::current();
        if (blank($setting->form_copy)) {
            $setting->forceFill(['form_copy' => WholesaleSetting::defaultFormCopy()])->save();
        }

        return view('admin.wholesale.edit', [
            'wholesale' => $setting,
            'terms' => TradeTerm::query()->orderBy('sort_order')->orderBy('id')->get(),
            'defaults' => WholesaleSetting::defaultFormCopy(),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:120'],
            'heading_accent' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:2000'],
            'submit_label' => ['required', 'string', 'max:60'],
            'success_title' => ['required', 'string', 'max:120'],
            'success_body' => ['nullable', 'string', 'max:2000'],
            'reset_label' => ['required', 'string', 'max:60'],
            'mixed_option_label' => ['required', 'string', 'max:80'],
            'labels' => ['required', 'array'],
            'placeholders' => ['required', 'array'],
        ]);

        $copy = WholesaleSetting::defaultFormCopy();
        foreach (array_keys($copy['labels']) as $key) {
            $copy['labels'][$key] = (string) ($data['labels'][$key] ?? $copy['labels'][$key]);
            $copy['placeholders'][$key] = (string) ($data['placeholders'][$key] ?? $copy['placeholders'][$key]);
        }

        $setting = WholesaleSetting::current();
        $setting->fill($data);
        $setting->form_copy = $copy;
        $setting->save();

        AuditLog::record('updated', $setting, 'Updated wholesale/contact settings');

        return back()->with('status', 'Wholesale and form copy saved.');
    }
}
