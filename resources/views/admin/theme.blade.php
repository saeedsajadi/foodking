@extends('layouts.admin')

@section('title', 'Appearance')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div class="max-w-2xl">
            <p class="text-sm text-charcoal-soft">
                Every color on the public site is a CSS token. Override a token globally, or give a single
                section its own palette. Empty fields inherit the global value (or the built-in default).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" form="theme-form" class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Save colors</button>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-xs font-semibold uppercase tracking-[0.12em] text-charcoal-soft hover:text-gold">View site &nearr;</a>
        </div>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_30rem]">
        <form id="theme-form" method="POST" action="{{ route('admin.theme.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="rounded-lg border border-line bg-paper p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl font-semibold text-charcoal">Global palette</h2>
                        <p class="mt-1 text-xs text-charcoal-soft">Applied everywhere, unless a section below overrides the same token.</p>
                    </div>
                    <span class="rounded-full border border-line px-3 py-1 text-[0.65rem] uppercase tracking-[0.16em] text-charcoal-soft">
                        {{ count(array_filter($theme->colors ?? [])) }} override{{ count(array_filter($theme->colors ?? [])) === 1 ? '' : 's' }}
                    </span>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                    @foreach($tokens as $token => $meta)
                        <x-admin.color-field
                            :name="'colors['.$token.']'"
                            :label="$meta['label']"
                            :value="$theme->colors[$token] ?? null"
                            :default="$meta['default']"
                            :hex="$meta['hex']"
                            :help="'--color-'.$token"
                        />
                    @endforeach
                </div>
            </section>

            @foreach($sections as $section => $meta)
                @php
                    $overrides = collect($meta['tokens'])
                        ->filter(fn ($token) => filled($theme->sections[$section][$token] ?? null))
                        ->count();
                @endphp

                <details class="group rounded-lg border border-line bg-paper" @if($overrides > 0) open @endif>
                    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 p-5">
                        <div>
                            <h2 class="flex items-center gap-2 font-display text-lg font-semibold text-charcoal">
                                {{ $meta['label'] }}
                                <span class="text-xs font-normal text-charcoal-soft/60 transition-transform group-open:rotate-90" aria-hidden="true">&rsaquo;</span>
                            </h2>
                            <p class="mt-1 text-xs text-charcoal-soft">{{ $meta['description'] }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full border border-line px-3 py-1 text-[0.65rem] uppercase tracking-[0.16em] {{ $overrides > 0 ? 'border-gold text-burgundy' : 'text-charcoal-soft' }}">{{ $overrides }} override{{ $overrides === 1 ? '' : 's' }}</span>
                            <button type="button" data-reset-section="{{ $section }}" class="rounded-full border border-line px-3 py-1 text-[0.65rem] uppercase tracking-[0.16em] text-charcoal-soft transition-colors hover:border-burgundy hover:text-burgundy">Clear</button>
                        </div>
                    </summary>

                    <div class="grid gap-3 border-t border-line p-5 sm:grid-cols-2 2xl:grid-cols-3">
                        @foreach($meta['tokens'] as $token)
                            @php $metaToken = $tokens[$token]; @endphp
                            <x-admin.color-field
                                :name="'sections['.$section.']['.$token.']'"
                                :label="$metaToken['label']"
                                :value="$theme->sections[$section][$token] ?? null"
                                :default="$metaToken['default']"
                                :hex="$metaToken['hex']"
                                :help="'--color-'.$token"
                            />
                        @endforeach
                    </div>
                </details>
            @endforeach
        </form>

        <aside class="space-y-4 xl:sticky xl:top-24">
            <div class="overflow-hidden rounded-lg border border-line bg-paper">
                <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3">
                    <div>
                        <h2 class="text-sm font-semibold text-charcoal">Live preview</h2>
                        <p class="text-[0.65rem] text-charcoal-soft">Unsaved changes are applied here only.</p>
                    </div>
                    <button type="button" id="theme-preview-refresh" class="rounded-md border border-line px-2.5 py-1.5 text-[0.65rem] uppercase tracking-[0.14em] text-charcoal-soft hover:text-gold">Refresh</button>
                </div>
                <iframe
                    id="theme-preview-frame"
                    src="{{ route('home', ['preview' => 1]) }}"
                    title="Site preview"
                    class="h-[38rem] w-full bg-paper"
                    loading="lazy"
                ></iframe>
            </div>

            <form id="theme-reset-form" method="POST" action="{{ route('admin.theme.reset') }}" onsubmit="return confirm('Reset every color override back to the built-in palette?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-md border border-line bg-paper px-4 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-burgundy transition-colors hover:border-burgundy">Reset all colors</button>
            </form>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('theme-form');
            const frame = document.getElementById('theme-preview-frame');
            const refresh = document.getElementById('theme-preview-refresh');

            if (!form || !frame) {
                return;
            }

            const config = @js([
                'tokens' => collect(config('theme.tokens'))->map(fn (array $token) => ['default' => $token['default']]),
                'sections' => collect(config('theme.sections'))->map(fn (array $section) => ['tokens' => $section['tokens']]),
            ]);

            const colorPattern = /^(?:#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})|(?:rgb|rgba|hsl|hsla|oklch|oklab|lab|lch|color)\([0-9a-zA-Z.,%\/\s()+-]+\)|[a-zA-Z]{3,20})$/;

            const inputFor = (name) => form.querySelector(`[data-color-text="${name}"]`);
            const pickerFor = (name) => form.querySelector(`[data-color-picker="${name}"]`);

            const valueOf = (name) => {
                const value = inputFor(name)?.value.trim() ?? '';

                return colorPattern.test(value) ? value : null;
            };

            const buildCss = () => {
                const global = [];

                Object.entries(config.tokens).forEach(([token, meta]) => {
                    global.push(`--color-${token}:${valueOf(`colors[${token}]`) ?? meta.default}`);
                });

                let css = `:root:root{${global.join(';')}}`;

                Object.entries(config.sections).forEach(([section, meta]) => {
                    const declarations = meta.tokens.map((token) => {
                        const override = valueOf(`sections[${section}][${token}]`);
                        const fallback = valueOf(`colors[${token}]`) ?? config.tokens[token].default;

                        return `--color-${token}:${override ?? fallback}`;
                    });

                    css += `[data-section="${section}"]{${declarations.join(';')}}`;
                });

                return css;
            };

            const applyPreview = () => {
                const doc = frame.contentDocument;

                if (!doc || !doc.head) {
                    return;
                }

                let style = doc.getElementById('fk-theme-live');

                if (!style) {
                    style = doc.createElement('style');
                    style.id = 'fk-theme-live';
                    doc.head.appendChild(style);
                }

                style.textContent = buildCss();
            };

            frame.addEventListener('load', applyPreview);

            form.querySelectorAll('details').forEach((details) => {
                details.addEventListener('toggle', () => {
                    if (!details.open) {
                        return;
                    }

                    const section = details.querySelector('[data-reset-section]')?.dataset.resetSection;
                    const target = section ? frame.contentDocument?.querySelector(`[data-section="${section}"]`) : null;

                    target?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            refresh?.addEventListener('click', () => {
                frame.contentWindow?.location.reload();
            });

            form.addEventListener('input', (event) => {
                const picker = event.target.closest('[data-color-picker]');

                if (picker) {
                    const text = inputFor(picker.dataset.colorPicker);

                    if (text) {
                        text.value = picker.value;
                    }
                }

                const text = event.target.closest('[data-color-text]');

                if (text && /^#[0-9a-fA-F]{6}$/.test(text.value.trim())) {
                    const pickerForText = pickerFor(text.dataset.colorText);

                    if (pickerForText) {
                        pickerForText.value = text.value.trim();
                    }
                }

                applyPreview();
            });

            form.addEventListener('click', (event) => {
                const clear = event.target.closest('[data-color-clear]');

                if (clear) {
                    const name = clear.dataset.colorClear;
                    const text = inputFor(name);
                    const picker = pickerFor(name);

                    if (text) {
                        text.value = '';
                    }

                    if (picker) {
                        picker.value = picker.dataset.defaultHex || '#000000';
                    }

                    applyPreview();
                    return;
                }

                const resetSection = event.target.closest('[data-reset-section]');

                if (resetSection) {
                    event.preventDefault();
                    event.stopPropagation();

                    const section = resetSection.dataset.resetSection;

                    form.querySelectorAll(`[name^="sections[${section}]"]`).forEach((input) => {
                        input.value = '';

                        const picker = pickerFor(input.name);

                        if (picker) {
                            picker.value = picker.dataset.defaultHex || '#000000';
                        }
                    });

                    applyPreview();
                }
            });
        })();
    </script>
@endpush
