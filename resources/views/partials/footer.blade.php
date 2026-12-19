@php
    $logo = $settings?->logoUrl() ?? asset('images/fk-logo-full-transparent.png');
    $siteName = $settings?->site_name ?? 'Food King';
    $resolveHref = fn (string $href): string => str_starts_with($href, '#') && ! request()->routeIs('home')
        ? route('home').$href
        : $href;
@endphp
<footer data-section="footer" data-footer class="border-t border-ink-line/60 bg-ink">
    <div class="mx-auto max-w-[110rem] px-5 py-20 sm:px-8">
        <div class="grid gap-14 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center">
                        <img src="{{ $logo }}" alt="{{ $settings?->logo_alt ?? 'Food King crest' }}" width="96" height="96" class="h-full w-full object-contain">
                    </span>
                    <span class="font-display text-lg font-semibold tracking-[0.22em] text-cream">{{ strtoupper($siteName) }}</span>
                </div>
                <p class="mt-6 max-w-sm text-pretty text-sm leading-relaxed text-cream/55">{{ $footer->about }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-cream/45">{{ $footer->explore_heading }}</p>
                <ul class="mt-5 space-y-3 text-sm text-cream/70">
                    @foreach($footerLinks as $link)
                        <li><a href="{{ $resolveHref($link->href) }}" class="transition-colors hover:text-gold" @if($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $link->label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-cream/45">{{ $footer->contact_heading }}</p>
                <ul class="mt-5 space-y-3 text-sm text-cream/70">
                    @if($settings?->contact_email)
                        <li><a href="mailto:{{ $settings->contact_email }}" class="transition-colors hover:text-gold">{{ $settings->contact_email }}</a></li>
                    @endif
                    @if($settings?->contact_phone)
                        <li><a href="{{ $settings->contact_phone_href ?: 'tel:'.preg_replace('/[^0-9+]/', '', $settings->contact_phone) }}" class="transition-colors hover:text-gold">{{ $settings->contact_phone }}</a></li>
                    @endif
                    @if($settings?->contact_hours)
                        <li class="text-cream/50">{{ $settings->contact_hours }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-16">
            <div data-footer-logo class="footer-logo flex justify-center">
                <img src="{{ $logo }}" alt="{{ $settings?->logo_alt ?? 'Food King crest' }}" width="448" height="448" class="h-[min(28rem,88vw)] w-[min(28rem,88vw)] object-contain drop-shadow-[0_4px_20px_rgba(40,10,10,0.4)]">
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-ink-line/60 pt-8 text-xs text-cream/40 sm:flex-row sm:items-center">
            <p>{{ $footer->copyright() }}</p>
            <p>{{ $settings?->tagline ?? 'Pure. Premium. Perfect.' }}</p>
        </div>
    </div>
</footer>
