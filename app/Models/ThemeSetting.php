<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class ThemeSetting extends Model
{
    use ClearsSiteCache;

    /**
     * A deliberately conservative CSS color grammar. Values from this column
     * are printed inside a <style> tag, so anything that could terminate the
     * declaration or the rule (semicolons, braces, comments) is rejected.
     */
    public const COLOR_PATTERN = '/^(?:#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})|(?:rgb|rgba|hsl|hsla|oklch|oklab|lab|lch|color)\([0-9a-zA-Z.,%\/\s()+-]+\)|[a-zA-Z]{3,20})$/';

    protected $fillable = ['colors', 'sections', 'fonts', 'section_fonts'];

    protected $casts = [
        'colors' => 'array',
        'sections' => 'array',
        'fonts' => 'array',
        'section_fonts' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'colors' => [],
            'sections' => [],
            'fonts' => [],
            'section_fonts' => [],
        ]);
    }

    public static function isFont(mixed $value): bool
    {
        return is_string($value)
            && array_key_exists(trim($value), config('theme.fonts', []));
    }

    public static function isColor(mixed $value): bool
    {
        return is_string($value)
            && strlen(trim($value)) <= 80
            && preg_match(self::COLOR_PATTERN, trim($value)) === 1;
    }

    /**
     * Build the CSS rule set that overrides Tailwind's theme variables.
     * Global overrides land on :root, section overrides are scoped through
     * the [data-section] wrapper rendered around each site section.
     */
    public function css(): string
    {
        $rules = [];

        $global = $this->declarations(
            $this->colorsFor(array_keys(config('theme.tokens', [])), $this->colors),
            $this->fontsFor($this->fonts)
        );
        if ($global !== '') {
            $rules[] = ':root:root{'.$global.'}';
        }

        foreach (config('theme.sections', []) as $section => $meta) {
            $sectionColors = is_array($this->sections) ? ($this->sections[$section] ?? []) : [];
            $sectionFonts = is_array($this->section_fonts) ? ($this->section_fonts[$section] ?? []) : [];

            $declarations = $this->declarations(
                $this->colorsFor($meta['tokens'], $sectionColors),
                $this->fontsFor($sectionFonts)
            );

            if ($declarations !== '') {
                $rules[] = '[data-section="'.$section.'"]{'.$declarations.'}';
            }
        }

        return implode("\n", $rules);
    }

    public function hasOverrides(): bool
    {
        return $this->css() !== '';
    }

    /**
     * Resolve the effective page background for the browser theme-color meta.
     */
    public function metaColor(): string
    {
        $colors = is_array($this->colors) ? $this->colors : [];
        $paper = $colors['paper'] ?? null;

        return is_string($paper) && preg_match('/^#[0-9a-fA-F]{6}$/', $paper) === 1
            ? $paper
            : (config('theme.tokens.paper.hex') ?? '#fbf8f3');
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<string, string>
     */
    private function colorsFor(array $allowed, mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $clean = [];

        foreach ($allowed as $token) {
            $value = $values[$token] ?? null;

            if (self::isColor($value)) {
                $clean[$token] = trim($value);
            }
        }

        return $clean;
    }

    /**
     * Resolve the selected font keys to trusted, self-hosted family stacks.
     *
     * @return array<string, string>
     */
    private function fontsFor(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $available = config('theme.fonts', []);
        $clean = [];

        foreach (config('theme.font_slots', []) as $slot => $meta) {
            $key = $values[$slot] ?? null;

            if (self::isFont($key)) {
                $clean[$slot] = $available[trim($key)]['family'];
            }
        }

        return $clean;
    }

    /**
     * @param  array<string, string>  $colors
     * @param  array<string, string>  $fonts
     */
    private function declarations(array $colors, array $fonts): string
    {
        $declarations = collect($colors)
            ->map(fn (string $value, string $token) => "--color-{$token}:{$value}");

        foreach (config('theme.font_slots', []) as $slot => $meta) {
            if (isset($fonts[$slot])) {
                $declarations->push($meta['variable'].':'.$fonts[$slot]);
            }
        }

        return $declarations->implode(';');
    }
}
