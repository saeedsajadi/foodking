<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ThemeSetting;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function edit()
    {
        $this->authorize('manage-settings');

        return view('admin.theme', [
            'theme' => ThemeSetting::current(),
            'tokens' => config('theme.tokens'),
            'sections' => config('theme.sections'),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('manage-settings');

        $data = $request->validate([
            'colors' => ['nullable', 'array'],
            'colors.*' => ['nullable', 'string', 'max:80', 'regex:'.ThemeSetting::COLOR_PATTERN],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['nullable', 'array'],
            'sections.*.*' => ['nullable', 'string', 'max:80', 'regex:'.ThemeSetting::COLOR_PATTERN],
        ]);

        $tokens = array_keys(config('theme.tokens', []));
        $colors = $this->onlyKnownTokens($data['colors'] ?? [], $tokens);

        $sections = [];
        foreach (config('theme.sections', []) as $section => $meta) {
            $values = $this->onlyKnownTokens($data['sections'][$section] ?? [], $meta['tokens']);

            if ($values !== []) {
                $sections[$section] = $values;
            }
        }

        $theme = ThemeSetting::current();
        $theme->update(['colors' => $colors, 'sections' => $sections]);

        AuditLog::record('updated', $theme, 'Updated site color theme');

        return back()->with('status', 'Colors saved.');
    }

    public function reset()
    {
        $this->authorize('manage-settings');

        $theme = ThemeSetting::current();
        $theme->update(['colors' => [], 'sections' => []]);

        AuditLog::record('updated', $theme, 'Reset site color theme');

        return back()->with('status', 'Colors reset to the defaults.');
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<string, string>
     */
    private function onlyKnownTokens(mixed $values, array $allowed): array
    {
        if (! is_array($values)) {
            return [];
        }

        $clean = [];

        foreach ($allowed as $token) {
            $value = isset($values[$token]) ? trim((string) $values[$token]) : '';

            if ($value !== '') {
                $clean[$token] = $value;
            }
        }

        return $clean;
    }
}
