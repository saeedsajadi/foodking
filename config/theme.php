<?php

/*
|--------------------------------------------------------------------------
| Theme palette
|--------------------------------------------------------------------------
|
| Every color value here is a CSS token exposed by Tailwind (utilities such
| as `bg-gold` or `text-cream` resolve to `var(--color-gold)`). The admin
| appearance page can override any token globally or per site section.
|
| `default` is the literal value shipped in resources/css/app.css and
| `hex` is the closest sRGB equivalent used to seed the color picker.
|
| Fonts are referenced by their key from the `fonts` map below. The mapped
| `family` stack is the only value ever written to the stylesheet, and every
| family is self-hosted from resources/css/fonts.css (no external request).
|
*/

return [

    'fonts' => [
        'playfair-display' => [
            'label' => 'Playfair Display',
            'group' => 'Serif',
            'family' => "'Playfair Display', Georgia, serif",
        ],
        'cormorant-garamond' => [
            'label' => 'Cormorant Garamond',
            'group' => 'Serif',
            'family' => "'Cormorant Garamond', Georgia, serif",
        ],
        'dm-serif-display' => [
            'label' => 'DM Serif Display',
            'group' => 'Serif',
            'family' => "'DM Serif Display', Georgia, serif",
        ],
        'lora' => [
            'label' => 'Lora',
            'group' => 'Serif',
            'family' => "'Lora', Georgia, serif",
        ],
        'inter' => [
            'label' => 'Inter',
            'group' => 'Sans-serif',
            'family' => "'Inter', system-ui, sans-serif",
        ],
        'manrope' => [
            'label' => 'Manrope',
            'group' => 'Sans-serif',
            'family' => "'Manrope', system-ui, sans-serif",
        ],
        'montserrat' => [
            'label' => 'Montserrat',
            'group' => 'Sans-serif',
            'family' => "'Montserrat', system-ui, sans-serif",
        ],
        'space-grotesk' => [
            'label' => 'Space Grotesk',
            'group' => 'Sans-serif',
            'family' => "'Space Grotesk', system-ui, sans-serif",
        ],
        'outfit' => [
            'label' => 'Outfit',
            'group' => 'Sans-serif',
            'family' => "'Outfit', system-ui, sans-serif",
        ],
        'bebas-neue' => [
            'label' => 'Bebas Neue',
            'group' => 'Display',
            'family' => "'Bebas Neue', Impact, sans-serif",
        ],
        'vazirmatn' => [
            'label' => 'Vazirmatn (Persian & Latin)',
            'group' => 'Persian',
            'family' => "'Vazirmatn', Tahoma, system-ui, sans-serif",
        ],
    ],

    'font_slots' => [
        'display' => [
            'label' => 'Heading font',
            'description' => 'Headings, quotes, badges, and display numerals.',
            'variable' => '--font-display',
            'default' => 'playfair-display',
        ],
        'body' => [
            'label' => 'Body font',
            'description' => 'Paragraphs, navigation, labels, buttons, and form fields.',
            'variable' => '--font-body',
            'default' => 'inter',
        ],
    ],

    'tokens' => [
        'paper' => [
            'label' => 'Page background',
            'default' => 'oklch(0.975 0.008 75)',
            'hex' => '#faf6f1',
        ],
        'paper-soft' => [
            'label' => 'Section background',
            'default' => 'oklch(0.95 0.014 60)',
            'hex' => '#f6ede5',
        ],
        'line' => [
            'label' => 'Borders & dividers',
            'default' => 'oklch(0.87 0.014 55)',
            'hex' => '#dcd2cc',
        ],
        'ink' => [
            'label' => 'Dark background',
            'default' => 'oklch(0.17 0.03 30)',
            'hex' => '#1b0a08',
        ],
        'ink-soft' => [
            'label' => 'Dark surface',
            'default' => 'oklch(0.23 0.035 30)',
            'hex' => '#2b1613',
        ],
        'ink-line' => [
            'label' => 'Dark border',
            'default' => 'oklch(0.34 0.03 35)',
            'hex' => '#46332d',
        ],
        'cream' => [
            'label' => 'Light text',
            'default' => 'oklch(0.94 0.018 78)',
            'hex' => '#f2eade',
        ],
        'charcoal' => [
            'label' => 'Headings & body text',
            'default' => 'oklch(0.24 0.02 40)',
            'hex' => '#281c18',
        ],
        'charcoal-soft' => [
            'label' => 'Muted text',
            'default' => 'oklch(0.42 0.02 45)',
            'hex' => '#574a44',
        ],
        'gold' => [
            'label' => 'Primary accent (gold)',
            'default' => 'oklch(0.68 0.13 72)',
            'hex' => '#c9892b',
        ],
        'gold-soft' => [
            'label' => 'Soft accent',
            'default' => 'oklch(0.85 0.09 80)',
            'hex' => '#edc889',
        ],
        'burgundy' => [
            'label' => 'Secondary accent (burgundy)',
            'default' => 'oklch(0.28 0.11 25)',
            'hex' => '#530309',
        ],
        'burgundy-soft' => [
            'label' => 'Soft burgundy',
            'default' => 'oklch(0.4 0.12 27)',
            'hex' => '#7c2621',
        ],
        'ember' => [
            'label' => 'Ember highlight',
            'default' => 'oklch(0.62 0.15 46)',
            'hex' => '#cd642b',
        ],
        'warm-muted' => [
            'label' => 'Warm muted',
            'default' => 'oklch(0.66 0.03 68)',
            'hex' => '#9f8f7f',
        ],
    ],

    'sections' => [
        'header' => [
            'label' => 'Header & navigation',
            'description' => 'Top bar, navigation links, mobile menu, and the header call-to-action button.',
            'tokens' => ['paper', 'paper-soft', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'burgundy', 'burgundy-soft'],
        ],
        'hero' => [
            'label' => 'Hero',
            'description' => 'Full-screen hero image overlay, logo area, slide controls, and scroll cue.',
            'tokens' => ['ink', 'ink-soft', 'ink-line', 'cream', 'gold', 'gold-soft'],
        ],
        'marquee' => [
            'label' => 'Marquee',
            'description' => 'The scrolling statement strip below the hero.',
            'tokens' => ['paper-soft', 'line', 'cream', 'charcoal', 'gold'],
        ],
        'story' => [
            'label' => 'Story',
            'description' => 'The brand story with image, badge, and body copy.',
            'tokens' => ['paper', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'gold-soft', 'burgundy', 'ember'],
        ],
        'journey' => [
            'label' => 'Journey',
            'description' => 'The horizontal process journey track, progress bar, and step cards.',
            'tokens' => ['paper-soft', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'burgundy'],
        ],
        'catalog' => [
            'label' => 'Catalog',
            'description' => 'Product grid, filter tabs, cards, and empty state.',
            'tokens' => ['paper', 'paper-soft', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'burgundy'],
        ],
        'wholesale' => [
            'label' => 'Wholesale & contact',
            'description' => 'Wholesale pitch, trade terms, and the contact form.',
            'tokens' => ['paper-soft', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'burgundy', 'ember'],
        ],
        'footer' => [
            'label' => 'Footer',
            'description' => 'Footer background, headings, contact links, and giant crest.',
            'tokens' => ['ink', 'ink-line', 'cream', 'line', 'charcoal-soft', 'gold', 'gold-soft'],
        ],
        'product' => [
            'label' => 'Product page',
            'description' => 'Individual product detail pages and related products.',
            'tokens' => ['paper', 'paper-soft', 'line', 'ink', 'cream', 'charcoal', 'charcoal-soft', 'gold', 'gold-soft', 'burgundy'],
        ],
    ],

];
