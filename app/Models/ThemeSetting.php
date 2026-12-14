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

    protected $fillable = ['colors', 'sections'];

    protected $casts = [
        'colors' => 'array',
        'sections' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'colors' => [],
            'sections' => [],
        ]);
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

        $global = $this->colorsFor(array_keys(config('theme.tokens', [])), $this->colors);
        if ($global !== []) {
            $rules[] = ':root:root{'.$this->declarations($global).'}';
        }

        foreach (config('theme.sections', []) as $section => $meta) {
            $values = $this->colorsFor($meta['tokens'], is_array($this->sections) ? ($this->sections[$section] ?? []) : []);
            if ($values !== []) {
                $rules[] = '[data-section="'.$section.'"]{'.$this->declarations($values).'}';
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
     * @param  array<string, string>  $colors
     */
    private function declarations(array $colors): string
    {
        return collect($colors)
            ->map(fn (string $value, string $token) => "--color-{$token}:{$value}")
            ->implode(';');
    }
}
