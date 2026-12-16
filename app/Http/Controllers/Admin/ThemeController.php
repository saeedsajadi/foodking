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
            'fonts' => config('theme.fonts'),
            'fontSlots' => config('theme.font_slots'),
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
            'fonts' => ['nullable', 'array'],
            'fonts.*' => ['nullable', 'string', 'max:80'],
            'section_fonts' => ['nullable', 'array'],
            'section_fonts.*' => ['nullable', 'array'],
            'section_fonts.*.*' => ['nullable', 'string', 'max:80'],
        ]);

        $tokens = array_keys(config('theme.tokens', []));
        $colors = $this->onlyKnownTokens($data['colors'] ?? [], $tokens);
        $fonts = $this->onlyKnownFonts($data['fonts'] ?? []);

        $sections = [];
        $sectionFonts = [];
        foreach (config('theme.sections', []) as $section => $meta) {
            $values = $this->onlyKnownTokens($data['sections'][$section] ?? [], $meta['tokens']);

            if ($values !== []) {
                $sections[$section] = $values;
            }

            $fontValues = $this->onlyKnownFonts($data['section_fonts'][$section] ?? []);

            if ($fontValues !== []) {
                $sectionFonts[$section] = $fontValues;
            }
        }

        $theme = ThemeSetting::current();
        $theme->update([
            'colors' => $colors,
            'sections' => $sections,
            'fonts' => $fonts,
            'section_fonts' => $sectionFonts,
        ]);

        AuditLog::record('updated', $theme, 'Updated site theme');

        return back()->with('status', 'Theme saved.');
    }

    public function reset()
    {
        $this->authorize('manage-settings');

        $theme = ThemeSetting::current();
        $theme->update([
            'colors' => [],
            'sections' => [],
            'fonts' => [],
            'section_fonts' => [],
        ]);

        AuditLog::record('updated', $theme, 'Reset site theme');

        return back()->with('status', 'Theme reset to the defaults.');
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

    /**
     * @return array<string, string>
     */
    private function onlyKnownFonts(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $available = array_keys(config('theme.fonts', []));
        $clean = [];

        foreach (config('theme.font_slots', []) as $slot => $meta) {
            $value = isset($values[$slot]) ? trim((string) $values[$slot]) : '';

            if ($value !== '' && in_array($value, $available, true)) {
                $clean[$slot] = $value;
            }
        }

        return $clean;
    }
}
