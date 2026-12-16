# Food King — Laravel 13 Rebuild, Product Pages, SEO & Admin Plan

| | |
|---|---|
| **Status** | Revision 4 — **implemented**. This document is retained as the design record. |
| **Date** | 2026-11-30 |
| **Scope** | Replace the Next.js/React site with **one Laravel 13 application**: Blade, Alpine.js, Tailwind CSS, a custom Blade admin, **dedicated product detail pages**, **QR scan-address redirects**, a contact-message inbox with in-app notifications, and SEO-first rendering. This is a **product-introduction site only: no sales, no prices, no cart/checkout**. **No APIs.** |
| **Hosting** | **Shared hosting for production** (PHP 8.3–8.5, MySQL/MariaDB, prebuilt assets). **Docker Compose for local development, CI, and release builds.** Docker cannot run on typical shared hosting; see 3.8. |
| **Email** | **Not used in v1.** Contact messages are stored in the admin with unread badges/bell notifications. No inquiry emails, no password-reset emails. |
| **Content ownership** | The admin edits contact details, replaces sample product photos, writes product-page content, and manages SEO fields. |
| **Locale** | **English only, LTR**, for both the public site and the admin. |
| **SEO** | **Global requirement**: server-rendered HTML, unique metadata, canonical URLs, structured data, sitemap, redirects, image SEO, and Core Web Vitals. Detailed in section 6.14. |
| **Verified versions** | Laravel **13.43.0** (latest, released 2026-11-17), PHP **8.5.12** available, Alpine **3.x**, Tailwind CSS **4.3**, Laravel's built-in image manipulation, PHPUnit 12, Docker Compose |
| **Target outcome** | The existing page looks and behaves as it does today; visitors can open a dedicated page for every product; **each product has a field for a unique QR scan address that redirects to its page**; every section follows SEO best practice; contact messages are saved, visible in the admin, and announced in-app; the whole project runs through Docker Compose locally/CI and deploys to shared hosting. |


> **Implementation status:** The Laravel application, public Blade site, product pages, QR redirects, custom admin, contact inbox, SEO layer, Docker Compose files, seeders, and PHPUnit tests are implemented in this repository. The local vendor tree contains Laravel Framework **13.39.0** (the latest version available offline in this environment); run `composer update laravel/framework` when network access is available to move to the newest 13.x patch. Fonts are self-hosted under `public/fonts`. Media is served through Laravel's public disk at `/storage`; `storage:link` is optional. Email remains disabled by design; notifications are in-app. Production shared hosting remains a file deployment; Docker Compose uses a self-contained app image (no auto-applied override) for dev/CI/release. The committed automated suite is PHPUnit; headless Chrome was used for visual checks during implementation.

**Approved decisions**

1. No React, Next.js, Vue, Livewire, Filament, Inertia, or JavaScript SPA.
2. No JSON API, no `/api` routes, no client-side data fetching.
3. Blade + Alpine.js + Tailwind CSS on both the public site and the admin.
4. Single Laravel application at the repository root.
5. Shared hosting production; assets built locally/CI and uploaded.
6. Email is out of scope for v1.
7. Public site and admin are English and LTR.
8. Contact details and product photos are managed by the admin.
9. **Every published product has a dedicated page at `/products/{slug}`.**
10. **SEO is a non-negotiable requirement for every page and section.**
11. **Docker Compose is used for development, CI, and release builds.** Production shared hosting cannot run Docker; if Docker is required in production, the host must change to a VPS/container platform.
12. **Contact messages are stored and shown in the admin, with in-app unread notifications.** No email notifications in v1.
13. **The site is product-introduction only: no sales, no prices, no cart, no checkout, no payment, no availability/stock.**
14. **Each product can have one unique QR scan address** (path or full URL) that, when visited, permanently redirects to that product’s page.
15. **Product structured data contains no `offers`/price/availability** because there is no commerce.

**What changed in revision 4**

- Added a **QR scan address** field per product. Scanning a printed QR code hits that address, which 301-redirects to `/products/{slug}`.
- Added support for arbitrary printed paths and a dedicated `/q/{code}` prefix; a fallback resolver handles legacy/arbitrary addresses.
- Added admin management for the QR address (unique, normalized, copyable, reserved-path validation) and testing for redirects.
- Added the **no-sales/no-prices principle**: no price fields, no cart/checkout, no offers/availability in structured data, and no price/availability rich-result claims.
- Kept the product page CTA as an enquiry (“Request a Quote”), not a purchase action.

**What changed in revision 3**

- Added a **product detail page** for every product, including gallery, long description, specifications, related products, enquiry prefill, structured data, and SEO fields.
- Added a **global SEO architecture**: per-page metadata, canonical URLs, JSON-LD, sitemap, robots, slug redirects, image SEO, and Core Web Vitals.
- Renamed the enquiry inbox to **Contact Messages**, with an unread badge, topbar bell, dashboard count, read/unread workflow, notes, and CSV export. Email is still off.
- Added **Docker Compose** (app, database, Node asset build, optional Dusk) plus a multi-stage Dockerfile and a release-artifact workflow for shared hosting.
- Clarified the **Docker vs shared hosting** conflict: Docker is the dev/CI/build environment; production is a file deployment. Docker in production requires a VPS.

---

## 0. How to read this document

- **Part A — Review** (sections 1–2): the current site, every piece of content, and what must be preserved.
- **Part B — Design** (sections 3–9): Laravel architecture, Docker, database, Blade views, product pages, SEO, admin, forms, and shared-hosting deployment.
- **Part C — Execution** (sections 10–13): testing, phases, risks, and remaining decisions.

*MUST* = required for acceptance, *SHOULD* = strongly recommended, *MAY* = optional/later.

---

# Part A — Review of the current site

## 1. Executive summary

The current site is a polished, animation-heavy **Next.js/React** single page. Every visible word, product, image path, contact detail, and SEO tag is hardcoded in TypeScript/JSX. The wholesale/contact form is a visual mock-up: it prevents submission and shows a success panel without sending or storing anything. Products only exist as cards on the home page; there is no product detail page.

The agreed replacement is a **single Laravel 13 application**:

1. **Blade** renders the full page on the server; there is no separate frontend and no API.
2. **Alpine.js** handles interactive state (hero carousel, mobile menu, catalog filters, product gallery, submit state).
3. **Small vanilla JavaScript modules** reproduce the scroll-linked animations currently implemented with Framer Motion, and the custom cursor.
4. **Tailwind CSS 4** carries the exact design tokens, typography, spacing, and keyframes.
5. A **custom Blade admin** at `/admin` manages every section, product, product page, category, navigation link, media file, contact message, user, and audit entry. No Filament/Livewire.
6. **Product detail pages** at `/products/{slug}` show each product’s description, details, gallery, related products, and an enquiry CTA. There are **no prices and no purchase actions**.
7. The contact form uses a **normal HTML POST** to a Laravel route, validates with a Form Request, stores the message, and redirects back with a flash message. Messages appear in the admin with an **unread badge and topbar bell**. There is no API and no email in v1.
8. **QR scan addresses:** each product can store the address printed inside its QR code; visiting that address 301-redirects to the product page. The product page itself remains the single indexable/canonical URL.
9. **Docker Compose** provides a reproducible local/CI environment and builds the release artifact; shared hosting production receives the built files.

The most important risks are:

- **Visual/motion parity.** Moving from React/Framer Motion to Blade/Alpine requires a disciplined, section-by-section port with side-by-side screenshots. Static layout, typography, colour, and spacing will be pixel-identical; motion will be reproduced with CSS/vanilla JS and reviewed frame-by-frame.
- **SEO correctness.** Product pages, metadata, structured data, canonical URLs, and slug redirects must be built in from the start, not retrofitted.
- **Shared-hosting capabilities.** Laravel 13 requires PHP 8.3+. The host must allow a `public` document root (or path adjustment), writable `storage`, and `php artisan` execution via SSH/cPanel terminal. This is a go/no-go prerequisite (section 2.7).
- **Docker vs shared hosting.** Docker Compose cannot run on typical shared hosting. The plan uses Docker for development/CI/release builds; production remains a file upload. If Docker is required in production, the hosting decision must change to a VPS.
- **No email.** Contact notifications are in-app only; password resets are handled by a super admin or CLI.
- **QR address conflicts.** A printed QR path must be unique, stable, and must not collide with real routes. Validation, reserved prefixes, and 301 tests are required.

**Scope guard:** the only new public page is the product detail page. No new sections, categories, or marketing copy are invented; the product page uses the existing product fields plus admin-managed long description/gallery/SEO fields. The only new public UI beyond that is functional state handling (form validation/error/success, catalog empty state, product gallery) plus invisible SEO/accessibility markup. **There is no commerce:** no prices, cart, checkout, payments, stock, or availability. QR scan addresses are redirects, not new pages. A privacy notice remains an open decision.

## 2. Current site review

### 2.1 Stack and repository structure (to be replaced)

| Area | Current implementation |
|---|---|
| Framework | Next.js 16.3.3 (App Router), React 19, TypeScript 5.7 |
| Styling | Tailwind CSS 4.3 via PostCSS; design tokens in `app/globals.css`; shadcn/base-ui remnants |
| Animation | `motion` 13 (Framer Motion), Lenis 1.3 smooth scrolling |
| Fonts | `next/font/google`: Playfair Display (display) + Inter (body) |
| Icons | `lucide-react` declared but unused; inline SVGs are used |
| Analytics | `@vercel/analytics` (production only) |
| Deployment | `netlify.toml`; `next.config.mjs` disables image optimization and ignores TypeScript errors |
| Package managers | Both `package-lock.json` and `pnpm-lock.yaml`, plus `pnpm-workspace.yaml` — ambiguous |
| Tests / lint | None; `package.json` only has `dev`, `build`, `start` |
| Routes | Exactly one: `/` (`app/page.tsx`). No product pages, no API routes. |

**Source map**

```
app/
  layout.tsx            Global metadata, fonts, analytics, <html>/<body>
  page.tsx              Client component that assembles the sections
  globals.css           Design tokens, utilities, marquee animation
components/
  site-header.tsx       Fixed header, logo scroll animation, nav, CTA, mobile menu
  hero.tsx              3-slide image carousel, animated logo, scroll hint
  markets-marquee.tsx   Infinite text marquee
  story.tsx             Two-column story block with image and quote
  journey.tsx           3 steps; horizontal scroll on desktop, vertical on mobile
  catalog.tsx           Filter pills + product grid
  product-card.tsx      Product card with hover image
  wholesale.tsx         Trade terms + enquiry form (currently fake)
  site-footer.tsx       Footer, links, contact, giant logo
  reveal.tsx            MaskText/Reveal animation primitives
  smooth-scroll.tsx     Lenis
  custom-cursor.tsx     Custom gold cursor
lib/
  products.ts           Categories and the 8-product catalog
public/images/          All photography and product images
```

These files are the **reference implementation**, not the target stack. They will be removed only after the Laravel port passes visual parity (section 3.5).

### 2.2 Rendering and behaviour

- `app/page.tsx` is a client component. All content is currently rendered inside the client bundle; there is no server data layer.
- Sections are fixed and anchor-linked: `#top`, `#story`, `#journey`, `#catalog`, `#wholesale`.
- Desktop journey is a scroll-driven horizontal track (`380vh`); mobile is a vertical stack. The data is the same three steps.
- The hero has **no headline or body copy** — a full-viewport image slideshow with a large centred logo, a “Scroll” hint, and previous/next arrows.
- The catalog defaults to **Featured**, with filters generated from `categories` and an “All Products” option.
- Product cards show only a short description. **There is no product detail page**; clicking “Enquire” jumps to the wholesale form.
- The enquiry form calls `e.preventDefault()`, sets `sent = true`, and displays a success panel. **No request is made, no data is stored, no admin inbox, no notification.** Inputs also lack `name` attributes.
- `metadata` (title, description, keywords, OG) is static in `app/layout.tsx`. There are no per-product metadata, canonical URLs, structured data, sitemap, robots, or slug redirects.
- Reduced motion is honoured for Lenis, the marquee, and the custom cursor, but **not** for the hero autoplay.
- The page has **no `<h1>`**; section headings start at `<h2>`. The hero is an image-only logo.
- The catalog grid uses Framer Motion layout/exit animations; the journey, hero, story, and footer use scroll-linked transforms; the cursor uses spring physics.

### 2.3 Section-by-section content inventory

This is the authoritative content list and the source for the Laravel seeders. Values are quoted exactly from the current source. All of it becomes editable in the admin.

#### Header (`components/site-header.tsx`)

| Element | Current value / behaviour | Admin-managed? |
|---|---|---|
| Wordmark | `FOOD KING` (uppercase/tracking applied by CSS) | Yes — derived from `site_name` |
| Logo image | `/images/fk-logo-full-transparent.png` | Yes — media |
| Logo alt | `Food King crest` | Yes |
| Nav links | Story `#story`, Journey `#journey`, Catalog `#catalog`, Wholesale `#wholesale` | Yes — navigation |
| Header CTA | `Request a Quote` → `#wholesale` | Yes |
| Mobile menu | Same links + same CTA | Derived |
| A11y labels | “Food King home”, “Open menu”, “Close menu” | No — UI microcopy |

#### Hero (`components/hero.tsx`)

| Element | Current value / behaviour | Admin-managed? |
|---|---|---|
| Slides | `hero-dates.png`, `date-amber.png`, `date-coated.png` | Yes |
| Slide alt | `Food King premium dates slide 1/2/3` | Yes, per slide |
| Auto-advance | 5,000 ms | Yes |
| Arrows | `‹` / `›`, labels “Previous slide” / “Next slide” | No — design/A11y |
| Logo | Same logo file, 448×448 render, 28rem display | Yes (shared logo) |
| Scroll hint | `Scroll` | Yes |
| Section id | `top` | No |

#### Marquee (`components/markets-marquee.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Items (9) | Pure · Premium · Perfect · Persian Dates · Pickles · Quality Foods · Natural Taste · Selected Products · Food King | Yes |
| Speed | 45 s loop | Yes |
| Separator | `✦` (gold) | No — design |
| Aria label | “What Food King stands for” | No — UI |

#### Story (`components/story.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Eyebrow | `Our Story` | Yes |
| Heading line 1 | `Rooted in` | Yes |
| Heading line 2 (gold italic) | `honest quality` | Yes |
| Paragraph 1 | “Food King began with a single product, chosen with care and offered without compromise. That same standard — knowing an ingredient by its origin, its season, its character — is what guides every product we bring to the table.” | Yes |
| Paragraph 2 | “We're building Food King into a broader food company, one category at a time — pairing traditional sourcing with modern logistics, food-safety practice and the reliability serious buyers require.” | Yes |
| Quote | “Great food cannot be rushed. Neither can trust.” (curly quotes added by markup) | Yes |
| Badge line 1 | `Pure.` | Yes |
| Badge line 2 | `Premium. Perfect.` | Yes |
| Image | `story-orchard.png` (610×1024) | Yes |
| Image alt | “A premium date palm orchard glowing at golden hour” | Yes |

#### Journey (`components/journey.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Eyebrow | `From Source to Table` | Yes |
| Heading | `The Journey` | Yes |
| Intro note | “Three stages of care stand between sourcing and your shelf.” | Yes |
| Step 01 | `Selection` — “Every product starts with sourcing done properly — the right origin, the right season, the right supplier, chosen with care.” — `journey-groves.png` | Yes |
| Step 02 | `Quality & Craft` — “Hand-checked and graded against our own standard, then packed to protect texture, aroma and freshness in transit.” — `journey-grading.png` | Yes |
| Step 03 | `To the World` — “Documented, certified and shipped — reaching buyers, distributors and gourmet retailers across the globe.” — `journey-global.png` | Yes |
| Step numbers | `01`, `02`, `03` | Yes |
| Step image alts | Step titles | Yes |

#### Catalog (`components/catalog.tsx`, `components/product-card.tsx`, `lib/products.ts`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Eyebrow | `The Catalog` | Yes |
| Heading line 1 | `Quality across` | Yes |
| Heading line 2 (gold italic) | `every product` | Yes |
| Description | “From our signature Persian dates to the categories we're growing into next — every product is available for bulk enquiry with full documentation.” | Yes |
| Filters | `Featured`, `Dates`, `All Products` | Featured/All labels: yes; category labels: yes |
| Category badge | Product’s category name | Derived |
| MOQ badge | Shown on hover only if `moq` is set (none today) | Yes per product |
| Card CTA | `Enquire →` → `#wholesale` | Label: yes; target becomes product page/contact with prefill |
| Meta line | `origin · packaging · info`, separated by ` · ` | Yes per product |
| Product detail page | **Missing** | New: `/products/{slug}` |

**Products (8):**

| Slug | Name | Category | Featured | Image / hover | Origin | Packaging | MOQ | Info |
|---|---|---|---|---|---|---|---|---|
| `mazafati` | Mazafati Dates | Dates | Yes | `mazafati-box` | Kerman province | — | — | — |
| `fresh-golden` | Fresh Golden Dates | Dates | Yes | `fresh-golden` | — | — | — | — |
| `mixed` | Mixed Dates | Dates | Yes | `mixed-dates` | — | Assorted gift box | — | — |
| `piarom` | Piarom Dates | Dates | Yes | `piarom` | Hormozgan province | — | — | — |
| `zahedi` | Zahedi Dates | Dates | No | `zahedi` | — | — | — | — |
| `rabbi` | Rabbi Dates | Dates | No | `rabbi` | — | — | — | — |
| `kabkab` | Kabkab Dates | Dates | No | `kabkab` | — | — | — | — |
| `shahani` | Shahani Dates | Dates | No | `shahani` | — | — | — | — |

**Exact product descriptions**

- Mazafati: “Soft, jet-dark and caramel-sweet — the variety most associated with premium Persian dates.”
- Fresh Golden: “Fresh rotab dates with a golden hue, packed for same-season delivery.”
- Mixed: “A curated selection spanning Piarom, Zahedi and Mazafati in one box.”
- Piarom: “Long, dark and semi-dry, with an unmistakable deep sweetness.”
- Zahedi: “Golden and firm with a mild sweetness — a versatile, everyday date.”
- Rabbi: “Semi-dry and thin-skinned, richly sweet, with excellent shelf life.”
- Kabkab: “Full-bodied and juicy — a favourite for table grade as well as processing.”
- Shahani: “Elongated and semi-soft with a honeyed core.”

#### Wholesale / Contact (`components/wholesale.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Eyebrow | `Wholesale & Export` | Yes |
| Heading line 1 | `Let's move` | Yes |
| Heading line 2 (gold italic) | `quality together` | Yes |
| Description | “Tell us what you're looking for. Our export desk will respond with a specification sheet, samples and a formal quotation.” | Yes |
| Trade terms | 4 rows (below) | Yes |
| Form fields | Full name, Company, Email, Destination country (optional), Product of interest, Estimated volume, Message | Labels/placeholders: yes; rules: code |
| Product select | Active categories + `Mixed / Not sure yet` | Categories: yes; mixed label: yes |
| Submit button | `Request a Quotation` | Yes |
| Success title | `Thank you` | Yes |
| Success body | “Your enquiry has reached our export desk. Expect a specification sheet and quotation within one business day.” | Yes |
| Reset link | `Send another enquiry` | Yes |
| Actual submission | **None — simulated** | Must be implemented as a web POST with admin inbox + in-app notification |

**Trade terms**

| Label | Value |
|---|---|
| Incoterms | FOB, CIF & CFR from Bandar Abbas |
| Packaging | Retail cartons to bulk pallets, private label |
| Lead time | 2–4 weeks from confirmed order |
| Payment | L/C at sight, T/T against documents |

#### Footer (`components/site-footer.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Logo + wordmark | Same logo, `FOOD KING` | Yes |
| About text | “Pure. Premium. Perfect. Food King is a premium food products house — supplying importers, distributors and gourmet retailers with our signature dates and a growing range of quality foods.” | Yes |
| “Explore” heading | `Explore` | Yes |
| Explore links | Our Story `#story`, The Journey `#journey`, Catalog `#catalog`, Wholesale `#wholesale` | Yes — footer navigation |
| “Get in Touch” heading | `Get in Touch` | Yes |
| Email | `hello@foodking.example` — **placeholder; admin will replace** | Yes |
| Phone | `+98 (00) 000 0000` — **placeholder; admin will replace** | Yes |
| Hours | `Sun–Thu, 08:00–17:00 IRST` | Yes |
| Giant logo | Same logo, 448×448 render | Yes (shared) |
| Copyright | `© {year} Food King. All rights reserved.` | Yes (`{year}` token) |
| Tagline | `Pure. Premium. Perfect.` | Yes |

#### Global metadata (`app/layout.tsx`)

| Element | Current value | Admin-managed? |
|---|---|---|
| Title | `Food King — Premium Food Products` | Yes |
| Description | “Food King is a premium food products house — pure, premium, perfect. From our signature Persian dates to pickles and new categories to come, we supply importers, distributors, and gourmet retailers worldwide.” | Yes |
| Keywords | Food King, premium food products, Persian dates, wholesale food supplier, pickles, food export, Mazafati, Piarom | Yes |
| OG title | `Food King — Premium Food Products` | Yes |
| OG description | “Pure. Premium. Perfect. Food King supplies premium food products for international wholesale buyers, importers, and gourmet retailers.” | Yes |
| OG type | `website` | No |
| Generator | `v0.app` | Remove |
| Theme colour | `#fbf8f3` | No (design token) |
| Colour scheme | `light` | No |
| Favicon / icons | Not wired in metadata (files exist but are unreferenced) | Yes (favicon setting) |
| Canonical / OG image / Twitter / sitemap / robots | Missing | Yes |

### 2.4 Asset review

| Asset | Dimensions | Size | Used in | Assessment |
|---|---|---|---|---|
| `hero-dates.png` | 1024×1024 | 1.4 MB | Hero slide 1 | Square, cropped to full viewport; large file |
| `date-amber.png` | 1024×1024 | 1.5 MB | Hero slide 2 | Same |
| `date-coated.png` | 1024×1024 | 1.7 MB | Hero slide 3 | Same |
| `story-orchard.png` | 610×1024 | 1.3 MB | Story | Portrait, good for 4:5 crop; low width for retina |
| `journey-groves.png` | 1024×1024 | 2.7 MB | Journey step 1 | Square shown in a landscape panel; heavy crop; very large |
| `journey-grading.png` | 1024×1024 | 2.0 MB | Journey step 2 | Same |
| `journey-global.png` | 604×1024 | 860 KB | Journey step 3 | Portrait shown in a landscape panel; heavy crop |
| `fk-logo-full-transparent.png` | 984×1330 | 224 KB | Header, hero, footer | Fine |
| `icon.svg`, `icon-light-32x32.png`, `icon-dark-32x32.png`, `apple-icon.png` | 180×180 / 32×32 | < 3 KB each | **Not referenced** | No `app/favicon.ico` or `app/icon.*`; Next does not pick up `public/icon.svg` automatically |
| Product images (8) | 143×83 to 265×218 | 20–128 KB | Catalog cards | **Samples only** — the admin will replace them |
| Product hover images (8) | same as originals | 20–128 KB | Card hover | Samples only |
| Unused | `date-dry`, `date-soft`, `date-paste`, `date-semidry`, `date-stuffed`, `date-syrup`, `story-grove`, `journey-harvest`, `journey-export`, `journey-packing`, `fk-logo-full`, `fk-emblem-transparent` | 0.1–2.7 MB each | — | ~20 MB of unreferenced assets; do **not** import blindly |

`next.config.mjs` sets `images.unoptimized: true`, so these files are served as-is at full size. The Laravel build will use the framework's image pipeline to produce WebP/AVIF variants and will serve correctly sized images.

### 2.5 Findings by severity

| # | Severity | Finding | Impact | Resolution in the Laravel rebuild |
|---|---|---|---|---|
| 1 | **Critical** | Contact/wholesale form does not submit anywhere | Every lead is lost | `POST /contact` + Form Request + `contact_messages` + admin inbox + unread badge/bell (no email) |
| 2 | **Critical** | All content is hardcoded in JSX/TS | Any edit requires a developer + deploy | Content in database, rendered by Blade, edited in the admin |
| 3 | **Critical** | No backend or admin exists | No management, persistence, or audit | Single Laravel application with custom Blade admin |
| 4 | **Critical** | No contact-message storage/inbox/notification | No one knows a message arrived | `contact_messages` inbox, unread count, topbar bell, dashboard card |
| 5 | **High** | No product detail page | Visitors cannot read full product information | `/products/{slug}` page with gallery, description, details, related products |
| 6 | **High** | No SEO architecture for products | Product content cannot rank/share | Per-product metadata, canonical, JSON-LD, sitemap, slug redirects |
| 7 | **High** | Product images are 143×83–265×218 | Samples look soft when stretched | Admin replaces them; new uploads validated; samples imported as-is |
| 8 | **High** | Placeholder contact email/phone | Unusable details until changed | Admin edits contact details; seeded placeholders are clearly flagged |
| 9 | **High** | No `<h1>` on the home page | Weak SEO/a11y | Hidden `<h1>` on home; visible `<h1>` on product pages |
| 10 | **High** | Hero/journey images 1–3 MB + unoptimized | Poor LCP, especially mobile | Laravel image pipeline → WebP/AVIF, responsive `<img>`, preload hero |
| 11 | **High** | React/Framer Motion must be replaced | Visual/motion parity is the main delivery risk | Section-by-section port with a reference worktree and screenshot gate |
| 12 | **High** | Shared hosting may not support Laravel 13 or `artisan` | Project cannot be deployed or maintained | Go/no-go host audit before Phase 1 (section 2.7) |
| 13 | **High** | Docker and shared hosting are incompatible in production | False deployment assumption | Docker for dev/CI/release; shared-host file deployment; VPS if Docker in production |
| 14 | **Medium** | No tests, lint, or format scripts; two lockfiles | No regression safety; ambiguous install | PHPUnit/Dusk/Pint; one package manager; remove Next lockfiles |
| 15 | **Medium** | No canonical, `metadataBase`, OG image, favicon metadata, robots, sitemap | Weak sharing/SEO | Blade SEO partial + per-page metadata + icons + robots/sitemap |
| 16 | **Medium** | Hero auto-advances with no pause; reduced-motion not applied to carousel | WCAG 2.2.2 concern | Alpine pause on hover/focus; disable autoplay for reduced motion |
| 17 | **Medium** | No empty states when filters/featured list are empty | Broken-looking grid possible | Admin health warning + Blade/Alpine empty state |
| 18 | **Medium** | `netlify.toml`/Next SSR config | Wrong deployment model | Replace with shared-hosting deployment |
| 19 | **Medium** | Form inputs lack `name`; no error/loading states | Blocks real submission and accessibility | Blade form with names, old input, `@error`, submit state |
| 20 | **Medium** | No spam protection on a public lead form | Spam floods the inbox | Honeypot + encrypted timing + rate limits |
| 21 | **Medium** | No privacy notice/consent for PII | GDPR/compliance risk for EU buyers | Open decision; admin retention controls |
| 22 | **Medium** | `lib/products.ts` uses free-form category strings, no slugs | Unstable identity | Categories + slugs in the database |
| 23 | **Low** | Unused image assets (~20 MB) | Repo/deploy bloat | Import only referenced assets; archive the rest |
| 24 | **Low** | `metadata.generator = 'v0.app'` | Unprofessional metadata | Remove |
| 25 | **Low** | “Pickles” appears in marquee/SEO but has no category/products | Intentional future line | Admin can create the category when ready |
| 26 | **Low** | MOQ badge implemented but no product has an MOQ | Dead feature visually | Editable per product; leave unset until real |
| 27 | **Low** | No analytics conversion event | No lead-source insight | Not required in v1 |
| 28 | **Low** | `tsconfig.tsbuildinfo` and `foodking-refinement.patch` are committed | Repo noise | Remove from git during the rebuild |
| 29 | **Low** | `@vercel/analytics` only works on Vercel | No analytics on shared hosting | Remove; analytics out of scope for v1 |
| 30 | **Low** | `package.json` name is `my-project`; icons unreferenced | Unpolished metadata | Rename/remove Next files; wire icons via settings |
| 31 | **High** | No QR scan-address resolver | Printed QR codes have no destination | Per-product `qr_path`, `/q/{code}`, fallback resolver, 301 to product page |
| 32 | **Medium** | No explicit no-commerce guard | Accidental prices/offers could imply sales | No price fields; no `offers`/availability in JSON-LD; no cart/checkout; tests assert it |

### 2.6 What the Laravel rebuild must provide

1. **One Blade view hierarchy** that reproduces every home section and adds the product detail page.
2. **Alpine + vanilla JS** for the carousel, menu, filters, gallery, scroll-linked motion, reveals, cursor, and form submit state.
3. **A custom Blade admin** with authentication, roles, CRUD, media uploads, reordering, contact-message inbox, notifications, and audit log.
4. **A real contact pipeline** through a standard web POST, database storage, admin visibility, unread notifications, and no API/email.
5. **A complete SEO layer** for the home page and every product page.
6. **A QR scan-address resolver** that maps printed addresses to product pages with 301 redirects.
7. **A strict no-commerce policy** (no prices, offers, cart, checkout, stock).
8. **A correct shared-hosting deployment** with prebuilt assets, writable storage, and `artisan` access.
9. **A Docker Compose environment** for local development, CI, and reproducible release builds.
10. **A visual parity gate** before the Next.js app is removed.

### 2.7 Shared-hosting readiness audit (go/no-go before Phase 1)

Laravel 13 cannot run on every shared host. The following are **hard prerequisites**:

| Requirement | Why | If missing |
|---|---|---|
| PHP **8.3–8.5** | Laravel 13 minimum/maximum | Upgrade PHP or change host |
| MySQL 8.0+ / MariaDB 10.6+ | JSON columns, indexes, utf8mb4 | Use `text` casts or change host |
| Composer 2 and `php artisan` via SSH/cPanel terminal | Migrations, caches, storage link, password reset | A maintainable Laravel deploy is not practical; change host or use a deployment service |
| Ability to set the document root to `public/` (or edit `public_html/index.php` paths) | Security: app code must not be web-accessible | Use the documented path-adjustment pattern |
| Apache `mod_rewrite` (or Nginx equivalent) | Laravel routing | Enable it or change host |
| `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `curl`, `zip` | Laravel core | Enable extensions |
| `gd` or `imagick` | Laravel image pipeline | Enable one; otherwise no uploads/conversions |
| Writable `storage/` and `bootstrap/cache/` | Sessions/cache/logs/views | Fix permissions or change host |
| `symlink()` (preferred) | `storage:link` for public media | Use the media-serving route fallback |
| Cron (optional) | Inquiry pruning/any future scheduling | Core works without it; scheduled tasks do not |
| HTTPS | Admin security/SEO | Install Let's Encrypt or change host |
| Node.js **not required on the server** | Assets are built locally/CI | Upload `public/build` |
| Docker **not available** on typical shared hosting | Production is a file deployment | Docker runs locally/CI only; VPS if production Docker is required |

**No Redis, no queue daemon, no email, and no Node runtime are required on the production server.** The app uses file cache/sessions and the `sync` queue driver.

---

# Part B — Design

## 3. Architecture

### 3.1 Single Laravel application

```
Visitor / Admin
      │ HTTPS
      ▼
Apache/Nginx (shared hosting)
      │  document root → public/
      ▼
public/index.php
      │
      ▼
Laravel 13 (PHP-FPM)
      ├── GET  /                     HomeController → Blade (home sections)
      ├── GET  /products/{slug}      ProductController → Blade (product page)
      ├── GET  /q/{code}             QrRedirectController → 301 to product page
      ├── POST /contact              ContactController → DB → redirect + flash
      ├── GET  /admin/*              auth + role gates → Blade admin → Eloquent
      ├── GET  /media/*              storage response fallback (if symlink unavailable)
      └── GET  /sitemap.xml, /robots.txt
      │
      ├── MySQL / MariaDB
      ├── storage/app/public          (uploaded media)
      └── file cache / file sessions
```

**There is no API layer.** No `routes/api.php`, no JSON controllers, no Sanctum, no CORS, no `fetch`/XHR, no client-side data fetching. Every public page is a server-rendered Blade response; every form is a standard HTML POST with CSRF protection and a redirect (POST/Redirect/GET).

### 3.2 Why this stack fits the requirement

| Requirement | Implementation |
|---|---|
| Pure Laravel | One Laravel 13 app; no React/Next/Vue/Livewire/Filament/Inertia |
| No APIs | Blade routes/controllers only; standard form posts |
| Preserve appearance | Port exact Tailwind tokens/markup; reproduce motion with CSS + vanilla JS |
| Alpine.js | Carousel, mobile menu, filters, product gallery, upload previews, submit state, confirmations |
| TailwindCSS | Laravel Vite + Tailwind 4; exact design tokens |
| Product pages | Dedicated `/products/{slug}` Blade page per published product |
| No commerce | No price/stock fields, no cart/checkout, no offers/availability schema; enquiry CTA only |
| QR scan addresses | First-party route + Eloquent lookup; 301 redirect; no QR generation library in v1 |
| SEO | Server-rendered, unique metadata, canonical, JSON-LD, sitemap, redirects |
| Shared hosting | No Redis/queue/Node runtime; prebuilt assets; file cache/sessions |
| Docker | Compose for local/CI/release; shared-host production artifact |
| English/LTR | `lang="en" dir="ltr"` everywhere; English validation/admin |
| Admin-managed content | Custom Blade admin with database-backed sections, products, contact, media, SEO |

### 3.3 Technology stack

| Layer | Choice | Notes |
|---|---|---|
| Framework | **Laravel 13.x** (13.43.0 current) | PHP 8.3–8.5 |
| Views | **Blade** + anonymous/components | No Livewire, no Inertia |
| Interactivity | **Alpine.js 3.x** | Explicitly requested |
| Styling | **Tailwind CSS 4.3** + Vite | Laravel's default asset pipeline |
| Motion | Vanilla JS + CSS transitions/keyframes | No Framer Motion/React |
| Images | **Laravel's built-in image manipulation** (`Illuminate\Support\Facades\Image`) | Uses the documented Intervention Image driver; no media library package |
| Database | MySQL 8 / MariaDB 10.6 (host-provided) | utf8mb4; avoid vendor-specific SQL |
| Cache/session | File (shared hosting) | No Redis |
| Queue | `sync` | No daemon; image processing runs during the request |
| Email | **None in v1** | `MAIL_MAILER=log`; no mailables |
| Tests | PHPUnit 12 + Laravel HTTP tests + Laravel Dusk | PHPUnit is included with Laravel 13; Pest is not used |
| Formatting | Laravel Pint | First-party |
| Asset build | Vite (local/CI/Docker) | `public/build` uploaded; Node not needed on the server |
| Local/CI runtime | **Docker Compose** | app + MySQL + Node build + optional Dusk |
| Fonts | Self-hosted Playfair Display + Inter WOFF2 | Matches current `next/font` rendering; no external font request |

**Allowed runtime dependencies:** Laravel, Alpine.js, Tailwind CSS, Vite, `intervention/image` (required by Laravel's built-in image manipulation), and optionally Lenis (smooth-scroll utility only). **Not allowed:** React, Next.js, Vue, Livewire, Filament, Inertia, jQuery, Bootstrap, shadcn, Framer Motion, Spatie packages.

### 3.4 Repository layout (final state)

```
foodking/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Site/HomeController.php
│   │   │   ├── Site/ProductController.php
│   │   │   ├── Site/ContactController.php
│   │   │   ├── Site/SitemapController.php
│   │   │   ├── Site/RobotsController.php
│   │   │   ├── Site/QrRedirectController.php
│   │   │   ├── Site/FallbackController.php
│   │   │   └── Admin/...
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/ (or Gates in a provider)
│   ├── Services/
│   ├── Observers/
│   ├── View/Composers/
│   ├── Mail/ (empty in v1; reserved)
│   └── Console/Commands/AdminPassword.php
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── docker/
│   ├── php/
│   └── mysql/
├── public/
│   ├── build/            (Vite output, uploaded)
│   ├── fonts/            (self-hosted WOFF2)
│   ├── images/           (seed/reference images)
│   ├── index.php
│   └── .htaccess
├── resources/
│   ├── views/
│   │   ├── layouts/site.blade.php
│   │   ├── layouts/admin.blade.php
│   │   ├── partials/...
│   │   ├── products/show.blade.php
│   │   ├── components/...
│   │   └── admin/...
│   ├── css/app.css
│   └── js/
│       ├── app.js
│       ├── alpine/...
│       └── modules/...
├── routes/
│   ├── web.php
│   └── admin.php
├── storage/
├── tests/
│   ├── Feature/
│   ├── Unit/
│   └── Browser/          (Dusk)
├── docs/
├── docker-compose.yml
├── docker-compose.override.yml
├── Dockerfile
├── Makefile
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── .env.example
```

### 3.5 Migration strategy from Next.js

The current Next app must remain runnable as the visual reference while the Laravel app is built.

1. Tag the current commit `pre-laravel`.
2. Create a separate git worktree from that tag (e.g. `/tmp/foodking-reference`) and run it on port 3000.
3. In the main branch, scaffold Laravel 13 at the repository root, replacing the Next files (their history remains in git).
4. Port the home page section by section; compare against the reference at every breakpoint.
5. Build the product page, SEO layer, and QR redirect resolver; compare against the home design language.
6. Pass the visual/motion parity checklist (section 6.16).
7. Remove the reference worktree; tag `laravel-parity`.
8. Keep this document and deployment notes in `docs/`.

The Next app is never deployed again after the cutover. No dual-stack runtime.

### 3.6 Shared-hosting runtime

| Service | Configuration |
|---|---|
| Web server | Apache with `mod_rewrite` (or Nginx) |
| PHP | 8.3–8.5, OPcache enabled |
| Database | MySQL 8 / MariaDB 10.6, `utf8mb4_unicode_ci` |
| Cache | `file` |
| Sessions | `file` (or `database`) |
| Queue | `sync` |
| Mail | `log` (no email) |
| Filesystem | `public` disk + `storage:link` (or media route fallback) |
| Cron | Optional; only for pruning/future scheduling |
| Assets | Built locally/CI/Docker; `public/build` uploaded |
| TLS | Host-provided Let's Encrypt; force HTTPS |
| Backups | Host-level daily backups + periodic database export |

**No Node, Redis, Supervisor, Horizon, or queue worker is required on the server.**

### 3.7 Asset pipeline

- Vite (Laravel's default) compiles `resources/css/app.css` and `resources/js/app.js`.
- Tailwind 4 via `@tailwindcss/vite`; `@source` includes all Blade views.
- Alpine is bundled from `node_modules` (no CDN dependency).
- Fonts are self-hosted in `public/fonts` and declared with `@font-face` (`font-display: swap`).
- Build locally/CI/Docker: `npm ci && npm run build`; upload `public/build`, `public/fonts`, and `public/images`.
- Blade uses `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
- `public/build/manifest.json` must exist in production; the deployment checklist verifies it.

### 3.8 Docker Compose: development, CI, and release builds

**Important:** Docker Compose is **not** the production runtime on shared hosting. It is used to:

- run the app locally with the same PHP/MySQL versions,
- run tests and browser tests in CI,
- build `vendor` and `public/build` reproducibly,
- package a release artifact for shared hosting.

If Docker must run in production, the host must be a VPS/container platform; shared hosting cannot run Docker. This is a decision in section 13.

#### Services

| Service | Image | Purpose |
|---|---|---|
| `app` | PHP 8.4/8.5 + Apache (project Dockerfile) | Laravel app, `artisan`, PHPUnit |
| `db` | MySQL 8.4 | Local/test database, named volume |
| `node` | Node 24 | Vite dev server / asset build (profile `dev` or one-off) |
| `dusk` | Chromium/Selenium (optional profile) | Laravel Dusk browser tests |

No Redis, queue worker, or mail service is needed.

#### Dockerfile stages

1. **`assets`** — `node:24`, copy `package*.json`, `npm ci`, copy `resources/`, run `npm run build`.
2. **`vendor`** — `composer:2`, copy `composer.*`, run `composer install --no-dev --optimize-autoloader` (with the production PHP platform).
3. **`app`** — `php:8.4-apache` (or 8.5), install `pdo_mysql`, `mbstring`, `gd`/`imagick`, `intl`, `zip`, `opcache`; copy app, `vendor`, `public/build`; set document root to `public`; set permissions for `storage`/`bootstrap/cache`; enable OPcache.
4. **`dev`** (optional target) — includes dev dependencies, Xdebug optional, bind-mounted source.

#### Commands

```bash
# Start local stack
docker compose up -d --build

# Install PHP dependencies
docker compose exec app composer install

# App setup
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed

# Asset dev server
docker compose --profile dev up node

# Production asset build
docker compose run --rm node npm ci
docker compose run --rm node npm run build

# Tests
docker compose exec app php artisan test
docker compose --profile dusk run --rm dusk php artisan dusk

# Release artifact for shared hosting
make release   # builds vendor + public/build, writes release.tar.gz
```

#### Docker vs shared hosting

| Concern | Local/CI (Docker) | Production (shared hosting) |
|---|---|---|
| Runtime | Containers | Apache/PHP-FPM on the host |
| PHP version | Pinned image | Host-selected 8.3–8.5 |
| Database | MySQL 8.4 container | Host MySQL/MariaDB |
| Assets | Built in `node` stage | Uploaded `public/build` |
| Vendor | Composer in `vendor` stage | Uploaded `vendor` or Composer on host |
| Queue | `sync` | `sync` |
| Email | `log` | `log` |
| SEO | Same code | Same code |

**Release workflow:** `make release` runs Composer (no-dev) and Vite inside Docker, then packages the app, `vendor`, `public/build`, and required assets. Upload that artifact; run `artisan migrate`/`optimize` on the host.

#### Docker notes

- Use `compose.override.yml` for local bind mounts and Xdebug; do not use it in production.
- Set `APP_URL=http://localhost:8080` locally; production uses the real HTTPS URL.
- MySQL volume persists data; `docker compose down -v` destroys it.
- If the production host is MariaDB 10.6 and Docker uses MySQL 8.4, avoid vendor-specific SQL and test migrations against both where possible.
- Dusk needs Chromium; the optional `dusk` profile keeps it out of the normal stack.
- Docker is not an excuse to add Redis/queues/email; the app remains shared-hosting compatible.

## 4. Content model

### 4.1 Principles

1. **Fixed sections, typed fields.** No page builder. Each section has a dedicated table, Blade partial, admin form, and validation.
2. **Database is the source of truth.** No content remains in Blade/JS after seeding.
3. **Plain text only.** No raw HTML, no WYSIWYG. Blade escapes output. This preserves typography and eliminates stored XSS.
4. **Explicit ordering.** `sort_order` on every repeatable collection; admin up/down controls.
5. **Explicit visibility.** Products are draft/published/archived; slides, steps, marquee items, terms, and links have `is_active`.
6. **No section hiding.** Hiding “Story” would break `#story` navigation. The marquee is the only exception (no anchor).
7. **English/LTR only.** `lang="en" dir="ltr"`; English validation messages and admin labels.
8. **UTC storage, Tehran display.** Timestamps are UTC; admin displays `Asia/Tehran` (IRST) in English format.
9. **No email assumptions.** Contact messages are stored and read in the admin; no mail side effects.
10. **SEO fields are content.** Every product and page-level setting that affects metadata is editable and validated.
11. **No commerce.** The site is a product-introduction catalogue. There are no prices, cart, checkout, payments, stock, availability, orders, or customer accounts. Product pages use an enquiry CTA only.
12. **Stable QR scan addresses.** Each product may have one unique printed scan address that permanently redirects to its product page; the address is independent of the product slug.

### 4.2 Entities

| Model | Table | Type | Purpose |
|---|---|---|---|
| `User` | `users` | collection | Admin accounts, role, active state |
| `SiteSetting` | `site_settings` | singleton | Identity, contact, SEO defaults, header CTA |
| `Media` | `media` | polymorphic collection | Uploaded images and conversions |
| `HeroSetting` | `hero_settings` | singleton | Autoplay, scroll label |
| `HeroSlide` | `hero_slides` | collection | Hero images + alt + order |
| `MarqueeSetting` | `marquee_settings` | singleton | Speed, active |
| `MarqueeItem` | `marquee_items` | collection | Marquee phrases |
| `StorySection` | `story_sections` | singleton | Story copy, quote, badge, image |
| `JourneySetting` | `journey_settings` | singleton | Journey heading/intro |
| `JourneyStep` | `journey_steps` | collection | 3 journey cards |
| `CatalogSetting` | `catalog_settings` | singleton | Catalog heading, filter/CTA labels |
| `Category` | `categories` | collection | Product categories |
| `Product` | `products` | collection | Products, images, details, SEO, visibility |
| `WholesaleSetting` | `wholesale_settings` | singleton | Wholesale copy, form copy, success copy |
| `TradeTerm` | `trade_terms` | collection | Incoterms/packaging/etc. |
| `NavigationLink` | `navigation_links` | collection | Header + footer links |
| `FooterSetting` | `footer_settings` | singleton | About, headings, copyright |
| `ContactMessage` | `contact_messages` | collection | Submitted contact/wholesale messages |
| `InquiryNote` | `inquiry_notes` | collection | Internal notes on a message |
| `AuditLog` | `audit_logs` | collection | Audit trail |
| `Redirect` | `redirects` | collection | 301 redirects for changed product slugs |

### 4.3 Schema

All tables use `id`, `timestamps()`, `utf8mb4`, InnoDB. Singleton tables are seeded with one row and accessed via `firstOrCreate`.

#### `users`

| Column | Type | Notes |
|---|---|---|
| `name` | string(120) | |
| `email` | string(190), unique | Login |
| `password` | string | Hashed |
| `role` | string(20) | Enum: `super_admin`, `editor`, `sales` |
| `is_active` | boolean, default true | Inactive users cannot log in |
| `must_change_password` | boolean, default false | Forced change after provisioning/reset |
| `last_login_at` | timestamp, nullable | Updated on login |
| `remember_token` | string, nullable | Standard Laravel |
| `email_verified_at` | timestamp, nullable | Standard Laravel (unused without email) |

No roles/permissions tables; a three-role enum + Gates is sufficient and avoids third-party packages.

#### `site_settings` (singleton)

| Column | Type | Default / notes |
|---|---|---|
| `site_name` | string(40) | `Food King` |
| `tagline` | string(120) | `Pure. Premium. Perfect.` |
| `logo_alt` | string(160) | `Food King crest` |
| `contact_email` | string(190) | Placeholder seeded; admin edits |
| `contact_phone` | string(50) | Placeholder seeded; admin edits |
| `contact_phone_href` | string(60), nullable | `tel:` value; derived if empty |
| `contact_hours` | string(120) | `Sun–Thu, 08:00–17:00 IRST` |
| `header_cta_label` | string(60), nullable | `Request a Quote` |
| `header_cta_href` | string(2048), nullable | `#wholesale` |
| `seo_title` | string(190) | Home title |
| `seo_description` | string(320) | Home description |
| `seo_keywords` | json (array) | |
| `og_title` | string(190), nullable | Falls back to `seo_title` |
| `og_description` | string(320), nullable | Falls back to `seo_description` |
| `timezone` | string(64) | `Asia/Tehran` |

Media collections: `logo` (required), `og_image` (optional), `favicon` (optional).

#### `media`

| Column | Type | Notes |
|---|---|---|
| `mediable_type` | string | Model class |
| `mediable_id` | unsignedBigInteger | Model id |
| `collection` | string(40) | `logo`, `image`, `hover_image`, `gallery`, `og_image`, `favicon` |
| `disk` | string(40) | `public` |
| `path` | string(2048) | Original stored path |
| `filename` | string(255) | Original name for admin display |
| `mime_type` | string(100) | |
| `size` | unsignedBigInteger | Bytes |
| `width` | unsignedInteger, nullable | |
| `height` | unsignedInteger, nullable | |
| `dominant_color` | string(7), nullable | Placeholder colour |
| `alt` | string(160), nullable | Gallery image alt; product main/hover alt live on the product |
| `conversions` | json, nullable | Paths for `thumb`, `card`, `web` |
| `sort_order` | unsignedInteger | Gallery order |

Index: `(mediable_type, mediable_id, collection)`. Deleting a model deletes its media. A media row in use cannot be deleted from the library.

#### `hero_settings` (singleton)

| Column | Type | Default |
|---|---|---|
| `autoplay_seconds` | unsignedSmallInteger | `5` (0 = off) |
| `scroll_label` | string(40) | `Scroll` |

#### `hero_slides`

| Column | Type | Notes |
|---|---|---|
| `alt` | string(160) | Required, min 5 chars |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |

Media collection: `image` (required).

#### `marquee_settings` (singleton)

| Column | Type | Default |
|---|---|---|
| `speed_seconds` | unsignedSmallInteger | `45` (10–120) |
| `is_active` | boolean | `true` |

#### `marquee_items`

| Column | Type | Notes |
|---|---|---|
| `label` | string(80) | Required |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |

#### `story_sections` (singleton)

| Column | Type | Notes |
|---|---|---|
| `eyebrow` | string(80) | `Our Story` |
| `heading` | string(120) | `Rooted in` |
| `heading_accent` | string(120) | `honest quality` |
| `body_primary` | text | First paragraph |
| `body_secondary` | text, nullable | Second paragraph |
| `quote` | text, nullable | Rendered inside curly quotes by Blade |
| `badge_title` | string(60), nullable | `Pure.` |
| `badge_subtitle` | string(80), nullable | `Premium. Perfect.` |
| `image_alt` | string(160) | Required if image present |

Media collection: `image` (required).

#### `journey_settings` (singleton)

| Column | Type | Notes |
|---|---|---|
| `eyebrow` | string(80) | `From Source to Table` |
| `heading` | string(120) | `The Journey` |
| `note` | text, nullable | Desktop-only side note |

#### `journey_steps`

| Column | Type | Notes |
|---|---|---|
| `number` | string(8) | `01`, editable |
| `title` | string(120) | |
| `body` | text | |
| `image_alt` | string(160) | Required |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |

Media collection: `image` (required).

#### `catalog_settings` (singleton)

| Column | Type | Notes |
|---|---|---|
| `eyebrow` | string(80) | `The Catalog` |
| `heading` | string(120) | `Quality across` |
| `heading_accent` | string(120) | `every product` |
| `body` | text | Intro paragraph |
| `featured_filter_label` | string(40) | `Featured` |
| `all_filter_label` | string(40) | `All Products` |
| `product_cta_label` | string(40) | `Enquire` |
| `empty_state_text` | string(190), nullable | Used only when no products match |

#### `categories`

| Column | Type | Notes |
|---|---|---|
| `name` | string(80) | `Dates` |
| `slug` | string(80), unique | `dates` |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |

Products belong to one category. Deletion is blocked while products reference it; the admin reassigns first.

#### `products`

| Column | Type | Notes |
|---|---|---|
| `category_id` | FK categories, restrictOnDelete | |
| `name` | string(120) | |
| `slug` | string(120), unique | Public URL `/products/{slug}` |
| `description` | text | Short description (card + page intro) |
| `long_description` | text, nullable | Product-page body copy |
| `origin` | string(80), nullable | |
| `packaging` | string(80), nullable | |
| `moq` | string(80), nullable | Shown on hover + detail page |
| `info` | string(80), nullable | Detail-page detail |
| `is_featured` | boolean | Default false |
| `status` | string(20) | `draft`, `published`, `archived` |
| `sort_order` | unsignedInteger | |
| `image_alt` | string(160) | Required |
| `hover_image_alt` | string(160), nullable | Falls back to name |
| `meta_title` | string(190), nullable | SEO override |
| `meta_description` | string(320), nullable | SEO override |
| `qr_path` | string(255), nullable, unique | Normalized scan address path, e.g. `/q/mazafati-8f3a` or `/scan/abc123`. Full URLs are normalized to a path; 255 keeps the MySQL unique index within limits. |

Media collections: `image` (required), `hover_image` (optional), `gallery` (optional, multiple).

Indexes: `(status, sort_order)`, `(category_id, status, sort_order)`, `(is_featured, status)`, `slug` unique, `qr_path` unique.

**No price columns.** No `price`, `currency`, `sale_price`, `availability`, `stock`, or `sku`-as-price fields are added. The catalogue is descriptive only.

#### `redirects`

| Column | Type | Notes |
|---|---|---|
| `from_path` | string(255), unique | e.g. `/products/old-slug`; 255 keeps the MySQL unique index within limits |
| `to_path` | string(2048) | e.g. `/products/new-slug` |
| `status_code` | unsignedSmallInteger | `301` (default) or `302` |

Auto-created when a product slug changes. A fallback route checks this table before returning 404. This preserves SEO and old links.

#### QR scan addresses

Each product MAY have one `qr_path`. It is the address printed inside the QR code on the package. When a visitor opens it, the app responds with a **301 permanent redirect** to `/products/{slug}`.

- **Accepted input:** either a path (`/q/mazafati-8f3a`, `/scan/abc123`) or a full URL (`https://foodking.example/q/mazafati-8f3a`). Full URLs are normalized to their path; the host must point to this site.
- **Storage:** lowercase, leading slash, no trailing slash, no query string, no fragment, no `..`.
- **Uniqueness:** `qr_path` is unique; it cannot equal a reserved route, another product’s address, or an existing redirect source.
- **Generated prefix:** `/q/{code}` is the recommended, collision-resistant prefix. Arbitrary existing printed paths are supported through the fallback resolver.
- **Stability:** changing the product slug does **not** change the QR address; the QR continues to redirect to the new product URL. If the admin changes the QR address itself, the old path is added to `redirects` (301 to the product page), so already-printed codes keep working.
- **Unpublished products:** the QR address returns 404 while the product is not published.
- **Multiple codes:** v1 supports one scan address per product. A `product_qr_codes` table for multiple aliases is a P2 extension.
- **QR image generation:** not required in v1 because the codes are already printed. The admin can copy the resolved URL for future printing. Optional QR image generation is a P2 tool.

**Routing:**

- `GET /q/{code}` → `QrRedirectController@show` → 301 to the product page.
- Any other unmatched path → `FallbackController` checks (1) `redirects`, (2) `products.qr_path`, then 404.
- The QR address is never canonical and is never included in the sitemap. The product page remains the single indexable URL.

#### `wholesale_settings` (singleton)

| Column | Type | Notes |
|---|---|---|
| `eyebrow` | string(80) | `Wholesale & Export` |
| `heading` | string(120) | `Let's move` |
| `heading_accent` | string(120) | `quality together` |
| `body` | text | |
| `submit_label` | string(60) | `Request a Quotation` |
| `success_title` | string(120) | `Thank you` |
| `success_body` | text | |
| `reset_label` | string(60) | `Send another enquiry` |
| `mixed_option_label` | string(80) | `Mixed / Not sure yet` |
| `form_copy` | json | Fixed label/placeholder keys |

`form_copy` structure (keys fixed in code; values editable):

```json
{
  "labels": {
    "full_name": "Full name",
    "company": "Company",
    "email": "Email",
    "destination_country": "Destination country (optional)",
    "product_interest": "Product of interest",
    "estimated_volume": "Estimated volume",
    "message": "Message"
  },
  "placeholders": {
    "full_name": "Your name",
    "company": "Company name",
    "email": "you@company.com",
    "destination_country": "e.g. Germany",
    "product_interest": "Select a category",
    "estimated_volume": "e.g. 20 MT / month",
    "message": "Tell us about your market and requirements"
  }
}
```

#### `trade_terms`

| Column | Type | Notes |
|---|---|---|
| `label` | string(60) | `Incoterms` |
| `value` | string(160) | `FOB, CIF & CFR from Bandar Abbas` |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |

#### `navigation_links`

| Column | Type | Notes |
|---|---|---|
| `location` | string(10) | `header` or `footer` |
| `label` | string(60) | |
| `href` | string(2048) | `#top`, `#story`, `#journey`, `#catalog`, `#wholesale`, or absolute `https://` |
| `sort_order` | unsignedInteger | |
| `is_active` | boolean | Default true |
| `open_in_new_tab` | boolean | Default false |

The header CTA is in `site_settings`.

#### `footer_settings` (singleton)

| Column | Type | Notes |
|---|---|---|
| `about` | text | |
| `explore_heading` | string(60) | `Explore` |
| `contact_heading` | string(60) | `Get in Touch` |
| `copyright_text` | string(190) | Supports `{year}` |

`tagline` and contact details live in `site_settings`.

#### `contact_messages`

| Column | Type | Notes |
|---|---|---|
| `reference` | string(32), unique | `FK-20261130-0007` |
| `full_name` | string(120) | |
| `company` | string(160) | |
| `email` | string(190) | Indexed |
| `destination_country` | string(80), nullable | |
| `category_id` | FK categories, nullable, nullOnDelete | For reporting |
| `product_id` | FK products, nullable, nullOnDelete | When sent from a product page |
| `product_interest` | string(80) | Snapshot label |
| `product_name` | string(120), nullable | Snapshot product name |
| `estimated_volume` | string(80), nullable | |
| `message` | text, nullable | |
| `status` | string(20) | `new`, `in_progress`, `quoted`, `won`, `lost`, `spam`, `archived` |
| `assigned_to` | FK users, nullable, nullOnDelete | |
| `source` | string(20) | `web` |
| `ip_address` | string(45), nullable | |
| `user_agent` | string(500), nullable | |
| `spam_reason` | string(80), nullable | Why it was rejected/marked |
| `read_at` | timestamp, nullable | Set when an admin opens the message |
| `last_contacted_at` | timestamp, nullable | |

Indexes: `(status, created_at)`, `email`, `reference`, `assigned_to`, `read_at`.

#### `inquiry_notes`

| Column | Type | Notes |
|---|---|---|
| `contact_message_id` | FK, cascadeOnDelete | |
| `user_id` | FK users, nullOnDelete | |
| `body` | text | Internal only |

#### `audit_logs`

| Column | Type | Notes |
|---|---|---|
| `user_id` | FK users, nullable | Null for CLI/system |
| `event` | string(40) | `created`, `updated`, `deleted`, `login`, `login_failed`, `exported`, `password_reset`, `message_read` |
| `auditable_type` | string, nullable | |
| `auditable_id` | unsignedBigInteger, nullable | |
| `description` | string(255) | |
| `old_values` | json, nullable | Sensitive fields omitted |
| `new_values` | json, nullable | Sensitive fields omitted |
| `ip_address` | string(45), nullable | |
| `user_agent` | string(500), nullable | |

Index: `(auditable_type, auditable_id)`, `(event, created_at)`, `user_id`.

#### Framework tables

`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. No API/Sanctum tables.

### 4.4 Relationships

```mermaid
erDiagram
    CATEGORY ||--o{ PRODUCT : contains
    CATEGORY ||--o{ CONTACT_MESSAGE : "interest (nullable)"
    PRODUCT ||--o{ CONTACT_MESSAGE : "product (nullable)"
    CONTACT_MESSAGE ||--o{ INQUIRY_NOTE : has
    USER ||--o{ INQUIRY_NOTE : writes
    USER ||--o{ CONTACT_MESSAGE : assigned
    USER ||--o{ AUDIT_LOG : performs
    PRODUCT ||--o{ MEDIA : "image / hover / gallery"
    HERO_SLIDE ||--o{ MEDIA : image
    STORY_SECTION ||--o{ MEDIA : image
    JOURNEY_STEP ||--o{ MEDIA : image
    SITE_SETTING ||--o{ MEDIA : "logo / og / favicon"
    PRODUCT ||--o{ REDIRECT : "slug/QR changes"
```

Singleton tables have no external relations. `Media` is polymorphic (`mediable`).

### 4.5 Visibility and ordering

| Entity | Rule |
|---|---|
| Story, journey, catalog, wholesale, footer, hero | Always rendered; no hide toggle |
| Hero slides, journey steps, marquee items, trade terms, navigation links | Rendered only when `is_active`; ordered by `sort_order, id` |
| Categories | Catalog filter appears only if active and has at least one published product; contact select includes all active categories |
| Products | Rendered only when `status = published` **and** the category is active; `archived` hidden; product page returns 404 otherwise |
| Marquee | Hidden if `is_active = false` (no anchor) |
| Header CTA | Hidden if label or href is empty |
| Draft products | Visible in admin only |

**Deliberate omissions:** no soft deletes (slugs stay reusable; deletion is confirmed and audited; backups cover recovery), no section hiding, no scheduled publishing in v1, no page builder.

### 4.6 Content health warnings

The admin dashboard SHOULD warn when:

- no active hero slides;
- no active journey steps;
- no active marquee items while the marquee is active;
- no active trade terms;
- no published products;
- no featured products (the catalog falls back to all products);
- a product image is below the recommended width;
- a published product has no hover image (informational);
- a published product has a short description under 80 characters;
- a published product has no `long_description` (product page will be thin);
- a published product is missing `meta_title`/`meta_description`;
- a product page has no gallery images (informational);
- unread contact messages.

Blade/Alpine MUST degrade gracefully when a collection is empty (logo-only hero, hidden marquee, empty catalog message).

### 4.7 Media handling

- **Custom `Media` model**, polymorphic relation; no Spatie Media Library.
- **Laravel's built-in image manipulation** (`Image` facade) for orientation, scaling, WebP/AVIF conversion, quality, dominant colour, and storage. This is the only non-framework PHP dependency (`intervention/image`), required by Laravel's documented image feature.
- **Accepted uploads:** JPEG, PNG, WebP, AVIF. **SVG is not accepted from admin uploads** (XSS). The seeded favicon may be the existing trusted SVG; new favicons should be PNG/ICO.
- **Limits:** max 8 MB; min width 800 px for new uploads; max 8000 px; re-encode to strip EXIF.
- **Conversions:** `thumb` (320 px), `card` (900 px), `web` (2000 px), WebP quality 80–85; never upscale beyond the original. Originals retained.
- **Storage:** `storage/app/public/media/{id}`; `storage:link` preferred. If symlink is unavailable, a `GET /media/{path}` route streams files with cache headers (file response, not an API). That route MUST reject path traversal (`..`), allow only files under the media directory, and never execute uploaded files.
- **Seeding:** copy only the 24 referenced files from `public/images` (logo, 3 hero, 1 story, 3 journey, 8 products, 8 hover) into media records; preserve alt text. Unused images are not imported.
- **Samples:** the current product images are below the new minimum. They are imported as-is for visual parity and flagged in the admin. The admin replaces them with better photographs. Existing samples are exempt from the upload minimum; new replacements are validated.
- **Product gallery:** optional `gallery` collection; the main image is always first, the hover image can be used as a secondary gallery image if no gallery exists. Gallery images use the `media.alt` column (per-image alt for SEO); product main/hover alt remains on the product. The admin gallery uploader includes an alt field.
- **Deletion:** deleting a model deletes its media; the media library blocks deletion while a media row is attached.

### 4.8 Caching (no API)

- The home page data is cached with `Cache::rememberForever('site.home', ...)` using the file cache.
- Product page data MAY be cached per product (`site.product.{id}`) and forgotten on save/delete.
- A shared `ClearsSiteCache` observer calls `Cache::forget(...)` on content/media changes.
- Admin pages are never cached.
- `php artisan optimize` / `view:cache` on deploy; clear caches after deploy.
- No ETag/JSON response caching because there is no API. The HTML response can still receive normal HTTP cache headers, but the page is session-aware because of CSRF/flash; do not full-page cache it.

### 4.9 Seed mapping

| Target | Rows | Source |
|---|---|---|
| `site_settings` | 1 | `layout.tsx` metadata, footer contact, header CTA |
| `hero_settings` | 1 | `hero.tsx` (5000 ms, `Scroll`) |
| `hero_slides` | 3 | `hero.tsx` slides + alt |
| `marquee_settings` | 1 | `markets-marquee.tsx` (45 s) |
| `marquee_items` | 9 | `markets-marquee.tsx` |
| `story_sections` | 1 | `story.tsx` |
| `journey_settings` | 1 | `journey.tsx` |
| `journey_steps` | 3 | `journey.tsx` |
| `catalog_settings` | 1 | `catalog.tsx` + `product-card.tsx` labels |
| `categories` | 1 | `lib/products.ts` (`Dates`) |
| `products` | 8 | `lib/products.ts`; `long_description`/SEO left empty for admin |
| `wholesale_settings` | 1 | `wholesale.tsx` copy + form labels |
| `trade_terms` | 4 | `wholesale.tsx` |
| `navigation_links` | 8 | header (4) + footer (4) |
| `footer_settings` | 1 | `site-footer.tsx` |
| `media` | 24 | Referenced files in `public/images` |
| `users` | 1 | Env-seeded super admin (password changed on first login) |
| `redirects` | 0 | Created automatically on slug changes |

Seeders use `updateOrCreate` keyed by slug/section key/`id = 1`, so they are idempotent.

### 4.10 Data integrity

- Product/category `slug` unique, lowercase `[a-z0-9-]`, generated from the name but editable.
- Changing a product slug creates/updates a 301 redirect from the old path.
- Changing a product `qr_path` creates a 301 redirect from the old QR path to the product page, so printed codes never break.
- Category deletion blocked while products reference it.
- Product deletion confirmed; audit records the deleted payload; old product URL returns 404 (or a redirect if configured).
- Last active super admin cannot be deleted or deactivated.
- Contact messages are never hard-deleted by non-super-admins; statuses/archiving are the default.
- All timestamps UTC; admin displays `Asia/Tehran`.
- No numeric price fields (the site has no prices).

## 5. Admin panel (custom Blade)

### 5.1 Why custom Blade instead of Filament

The requirement is a pure Laravel stack with Blade + Alpine + Tailwind and no extra admin framework. Filament/Livewire would add a second UI framework and a large dependency surface. A custom admin is more work but keeps the application fully within the requested stack and gives exact control over the forms, validation, SEO fields, and shared-hosting behaviour.

### 5.2 Information architecture

```
Dashboard
Content
  ├── Hero                 (settings + slides)
  ├── Marquee              (settings + items)
  ├── Story                (settings)
  ├── Journey              (settings + steps)
  ├── Catalog
  │   ├── Catalog copy     (settings)
  │   ├── Products         (CRUD + product-page fields + SEO)
  │   └── Categories       (CRUD)
  ├── Wholesale            (settings + trade terms)
  ├── Footer               (settings)
  └── Navigation           (header/footer links)
Messages                   (contact inbox, unread badge, notes, export)
Media                      (library)
Settings                   (site identity, contact, SEO defaults, header CTA)
Users                      (accounts, roles, password reset)
Audit log                  (read-only)
```

All admin UI is **English/LTR**, responsive, and uses the brand accent colours (gold/burgundy/ink) on neutral surfaces.

### 5.3 Layout and reusable components

`resources/views/layouts/admin.blade.php`:

- `<html lang="en" dir="ltr">`.
- Fixed sidebar (collapsible on mobile via Alpine) with grouped navigation, active states, and an unread-message badge.
- Top bar: page title, “View site”, **notification bell** with unread count, user menu, logout.
- Browser title prefix `(N)` when there are unread messages.
- Flash messages and validation summary.
- `@yield('content')`.
- `@vite(...)`.

Reusable anonymous Blade components:

| Component | Purpose |
|---|---|
| `x-admin.field` | Label, input, help text, `@error` |
| `x-admin.textarea` | Textarea with character count optional |
| `x-admin.select` | Select with old/selected handling |
| `x-admin.checkbox` | Checkbox + hidden `0` input |
| `x-admin.image-upload` | File input + Alpine preview + current image + alt field |
| `x-admin.gallery-upload` | Multiple images + per-image alt + order |
| `x-admin.table` | Table wrapper, empty state, bulk-action slot |
| `x-admin.pagination` | Laravel paginator with Tailwind styles |
| `x-admin.flash` | Success/error banner |
| `x-admin.confirm` | Alpine confirmation modal for destructive forms |
| `x-admin.sort-buttons` | Accessible up/down forms for `sort_order` |
| `x-admin.badge` | Status/role pills |
| `x-admin.stat` | Dashboard statistic card |
| `x-admin.seo-preview` | Title/description/URL preview with length counters |

Forms use `@csrf`, `@method(...)`, `old(...)`, and `@error(...)`. There is no Livewire; every save is a normal request/redirect.

### 5.4 Screen-by-screen specification

#### Dashboard

- Stat cards: new messages, unread messages, published products, draft products, categories, media files.
- “Email notifications are disabled in v1 — monitor the Messages inbox” notice.
- Recent messages (5) with name/company, interest/product, status, time.
- Content health warnings (section 4.6) with links, including SEO warnings.
- Recent audit entries.
- Quick actions: Add product, View site, Open messages.

#### Hero

- Settings form: autoplay seconds (0 or 2–15), scroll label (required).
- Slides list: thumbnail, alt, active, order, edit/delete.
- Add/Edit slide: image upload (required), alt (required), active, sort.
- Up/down ordering; warn if zero active slides.

#### Marquee

- Settings: speed seconds (10–120), active.
- Items list: label, active, order.
- Add/Edit item: label, active, sort.

#### Story

- Form: eyebrow, heading, heading accent, paragraph 1, paragraph 2, quote, badge title/subtitle, image upload + alt.
- “View section” link to `/#story`.

#### Journey

- Settings: eyebrow, heading, note.
- Steps list: number, title, image thumbnail, active, order.
- Add/Edit step: number, title, body, image + alt, active, sort.

#### Catalog copy

- Form: eyebrow, heading, heading accent, body, featured filter label, all-products label, product CTA label, empty-state text.
- Links to Products/Categories.

#### Products

- Index: thumbnail, name, category, featured toggle, status, order, updated, QR status, SEO warning icon.
- Filters: status, category, featured, has hover image, missing SEO fields, has/missing QR address; search by name/slug/description/QR path.
- Bulk: publish, unpublish, archive, feature, unfeature, change category, delete (typed confirmation).
- Reorder: up/down.
- Create/Edit:
  - **Card/home:** name, slug (auto from name if blank), category, short description.
  - **Product page:** long description (optional but recommended), main image + alt, hover image + alt, gallery images + alt.
  - **Details:** origin, packaging, MOQ, info (optional, max 80).
  - **Visibility:** status, featured, sort.
  - **QR scan address:** one field accepting a path or full URL; helper explains that this is the address inside the printed QR code and that visiting it 301-redirects to the product page. Shows the resolved absolute URL with a copy button, a “Suggest `/q/…` code” button, a warning that the host must point to this site, and a warning if the product is not published. Rejects reserved routes, `..`, query strings, and duplicates.
  - **SEO:** meta title (fallback generated), meta description (fallback from short description), canonical preview (`/products/{slug}`), OpenGraph image (main image fallback), search/social preview component, length counters, warning if the description is too short.
  - **Slug change:** warning that old URL will 301 to the new one; QR address stays stable.
  - “View product page” when published.
- Validation: required name/slug/category/short description/image/alt; image type/size; slug format; meta lengths; `qr_path` unique/normalized/reserved-path-safe.

#### Categories

- Index: name, slug, product count, active, order.
- Create/Edit: name, slug, active, sort.
- Delete blocked with products; reassign first.

#### Wholesale

- Form: eyebrow, heading, heading accent, body, submit label, success title, success body, reset label, mixed-option label.
- “Form labels & placeholders”: seven label + seven placeholder inputs (fixed keys, no add/remove).
- Trade terms list: label, value, active, order.
- Link to Messages.

#### Footer

- Form: about, explore heading, contact heading, copyright template (`{year}`).
- Helper: contact email/phone/hours are edited in **Settings → Contact**.
- Show resolved copyright preview for the current year.

#### Navigation

- Index grouped/filterable by location: label, href, active, new tab, order.
- Create/Edit: location, label, href. Href offers anchors (`#top`, `#story`, `#journey`, `#catalog`, `#wholesale`) or an external `https://` URL.
- Header CTA is in **Settings → Header**.

#### Messages

- Index: unread dot, reference, name/company, email, interest/product, volume, country, received, status, assignee.
- Default filter: all; quick filter “Unread”.
- Filters: status, read/unread, date range, category, country, assignee; search by reference/name/company/email/product.
- Bulk: mark read/unread, mark in progress, mark spam, archive, assign to me.
- Show: all fields, clickable `mailto:`, product link if present, status/assignee form, “last contacted” timestamp, internal notes timeline, add note, copy email, delete (super admin).
- Opening a message sets `read_at` if empty and decrements the unread badge.
- “Mark all read” action.
- CSV export respects filters; UTF-8 BOM; export audited.
- Sidebar badge = unread count; topbar bell = latest unread messages + count.
- **No email actions** (no resend/auto-reply in v1).

#### Media

- Grid/list: thumbnail, filename, dimensions, size, collection, owner, created.
- Filters: collection, type, below-recommended-size.
- Upload (same validation), preview, copy URL, delete (blocked if in use).
- Alt text is edited on the owning record or the gallery uploader.

#### Settings

- **Identity:** site name, tagline, logo + alt, favicon.
- **Contact:** email, phone, `tel:` link, hours.
- **Header:** CTA label + href.
- **SEO:** default title, description, keywords, OG title/description, OG image.
- **Advanced:** timezone (read-only informational in v1), environment info.

#### Users

- Index: name, email, role, active, last login.
- Create/Edit: name, email, role, active, must-change-password, initial password (shown once).
- Reset password action (sets a temporary password, forces change, audits).
- Guard: cannot delete/deactivate the last active super admin; cannot remove your own super-admin role.

#### Audit log

- Read-only table: date, user, event, subject, description, IP.
- Filters: user, event, subject type, date.
- Detail modal/page with old/new values (sensitive fields excluded).

### 5.5 Routes and controllers

Public routes (`routes/web.php`):

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/` | `Site\HomeController` | `home` |
| GET | `/products/{product:slug}` | `Site\ProductController@show` | `products.show` |
| GET | `/q/{code}` | `Site\QrRedirectController@show` | `qr.redirect` |
| POST | `/contact` | `Site\ContactController@store` | `contact.store` |
| GET | `/sitemap.xml` | `Site\SitemapController` | `sitemap` |
| GET | `/robots.txt` | `Site\RobotsController` | `robots` |
| GET | `/media/{path}` | `Site\MediaController@show` (fallback only) | `media.show` |
| fallback | any 404 | `Site\FallbackController` (checks `redirects`, then `products.qr_path`) | — |

Admin routes (`routes/admin.php`, prefix `/admin`, name `admin.`, middleware `auth`, `active`, `password.changed`):

| Method | URI | Controller | Ability |
|---|---|---|---|
| GET | `/admin` | `DashboardController` | authenticated |
| GET/PUT | `/admin/hero` | `HeroController` | manage-content |
| GET | `/admin/hero/slides` | `HeroSlideController@index` | manage-content |
| GET/POST | `/admin/hero/slides/create` | `HeroSlideController@create/store` | manage-content |
| GET/PUT/DELETE | `/admin/hero/slides/{slide}` | `HeroSlideController` | manage-content |
| POST | `/admin/hero/slides/{slide}/move/{direction}` | `HeroSlideController@move` | manage-content |
| GET/PUT | `/admin/marquee` | `MarqueeController` | manage-content |
| resource | `/admin/marquee/items` | `MarqueeItemController` | manage-content |
| GET/PUT | `/admin/story` | `StoryController` | manage-content |
| GET/PUT | `/admin/journey` | `JourneyController` | manage-content |
| resource | `/admin/journey/steps` | `JourneyStepController` | manage-content |
| GET/PUT | `/admin/catalog` | `CatalogController` | manage-content |
| resource | `/admin/products` | `ProductController` | manage-content |
| resource | `/admin/categories` | `CategoryController` | manage-content |
| GET/PUT | `/admin/wholesale` | `WholesaleController` | manage-content |
| resource | `/admin/trade-terms` | `TradeTermController` | manage-content |
| GET/PUT | `/admin/footer` | `FooterController` | manage-content |
| resource | `/admin/navigation` | `NavigationLinkController` | manage-content |
| GET | `/admin/messages` | `ContactMessageController@index` | manage-messages |
| GET | `/admin/messages/{message}` | `ContactMessageController@show` | manage-messages |
| PATCH | `/admin/messages/{message}` | `ContactMessageController@update` | manage-messages |
| POST | `/admin/messages/{message}/notes` | `InquiryNoteController@store` | manage-messages |
| POST | `/admin/messages/mark-all-read` | `ContactMessageController@markAllRead` | manage-messages |
| GET | `/admin/messages/export` | `ContactMessageController@export` | manage-messages |
| DELETE | `/admin/messages/{message}` | `ContactMessageController@destroy` | manage-users (super admin only) |
| GET/POST/DELETE | `/admin/media` | `MediaController` | manage-media |
| GET/PUT | `/admin/settings` | `SettingController` | manage-settings |
| resource | `/admin/users` | `UserController` | manage-users |
| POST | `/admin/users/{user}/reset-password` | `UserController@resetPassword` | manage-users |
| GET | `/admin/audit` | `AuditController@index` | view-audit |

Auth routes (`/admin/login`, `POST /admin/login`, `POST /admin/logout`) are outside the authenticated group. **No forgot-password email route.**

### 5.6 Roles and Gates

Roles are a fixed enum on `users`; no role-management UI and no third-party permission package.

| Ability | Super admin | Editor | Sales |
|---|---|---|---|
| Access admin | ✅ | ✅ | ✅ |
| `manage-content` | ✅ | ✅ | — |
| `manage-media` | ✅ | ✅ | — |
| `manage-navigation` | ✅ | ✅ | — |
| `manage-messages` | ✅ | — | ✅ |
| `manage-settings` | ✅ | — | — |
| `manage-users` | ✅ | — | — |
| `view-audit` | ✅ | ✅ | — |

Implement with `Gate::define(...)` in a service provider, route middleware `can:...`, and controller `authorize()` checks. `super_admin` can be granted everything via `Gate::before`, but explicit abilities remain readable.

### 5.7 Authentication and admin security

- Laravel session authentication; custom Blade login/logout screens.
- **No email-based password reset.** Passwords are reset by:
  - a super admin in **Users → Reset password** (temporary password shown once, forced change), or
  - `php artisan admin:password {email}` via SSH/cPanel terminal (prompts for a new password).
- Strong password rules (min 12, mixed case, numbers, symbols).
- Login throttling and audit of failed logins.
- `is_active` check on every login and request (`EnsureUserIsActive` middleware).
- `must_change_password` middleware redirects to a change-password screen.
- Session: secure cookie, `HttpOnly`, `SameSite=Lax`, encryption, reasonable lifetime; `APP_DEBUG=false` in production.
- Admin path `/admin`; optional IP allowlist middleware (`ALLOWED_ADMIN_IPS`).
- CSRF on all forms (Laravel default).
- Security headers via middleware/`.htaccess`: HSTS, `X-Content-Type-Options`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`.
- Optional 2FA is a P2 enhancement (TOTP); not required because email is unavailable. Strong passwords + throttling + IP allowlist are the v1 baseline.

### 5.8 Admin UX standards

- Every field has a label, help text where needed, and a server-side error.
- Required alt text for every public image; dimensions shown after upload; warning below recommended width.
- SEO preview for products: generated title/description/URL, length counters, warnings.
- Up/down reorder controls (keyboard accessible); optional native drag-and-drop later.
- Destructive actions use an Alpine confirmation modal; typed confirmation for delete.
- Unsaved-changes warning via a small vanilla JS `beforeunload` handler (optional).
- “View on site” links open the relevant anchor or product page.
- Tables remember filters via query string; pagination 25/page.
- Empty states explain the next action.
- Dates in English format, `Asia/Tehran`, with a relative tooltip.
- No raw HTML fields.
- Responsive layout: sidebar collapses; tables scroll horizontally.

### 5.9 Contact-message workflow (no email)

```
Visitor submits
   │
   ├─ CSRF check ──► 419 on failure
   ├─ validation ──► redirect back to /#wholesale with errors + old input
   ├─ honeypot/timing/rate limit ──► 422/429 (or generic error)
   ▼
Stored as `new`, read_at = null
   │
   ├─ sidebar badge + topbar bell + dashboard count increase
   ├─ sales opens → read_at set, status `in_progress`, notes
   ├─ quote sent → `quoted`
   ├─ outcome → `won` / `lost`
   └─ spam → `spam` (no badge)
```

- Reference format: `FK-{YYYYMMDD}-{0000}` from the row ID.
- No email is sent. The sales team monitors `/admin/messages`.
- The success panel is rendered from the session flash after redirect.
- The success copy remains exactly as today; it is client-managed content.
- **In-app notification:** unread badge in the sidebar, bell in the topbar, dashboard card, and browser-title prefix. There is no real-time push; counts update on page load/navigation. This is the v1 “notification” because email is out of scope. Unread state is shared across the sales inbox (one `read_at` per message); per-user notification state is a P2 enhancement.
- If email notifications are added later, a Mailable + queue/cron can be attached without changing the form route.
- Retention: optional `messages:prune` command documented for cron; no automated scheduler required.

## 6. Public site rebuild (Blade + Alpine + Tailwind)

### 6.1 Data flow

```
GET /
  → Site\HomeController
  → loads settings, navigation, slides, marquee, story, journey, catalog, wholesale, footer
  → caches the data array (`site.home`)
  → returns `home` Blade view
  → Blade loops and renders all content and product cards
  → Alpine filters the already-rendered product cards
  → vanilla JS runs reveal/scroll/cursor modules

GET /products/{slug}
  → Site\ProductController
  → finds published product by slug (with category/media)
  → loads 3 related published products from the same category
  → returns `products.show` Blade view
  → SEO metadata + JSON-LD + breadcrumbs
```

No client-side data fetching. The HTML is complete on first response.

### 6.2 Blade view map

| Current React file | Laravel replacement |
|---|---|
| `app/layout.tsx` | `resources/views/layouts/site.blade.php` |
| `app/page.tsx` | `resources/views/home.blade.php` |
| `components/site-header.tsx` | `partials/header.blade.php` + Alpine header |
| `components/hero.tsx` | `partials/hero.blade.php` + Alpine carousel + scroll module |
| `components/markets-marquee.tsx` | `partials/marquee.blade.php` (CSS animation) |
| `components/story.tsx` | `partials/story.blade.php` + reveal/parallax |
| `components/journey.tsx` | `partials/journey.blade.php` + scroll module |
| `components/catalog.tsx` | `partials/catalog.blade.php` + Alpine catalog |
| `components/product-card.tsx` | `components/product-card.blade.php` (CSS hover + link to product page) |
| `components/wholesale.tsx` | `partials/wholesale.blade.php` + form states |
| `components/site-footer.tsx` | `partials/footer.blade.php` + scroll module |
| `components/reveal.tsx` | `components/reveal.blade.php`, `components/masked-heading.blade.php` + observer |
| `components/smooth-scroll.tsx` | `resources/js/modules/smooth-scroll.js` (optional Lenis) |
| `components/custom-cursor.tsx` | `resources/js/modules/cursor.js` |
| `app/globals.css` | `resources/css/app.css` |
| `lib/products.ts` | Eloquent `Category`/`Product` + seeders |
| `components/ui/button.tsx` (unused) | Omit |
| — | **`products/show.blade.php`** (new product detail page) |

### 6.3 Product detail page

**URL:** `/products/{slug}` (e.g. `/products/mazafati-dates` or `/products/mazafati`; the seeded slug is the current id, e.g. `mazafati`).

**Controller:** `Site\ProductController@show` with route model binding on `slug`.

**Visibility:** only `status = published` **and** an active category; draft/archived/inactive-category products return 404.

**Layout** (uses the same header/footer/design tokens):

1. **Breadcrumbs:** Home / Catalog / Category (text) / Product. Home and Catalog are links; category is text because there is no category page. `BreadcrumbList` JSON-LD.
2. **Product hero (two columns on desktop, stacked on mobile):**
   - **Gallery (left):** main image (4:3 object-cover, matching the card crop), thumbnails for gallery + hover image; Alpine `productGallery` switches the main image; keyboard-accessible buttons; alt text from product/gallery.
   - **Details (right):** category eyebrow, **H1 product name**, short description, long description (if present), detail list (origin, packaging, MOQ, info), CTA “Request a Quote” → `/?product={slug}#wholesale` (prefills the contact form), and a “Back to catalog” link.
3. **Long description section:** rendered as prose with headings only if the admin includes them? No raw HTML; plain text paragraphs. Keep it simple: paragraphs split on blank lines.
4. **Related products:** up to 3 published products from the same category, excluding the current one; reuse `product-card.blade.php`; if none, omit the section.
5. **Footer.**

**No commerce on the page:** there is **no price, currency, stock, availability, quantity picker, “Add to cart”, or “Buy” button**. The only conversion action is “Request a Quote” / enquiry. This is a product-introduction page, not a store.

**Design rules:** same max width (`110rem`), typography (Playfair/Inter), gold/burgundy accents, borders (`border-line`), paper background, rounded-sm cards, reveal animations. No new visual language. Product page is allowed to be a new layout pattern but must feel like the same site.

**Enquiry prefill:** the CTA links to `/?product={slug}#wholesale`. `HomeController` validates the slug against published products and passes `$preselectedProduct` to the form; the form preselects the category and includes a hidden `product_slug`/`product_id`. The admin message shows the product name. No visible form field is added.

**SEO for the product page:** detailed in section 6.14.

**Product page tests:** 200 for published; 404 for draft/archived; H1/meta/canonical/JSON-LD; related products; CTA prefill; slug redirect.

#### 6.3.1 QR scan redirects

The QR code printed on a product contains a URL or path. That address is stored on the product as `qr_path`, and visiting it redirects to the canonical product page.

**Admin flow**

1. Open **Products → Edit → QR scan address**.
2. Paste the exact address printed in the QR code (full URL or path), or press “Suggest `/q/…` code” to generate a short, collision-resistant path. If the printed code already points directly to `/products/{slug}`, no alias is needed; leave the field empty.
3. Save. The admin shows the resolved absolute URL and a copy button; the URL can be encoded into future QR codes by the print workflow.
4. If the product slug later changes, the QR address remains unchanged and continues to 301 to the new product URL.

**Normalization and validation**

- Accept a full URL or path; store only the path (`/q/abc123`).
- URL-decode, lowercase, leading slash, no trailing slash, no query string, no fragment, no `..`, max 255 characters.
- A unique path is required; a bare domain cannot identify a product. The printed QR code must include the path.
- **Query-string codes:** v1 matches the path and rejects query strings. If any existing printed QR codes use a query string (e.g. `/scan?id=123`), provide samples in Phase 0; the resolver/schema will be extended to match the full request URI. Recommended codes use a plain path.
- Reject reserved prefixes: `/`, `/admin`, `/products`, `/contact`, `/media`, `/q` itself, `/sitemap.xml`, `/robots.txt`, `/up`, `/build`, `/fonts`, `/images`.
- `qr_path` unique across products and existing redirect sources; ignore the current product on update.
- The host in a full URL must point to this site; the admin warns otherwise.
- Empty value = no QR address.

**Resolution**

- `GET /q/{code}` → look up `products.qr_path = '/q/'.strtolower($code)`; if published, **301** to `route('products.show', $product)`; otherwise 404.
- Any other unmatched path → `FallbackController` normalizes the path (URL-decode, lowercase, trim slashes), checks old product-slug redirects first, then `products.qr_path`; if published, **301** to the product page; otherwise 404.
- Query strings are ignored for matching and are not forwarded (the canonical product page is clean). If campaign tracking is needed later, a query may be forwarded after review.
- Draft/archived products deliberately return 404; the QR should not expose an unpublished product.

**SEO**

- QR paths are **redirects only** and are never canonical, never in the sitemap, and never rendered as pages.
- The product page remains the single indexable URL, with its own canonical/JSON-LD.
- `robots.txt` disallows `/q/` to avoid crawl waste; arbitrary legacy QR paths are 301/404.
- A 301 is used because printed codes are permanent; do not use 302 for QR addresses.

**Tests**

- Valid QR path → 301 to `/products/{slug}`.
- Unknown QR path → 404.
- Draft/archived product QR → 404.
- Duplicate/reserved/redirect-source/traversal paths rejected.
- Full URL normalized to a path.
- Product slug change keeps the QR working.
- QR path change creates a 301 from the old path to the product page.
- QR path absent from sitemap; product page canonical unaffected.

### 6.4 Interaction and animation map

| Current behaviour | Implementation without React |
|---|---|
| Lenis smooth scroll | Lenis (recommended) or vanilla smooth-scroll module |
| Custom gold cursor with spring | Vanilla `mousemove` + spring/lerp in `requestAnimationFrame` |
| Header scrolled state / logo animation | Alpine/vanilla scroll listener; CSS variables/transforms |
| Hero auto-advance 5 s + arrows | Alpine carousel with `setInterval`, pause on hover/focus |
| Hero image parallax/scale | Scroll progress → CSS transform on the image wrapper |
| Hero logo fly-to-header | Native CSS `scroll()` timeline (`animation-range: 0–400px`); JS CSS-variable fallback with coarse-pointer smoothing when unsupported |
| `Reveal` (opacity/y/x/scale, in-view) | `.reveal` CSS + `IntersectionObserver` toggling `is-visible` |
| `MaskText` word-by-word reveal | Blade splits words; CSS overflow/translate; observer + stagger delay |
| Story image parallax | Section scroll progress → translateY |
| Journey horizontal scroll (desktop) | Sticky section + scroll progress → translateX track; progress bar |
| Footer logo scale/opacity/rise | Native CSS `view()` timeline (`entry 0%–100%`); JS fallback using the logo wrapper's layout box when unsupported |
| Marquee | Existing CSS `@keyframes marquee-x`; duplicated items |
| Catalog filtering | Alpine filters server-rendered cards by `data-category`/`data-featured` |
| Catalog layout/exit animation | CSS opacity/transform; optional small FLIP helper for position changes |
| Product hover image + scale | CSS `:hover` opacity swap + transform |
| Product page gallery | Alpine `productGallery` with thumbnail buttons and fade |
| Mobile menu | Alpine `open` state, body scroll lock, transitions |
| Contact form success | Server-side session flash + Blade success panel after redirect |
| Form errors | Blade `@error` + old input; small script scrolls to `#wholesale` |
| Submit state | Alpine disables the button on submit (no AJAX) |

### 6.5 Alpine components

- `resources/js/alpine/hero.js` — slide index, autoplay, pause/resume, prev/next, reduced-motion check.
- `resources/js/alpine/catalog.js` — active filter, filtering, counts, empty state.
- `resources/js/alpine/product-gallery.js` — main image, thumbnails, keyboard controls.
- `resources/js/alpine/menu.js` — mobile menu, body lock, close on anchor click.
- `resources/js/alpine/upload.js` — local image preview, file name, remove selection.
- `resources/js/alpine/confirm.js` — confirmation modal.
- `resources/js/alpine/form.js` — disable submit, basic client-side required checks, no network calls.

All components are registered in `resources/js/app.js` before `Alpine.start()`.

### 6.6 Scroll-linked motion

A single `resources/js/modules/scroll.js` uses one `requestAnimationFrame` loop and `IntersectionObserver`:

- reads `window.scrollY` and cached element offsets (recalculated on resize);
- hero/header logo fly and footer logo reveal animations use native CSS scroll-driven animations (`scroll()` / `view()`) when supported (compositor-synced on iOS Safari), otherwise fall back to CSS custom properties with eased touch-scroll smoothing;
- writes CSS custom properties/transforms (`--hero-image-y`, `--hero-image-scale`, `--story-image-y`, `--journey-x`, `--journey-progress`, `--footer-logo-scale`, and logo variables only in the fallback path);
- uses passive scroll listeners and `will-change` sparingly;
- respects `prefers-reduced-motion` (no parallax/smooth scroll; reveals still appear without motion);
- cleans up on `pagehide`.

Exact values are taken from the current components (0→22% image translate, 1.05→1.18 scale, 0→40% content, logo scale 1→0.5→0.2 at scroll 0/200/400, x 0→−22vw→−44vw, etc.). These are documented in the component source and copied literally into the JS/CSS.

### 6.7 Journey horizontal scroll

- Desktop only (`md` and up): outer section height is set by the scroll module to `100vh + horizontal travel` (where travel is the max-content track width minus the viewport width), inner sticky `h-svh`.
- Scroll progress from the section start to the end translates the track from `0` to `−travel` px, so the last card lands with matching trailing padding and the section ends immediately after the track completes.
- Progress bar width `0% → 100%`.
- Mobile: the existing vertical stack, no JS.
- The scroll module disables the desktop transform below `md` and on reduced motion.

### 6.8 Catalog filtering and product links

- The controller passes all published products and active categories.
- Blade renders every card with `data-featured="true|false"` and `data-category="dates"`.
- Each card’s image and title link to `/products/{slug}`; the “Enquire” link goes to `/?product={slug}#wholesale`.
- Alpine `catalog` reads the active filter (`Featured`, category slug, `all`) and toggles visibility with CSS transitions.
- Featured defaults; if no featured products exist, fall back to all.
- Empty state text comes from `catalog_settings.empty_state_text` or a neutral fallback.
- No fetch, no JSON, no page reload.
- All product links are crawlable in the initial HTML (SEO).

### 6.9 Contact form (standard Laravel POST)

- **Route:** `POST /contact` (name `contact.store`), `throttle:contact`.
- **Form Request:** `StoreContactMessageRequest`.
- **Validation:**
  - `full_name` required, 2–120.
  - `company` required, 2–160.
  - `email` required, valid, max 190.
  - `destination_country` nullable, 2–80.
  - `product_interest` required, in active category slugs + `mixed`.
  - `product_slug` nullable, must exist, be published, and be in an active category; ignored if invalid.
  - `estimated_volume` nullable, max 80.
  - `message` nullable, max 5000.
  - `website` must be empty (honeypot).
  - `form_started_at` required, encrypted timestamp; at least 3 seconds old, at most 24 hours.
- **Spam/abuse:** honeypot + encrypted timing + rate limiter (5/hour, 20/day per IP).
- **Storage:** create `ContactMessage`, generate reference, store category/product snapshots, IP/user agent, `read_at = null`.
- **Redirect:** `redirect()->to(route('home').'#wholesale')->with('contact_sent', true)->with('contact_reference', $reference)`.
- **Errors:** `StoreContactMessageRequest::redirectTo()` returns `route('home').'#wholesale'`; Laravel flashes errors and old input.
- **Blade:** if `session('contact_sent')`, show the success panel; otherwise the form, with `old()` and `@error`.
- **No email, no AJAX, no JSON.** The sales team monitors the admin inbox.
- The success panel is visually identical, but it is rendered after a standard POST/redirect (a page reload) rather than an in-place React state change. This is the deliberate trade-off of having no API/AJAX.
- A small script scrolls to `#wholesale` when the page loads with errors or success.
- The product-page CTA passes `?product={slug}`; the form preselects the category and submits a hidden product field.

### 6.10 Header, mobile menu, and footer

- Header: fixed, transparent over hero, scrolled state adds border/blur/paper background; logo/wordmark animate from hero to header via scroll variables.
- Mobile menu: Alpine, full-width panel, body scroll lock, close on link.
- Footer: about, headings, links, contact, giant logo, copyright with `{year}` resolved by the controller/view composer.
- Header CTA hides if empty.

### 6.11 Smooth scrolling and cursor (dependency policy)

- **Recommended default:** keep **Lenis** as the only runtime JS utility, solely to preserve the exact smooth-scroll feel (`lerp: 0.09`, `smoothWheel`, anchor duration 1.4, offset −8). It is framework-agnostic and not a UI framework.
- **Zero-extra-library fallback:** if “nothing else” is interpreted literally, a small vanilla `lerp` module handles wheel/touch/anchor scrolling. The feel will be close but not frame-identical; this trade-off must be approved.
- The custom cursor is vanilla either way.
- The custom cursor is disabled for coarse pointers and reduced motion; the native cursor is restored automatically.
- All motion respects `prefers-reduced-motion`.

### 6.12 Tailwind CSS and fonts

Port `app/globals.css` to `resources/css/app.css`:

- `@import 'tailwindcss';`
- `@source '../../resources/views/**/*.blade.php';` (plus JS if classes are generated dynamically).
- `@theme` with the exact `oklch` tokens: ink, ink-soft, ink-line, cream, paper, paper-soft, line, charcoal, charcoal-soft, gold, gold-soft, burgundy, burgundy-soft, ember, warm-muted.
- `--font-display` / `--font-body` mapped to the self-hosted families.
- `@utility font-display`, `@utility font-body`.
- `@keyframes marquee-x` and `.animate-marquee`.
- `cursor-none-lg` media query.
- `prefers-reduced-motion` rules.
- `::selection`, scrollbar colours, body font features.
- Remove shadcn/tw-animate/dark-mode tokens that are unused.

**Fonts:** self-host Playfair Display (400–900, normal + italic) and Inter (variable) as WOFF2 in `public/fonts`; declare `@font-face` with `font-display: swap`; preload the display and body regular files. This matches `next/font` behaviour and avoids an external request.

### 6.13 Images

- Blade `<img>` with explicit `width`/`height`, `loading="lazy"` (except hero first slide: `fetchpriority="high"`), `decoding="async"`, and `sizes` matching the current `next/image` values.
- Use `srcset` from media conversions (`thumb`/`card`/`web`) where available.
- Hero background uses `object-cover` and the same gradient scrims.
- Product cards preserve the 4:3 crop and hover scale.
- Product page gallery uses the main image + gallery; thumbnails are `card` conversions.
- Serve WebP/AVIF conversions; keep originals for admin.
- Laravel's image pipeline generates conversions on upload; seeding generates them for existing files.

### 6.14 SEO architecture (global requirement)

SEO is not a section added at the end; it is a constraint on every page, view, controller, and admin form.

#### 6.14.1 Rendering and crawlability

- Every public page is server-rendered Blade HTML. No content depends on JavaScript.
- Product cards are real `<a href="/products/{slug}">` links in the initial HTML.
- Filters are client-side visual state only; all products remain in the DOM and crawlable.
- No client-side routing, no hash-only content.
- English/LTR: `<html lang="en" dir="ltr">`.
- HTTPS everywhere; HTTP→HTTPS redirect.

#### 6.14.2 Metadata per page

| Page | Title | Description | Canonical |
|---|---|---|---|
| Home | `site_settings.seo_title` | `site_settings.seo_description` | `url('/')` |
| Product | `product.meta_title` or `{name} — {category}, {site_name}` | `product.meta_description` or trimmed short description | `url('/products/'.$product->slug)` |
| 404 | `Page not found — {site_name}` | Short | No canonical; `noindex` |
| Admin | `{page} — {site_name} Admin` | — | No canonical; `noindex, nofollow` |

- OpenGraph title/description/image/type (`website` on home, `product` on product pages).
- Twitter `summary_large_image`.
- Favicon/apple-touch icons from settings.
- `theme-color` `#fbf8f3`.
- No `generator` meta.
- Canonical URLs are absolute and never include query strings.

#### 6.14.3 Headings and content

- Home: one visually hidden `<h1>` (site name + tagline or SEO title), then `<h2>` per section, `<h3>` for cards/steps.
- Product page: visible `<h1>` = product name; `<h2>` for “Details”, “Related products”; `<h3>` for related product names.
- No heading levels skipped.
- Product descriptions are unique; the admin is warned if the short description is under 80 characters or the long description is empty.
- No keyword stuffing; metadata is written for humans.

#### 6.14.4 URLs, slugs, and redirects

- Home: `/`.
- Product: `/products/{slug}`; lowercase, hyphenated, stable.
- Slug is auto-generated from the name and editable.
- **Changing a product slug creates a 301 redirect** from the old path in `redirects`; the fallback route checks redirects before returning 404.
- No duplicate product URLs; no query-string product pages.
- Category filters do not create separate indexable URLs (client-side only); the canonical is the home page.
- Trailing-slash policy: canonical without a trailing slash; server redirects if needed.

#### 6.14.5 Structured data (JSON-LD)

- **Home:** `Organization` (name, url, logo, email, telephone) and `WebSite` (name, url). No fake reviews/prices.
- **Product page:** `Product` with:
  - `name`, `description`, `image` (absolute URLs), `sku` (slug), `category`, `brand` (`Brand` name Food King), `url`.
  - `additionalProperty` (`PropertyValue`) for origin, packaging, MOQ, info when present.
  - **No `offers`, `price`, `priceCurrency`, `availability`, or `PriceSpecification`** because the site has no sales, prices, or stock. This is honest; it means no price/availability rich result, but the structured data remains valid.
- **Product page:** `BreadcrumbList` with Home, Catalog, Product.
- JSON-LD is generated server-side in Blade and validated in tests.
- Do not include `aggregateRating`, `review`, or `offers` without real data.
- **No commerce metadata anywhere:** no price meta tags, no product availability feeds, no cart/checkout schema.

#### 6.14.6 Sitemap and robots

- `GET /sitemap.xml` includes `/` and every published product URL in an active category, with `lastmod`.
- The sitemap is cached and cleared on product save/delete.
- **QR scan paths are never included in the sitemap** — they are redirects to the canonical product URL.
- `GET /robots.txt` allows public pages and media (so images can be indexed), and disallows `/admin` and `/q/` (QR redirects do not need crawling).
- Staging sends `noindex, nofollow` via middleware/env.
- 404 pages send `noindex`.

#### 6.14.7 Images and media SEO

- Every content image has descriptive alt text (product name + context where appropriate).
- Product main/hover alt stored on the product; gallery images have per-image alt.
- Images have explicit width/height to prevent CLS.
- WebP/AVIF conversions; responsive `srcset`; lazy loading below the fold.
- Hero LCP image is preloaded/fetchpriority high.
- File names are hashed for cache, but alt/title carry meaning.
- Optional image sitemap later.

#### 6.14.8 Internal linking

- Header/footer navigation links are crawlable `<a>` elements.
- Catalog cards link to product pages.
- Product pages link to up to 3 related products and back to the catalog.
- Breadcrumbs link home/catalog.
- No orphan product pages: every published product in an active category appears in the catalog and sitemap.

#### 6.14.9 Performance / Core Web Vitals

- Server-rendered HTML, no API waterfall.
- Minimal JS: Alpine + small modules; defer Vite JS.
- Self-hosted fonts with `font-display: swap` and preload.
- Hero image preload; dimensions on all images; no layout shift.
- OPcache, config/route/view cache, gzip/brotli, HTTP/2 (host).
- Target LCP < 2.5 s mobile, CLS < 0.1, INP < 200 ms.
- Admin pages are `noindex` and can be heavier, but should still be responsive.

#### 6.14.10 Per-section SEO checklist

| Section | SEO requirement |
|---|---|
| Header/nav | Crawlable links, descriptive labels, logo alt |
| Hero | LCP image optimized/preloaded, alt text, hidden h1 on home |
| Marquee | Text content in HTML; not a substitute for headings |
| Story | H2, image alt, meaningful copy |
| Journey | H2, H3 step titles, image alt |
| Catalog | All products in HTML, real product links, category labels, image alt, no JS-only content |
| Product page | Unique title/description, H1, canonical, Product + Breadcrumb JSON-LD, no offers/price/availability, gallery alt, related links, sitemap |
| QR scan addresses | 301 to product page, not canonical, not in sitemap, `/q/` disallowed in robots |
| Wholesale/contact | H2, form labels (accessibility), no indexable duplicate content, enquiry only (no sale) |
| Footer | Contact info, crawlable links, consistent NAP (name/address/phone) |
| Admin | `noindex, nofollow`, robots disallow, auth |

#### 6.14.11 SEO validation in tests

- Home: title, description, canonical, hidden h1, Organization/WebSite JSON-LD, product links.
- Product: title/description/canonical, visible h1, Product/Breadcrumb JSON-LD, **no offers/price/availability**, related links, image alt.
- Sitemap contains all published products and excludes drafts and QR paths.
- Robots disallows admin and `/q/`; staging is noindex.
- Slug change creates a 301; old URL redirects; new URL canonical.
- QR path creates a 301 to the product page; unpublished QR returns 404; QR is not in the sitemap.
- 404 is noindex.
- No duplicate product URLs; no price/commerce metadata.

### 6.15 Accessibility

- Hidden `<h1>` on home; visible `<h1>` on product pages.
- Alt text required for every public image.
- Carousel pause on hover/focus; autoplay disabled under reduced motion.
- Product gallery keyboard-operable; thumbnails have labels.
- Form labels linked with `for`/`id`; errors announced; status via `aria-live`.
- Visible focus rings; custom cursor never suppresses focus.
- Keyboard-operable menu, filters, arrows, and admin tables.
- WCAG 2.2 AA target for additions.

### 6.16 Visual parity gate

Before deleting the Next app:

| Check | Details |
|---|---|
| Breakpoints | 390×844, 768×1024, 1024×768, 1440×900, 1920×1080 |
| Layout | Header, hero, marquee, story, journey (desktop/mobile), catalog, wholesale, footer |
| Typography | Playfair/Inter rendering, weights, italics, tracking, line heights |
| Colour | All oklch tokens, gradients, scrims, borders |
| States | Scrolled header, mobile menu, each catalog filter, product hover, form success/errors, empty catalog |
| Product page | New page matches the design language at all breakpoints; gallery, details, related products, CTA |
| Motion | Hero autoplay/arrows, logo fly, reveals, mask text, story/journey/footer scroll, cursor, marquee |
| Reduced motion | No autoplay/parallax/smooth scroll/custom cursor; content still visible |
| Images | Crops, object-fit, hover swap, responsive sizes |
| SEO | Title, description, canonical, OG, icons, robots/sitemap, hidden h1, product JSON-LD |
| Accessibility | Keyboard order, focus, labels, alt text, contrast |

Sign-off is required before the Next app is removed.

## 7. Routes, controllers, and forms (no API)

### 7.1 Public controllers

- `Site\HomeController` — loads and caches the home data, returns `home` view.
- `Site\ProductController@show` — finds a published product in an active category by slug, loads related products, returns `products.show`.
- `Site\QrRedirectController@show` — resolves `/q/{code}` against `products.qr_path` and returns a 301 to the product page (404 if missing/unpublished).
- `Site\ContactController@store` — validates via `StoreContactMessageRequest`, stores, redirects with flash. No JSON.
- `Site\SitemapController`, `Site\RobotsController` — text/XML responses.
- `Site\MediaController@show` — fallback file response if `storage:link` is unavailable.
- `Site\FallbackController` — checks `redirects` (old product slugs) then `products.qr_path` for a 301, otherwise renders the 404 view.

### 7.2 Admin controllers

Each controller follows the same pattern:

1. Authorize via Gate/middleware.
2. Validate via a Form Request.
3. Persist in a transaction (including media and ordering).
4. Forget the relevant cache (`site.home`, product cache).
5. Redirect back with `status` flash.

No controller returns JSON. No AJAX.

### 7.3 Form Requests

- `StoreContactMessageRequest`.
- `UpdateHeroRequest`, `StoreHeroSlideRequest`, `UpdateHeroSlideRequest`.
- `UpdateMarqueeRequest`, `StoreMarqueeItemRequest`, `UpdateMarqueeItemRequest`.
- `UpdateStoryRequest`.
- `UpdateJourneyRequest`, `StoreJourneyStepRequest`, `UpdateJourneyStepRequest`.
- `UpdateCatalogRequest`, `StoreProductRequest`, `UpdateProductRequest`, `StoreCategoryRequest`, `UpdateCategoryRequest`.
- `UpdateWholesaleRequest`, `StoreTradeTermRequest`, `UpdateTradeTermRequest`.
- `UpdateFooterRequest`, `StoreNavigationLinkRequest`, `UpdateNavigationLinkRequest`.
- `UpdateContactMessageRequest`, `StoreInquiryNoteRequest`.
- `UpdateSiteSettingsRequest`.
- `StoreUserRequest`, `UpdateUserRequest`, `ResetUserPasswordRequest`.
- `UpdatePasswordRequest` (own password).

Shared image rules: `image`, mimes jpeg/png/webp/avif, max 8192 KB, dimensions min 800×0 for new uploads; alt required. Existing sample seeding bypasses request validation. Gallery uploads validate each image and require alt.

### 7.4 Rate limiting, CSRF, and abuse

- `RateLimiter::for('contact')`: 5/hour + 20/day per IP.
- `throttle:contact` on `POST /contact`.
- Laravel CSRF token in the Blade form.
- Honeypot field `website` (hidden, `tabindex="-1"`, `autocomplete="off"`).
- Encrypted `form_started_at` timestamp; 3 s–24 h window.
- Validation errors are generic where they could help bots.
- Login throttling and audit.

### 7.5 No-API guarantees

- `routes/api.php` does not exist.
- No `Accept: application/json` handling for public/content routes.
- No `fetch`, `XMLHttpRequest`, Axios, or Alpine `$wire`/AJAX.
- No Sanctum, Passport, CORS config, or API resources.
- Media is served as files; CSV is a download; sitemap/robots are text/XML.
- The only JavaScript network activity is none; the form uses the browser's native submit.

## 8. Shared-hosting deployment

### 8.1 Recommended layout

Preferred: set the domain/subdomain document root to `/home/{user}/foodking/public`.

If the host only allows `public_html`:

1. Upload the Laravel app to `/home/{user}/foodking`.
2. Upload the **contents of `foodking/public`** to `public_html`.
3. Edit `public_html/index.php` to require `../foodking/vendor/autoload.php` and `../foodking/bootstrap/app.php` (adjust paths).
4. Keep `.htaccess` in `public_html`.
5. Ensure `storage`/`bootstrap/cache` are writable.
6. Create `public_html/storage` symlink to `../foodking/storage/app/public`, or use the media route fallback.
7. Never expose `.env`, `vendor`, `storage`, or the application source.

### 8.2 Build and upload

1. Locally/CI/Docker: `composer install --no-dev --optimize-autoloader`. If uploading `vendor` to the host, set Composer's `config.platform.php` to the host's PHP version first and run `composer check-platform-reqs` after upload.
2. Locally/CI/Docker: `npm ci && npm run build`.
3. Upload application + `vendor` (if Composer is unavailable) + `public/build` + `public/fonts` + `public/images`.
4. Verify the **web** PHP version and the **CLI** PHP version both match the host's selected 8.3–8.5 version.
5. Upload `.env` (created on the server; never committed).
6. Run via SSH/cPanel terminal:
   - `php artisan migrate --force`
   - `php artisan db:seed --force` (first deploy)
   - `php artisan storage:link` (or use fallback)
   - `php artisan optimize` (config/route/view cache)
   - `php artisan cache:clear` if content was seeded before caching.
7. Verify `public/build/manifest.json` exists.

### 8.3 Environment (v1)

```
APP_NAME="Food King"
APP_ENV=production
APP_KEY=...
APP_DEBUG=false
APP_URL=https://foodking.example
APP_TIMEZONE=UTC
APP_LOCALE=en
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=...
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
MAIL_MAILER=log

ADMIN_EMAIL=...
ADMIN_PASSWORD=...
```

No Redis, no mail credentials, no API keys.

### 8.4 Cron and maintenance

- Core functionality does not require cron.
- If the host provides cron, add a daily job for optional message pruning:
  `0 3 * * * cd /home/{user}/foodking && php artisan messages:prune --days=730 >> /dev/null 2>&1`
- No queue worker, no scheduler requirement.
- Backups: host daily backups + periodic database export; verify restore.

### 8.5 Shared-hosting limitations to design around

| Limitation | Mitigation |
|---|---|
| No Node runtime | Build assets locally/CI/Docker; upload `public/build` |
| No Redis | File cache/sessions; `sync` queue |
| No queue daemon | Process images synchronously; no email jobs |
| No `symlink()` | Media route fallback |
| Low PHP memory/CPU | Upload limits (8 MB, 8000 px); one image at a time; WebP quality 80 |
| No `exec`/`proc_open` | Not used |
| Cron may be unavailable | No core feature depends on it |
| Composer may be unavailable | Upload `vendor` or use SSH |
| Document root fixed to `public_html` | Path-adjustment pattern in 8.1 |
| No email | Admin inbox + in-app notifications + manual password resets |
| Docker unavailable | Docker is dev/CI/build only; production is file deployment |

## 9. Non-functional requirements

### 9.1 Security

- OWASP ASVS L1-aligned.
- Session auth, strong passwords, login throttling, active-user checks, forced password change.
- CSRF on all forms; validation via Form Requests; Eloquent bindings.
- File upload MIME/size/dimension validation; re-encode; no SVG; random names.
- No raw HTML; Blade escaping.
- Security headers; `APP_DEBUG=false`; generic error pages.
- Admin IP allowlist optional; audit log; least privilege.
- HTTPS/HSTS; secure cookies.
- Protect `.env`, `storage`, `vendor`, `database` from web access.
- Backups encrypted/off-site where possible.
- No email means no email-based account takeover surface; password resets are admin/CLI-only.

### 9.2 Performance and Core Web Vitals

| Target | Value |
|---|---|
| Home TTFB | < 500 ms on shared hosting (cached data, OPcache) |
| Product TTFB | < 500 ms (cached product data) |
| Home HTML | Server-rendered in one request; no API waterfall |
| Product HTML | Server-rendered with metadata/JSON-LD |
| Admin list pages | < 2 s p95, 25 rows/page |
| LCP (mobile) | < 2.5 s after image optimization |
| CLS | < 0.1 (explicit image dimensions, font swap) |
| INP | < 200 ms (minimal JS) |
| Images | WebP/AVIF conversions; hero preload; lazy below the fold |
| Assets | Vite build, minified, cached; self-hosted fonts |
| Query budget | No N+1 on home/product; eager-load media/categories |
| Cache | File cache for home/product data; cleared on content save |

### 9.3 SEO

- See section 6.14 for the full architecture.
- Server-rendered, crawlable, unique metadata, canonical, JSON-LD, sitemap, robots, redirects, image SEO, Core Web Vitals.
- Product pages are first-class SEO pages, not modal/card content.
- QR scan addresses are 301 redirects only: not canonical, not in the sitemap, `/q/` disallowed in robots.
- SEO tests are part of the acceptance criteria.

### 9.4 Accessibility

- WCAG 2.2 AA target.
- Alt text enforced; labels/errors/announcements; keyboard; focus; reduced motion; carousel pause.
- Contrast checked for admin.
- Product gallery keyboard operable.

### 9.5 Reliability and operations

- `/up` health check (Laravel).
- Host uptime monitoring; error logs.
- Daily host backups; restore test.
- No queue/scheduler dependency.
- Deployment runbook and rollback (keep previous release folder).
- `APP_DEBUG=false`; log rotation via host.
- Docker build reproducibility for release artifacts.

### 9.6 Privacy

- Contact messages contain PII; admin/sales access only; audit exports/deletions.
- Optional retention command; manual anonymization by super admin.
- No public-site tracking cookies; no analytics in v1.
- Privacy notice/consent remains an open decision (section 13).

### 9.7 No-commerce guarantee

- The site is product-introduction only. No prices, cart, checkout, payments, orders, stock, or availability.
- No price/currency/stock columns exist in the database.
- Product pages use “Request a Quote” / enquiry only, never “Buy”/“Add to cart”.
- Product JSON-LD has no `offers`, `price`, `priceCurrency`, `availability`, or `PriceSpecification`.
- Tests assert the absence of price/offers fields and purchase CTAs.
- If commerce is ever added, it is a separate project with a new plan; it must not be smuggled into this build.

---

# Part C — Execution

## 10. Testing and QA

### 10.1 PHPUnit feature tests

Laravel 13 ships both Pest and PHPUnit. This plan uses **PHPUnit 12** consistently and does not add Pest, keeping the stack minimal.

- `GET /` returns 200 and contains the seeded headings, product names, and contact details.
- Only published products and active categories/steps/slides/links render.
- Home data cache is forgotten when content changes.
- SEO tags, canonical, OG, icons, robots, sitemap.
- `GET /products/{slug}`:
  - published product in an active category → 200, visible H1, unique title/description, canonical, Product/Breadcrumb JSON-LD, related products, CTA prefill link;
  - draft/archived/inactive-category → 404;
  - slug change → old URL 301 to new URL;
  - **no `offers`/price/availability** in JSON-LD and no purchase CTA in the HTML.
- `GET /q/{code}`:
  - published product QR → 301 to the product page;
  - unknown QR → 404;
  - draft/archived/inactive-category product QR → 404;
  - duplicate/reserved/traversal QR paths rejected on save;
  - full URL normalized to a path;
  - product slug change keeps the QR redirect working.
- `GET /sitemap.xml` includes all published products in active categories, excludes drafts/inactive categories/QR paths, has `lastmod`.
- `GET /robots.txt` disallows admin and `/q/`; staging noindex.
- `POST /contact`:
  - valid submission stores the message, generates a unique reference, redirects to `/#wholesale`, flashes success;
  - invalid data redirects with errors and old input;
  - honeypot filled → rejected;
  - too-fast timestamp → rejected;
  - 6th submission/hour → 429;
  - CSRF enforced;
  - product prefill stores product snapshot;
  - unread count increments.
- Admin:
  - guests redirect to login; inactive users denied;
  - roles: editor/sales access matrix; 403s;
  - CRUD for every section/product/category/navigation/user;
  - product SEO fields/long description/gallery;
  - image upload validation and alt requirement;
  - reorder persists;
  - category delete guard; last super-admin guard;
  - message status/notes/export/read/unread/mark-all-read;
  - audit entries created;
  - password reset by super admin/CLI.
- No API tests because there is no API.

### 10.2 Unit tests

- Slug generation/uniqueness.
- Product slug-change redirect creation.
- QR address normalization/reserved-path rejection.
- Inquiry/contact reference format.
- Media URL/conversion fallback.
- Copyright `{year}` resolution.
- SEO title/description fallback generation.
- Role abilities.

### 10.3 Browser tests (Laravel Dusk)

- Mobile menu opens/closes.
- Hero carousel next/prev/autoplay pause.
- Catalog filters (Featured/Dates/All) and empty state.
- Product hover image.
- Product card click → product page; product gallery thumbnails.
- Product page CTA → contact form prefilled.
- Contact form success and validation errors.
- Admin login, product create/edit, image/gallery upload, message status/note, unread badge.
- Reduced-motion behaviour (where testable).

### 10.4 Docker/CI tests

- `docker compose build` succeeds.
- `docker compose up -d` starts app + db.
- `php artisan migrate --seed` succeeds in the container.
- PHPUnit runs inside the app container.
- Dusk runs in the optional `dusk` profile.
- `make release` produces a shared-hosting artifact with `public/build/manifest.json`, `vendor`, and app files.
- No Redis/queue/mail services are required.

### 10.5 Visual parity

- Run the Next reference and Laravel app side by side.
- Capture screenshots at the breakpoints in 6.16.
- Compare layout, typography, colours, crops, and states.
- Compare the new product page against the home design language.
- Record short screen captures for hero/journey/footer/cursor motion.
- Sign off before removing Next.

### 10.6 UAT script

1. Admin updates contact email/phone → footer changes on the site.
2. Admin replaces a sample product photo → card and product page show the new image.
3. Admin edits Story heading/quote → site updates immediately.
4. Reorder hero slides → order changes.
5. Add a category/product → filter, card, and `/products/{slug}` page appear.
6. Feature/unfeature a product → Featured view updates.
7. Click a product card → product page opens with gallery, description, details, related products.
8. Click “Request a Quote” on a product page → contact form opens with the product preselected.
9. In the product admin, set a QR scan address; open it in a browser → 301 to the product page.
10. Change the product slug → the old product URL and the QR address both redirect to the new page.
11. Confirm no price/cart/checkout/availability appears anywhere; the only action is “Request a Quote”.
12. Submit a contact message → success panel, admin unread badge/bell, message detail.
13. Update message status/add note/export CSV; mark read/unread.
14. Log in as editor/sales → verify restrictions.
15. Verify no email is expected; sales sees the message in the admin.
16. Verify English/LTR on every page.
17. Verify SEO tags/JSON-LD/sitemap for home and a product; QR is not in the sitemap.
18. Run `docker compose up`, tests, and `make release`.
19. Verify shared-host `artisan`/backup/restore procedure.

## 11. Phased delivery plan

Estimates are indicative for one developer with AI assistance; they exclude content/photo delays.

### Phase 0 — Host audit, Docker check, decisions (1–2 days)

- Complete the shared-hosting checklist (2.7): PHP 8.3–8.5, MySQL, SSH/artisan, document root, GD/Imagick, writable storage, symlink/cron.
- Confirm whether Docker is dev/CI/release only (recommended) or production (requires VPS).
- Confirm product-page content/design and contact-notification expectations.
- Tag the current commit and set up the reference worktree.

**Acceptance:** host is proven capable (or changed); Docker decision recorded; reference site runnable.

### Phase 1 — Laravel foundation + Docker (4–6 days)

- Scaffold Laravel 13 at the root; remove Next files in the main branch (reference remains in a worktree).
- Add `Dockerfile`, `docker-compose.yml`, `compose.override.yml`, `Makefile`, `.dockerignore`.
- Configure `.env`, database, file cache/sessions, `sync` queue, public disk.
- Install Vite/Tailwind 4/Alpine; port design tokens; self-host fonts.
- Build `layouts/site`, `layouts/admin`, reusable components, flash/error patterns.
- Create a static Blade shell of all sections (no database yet) and deploy it to the shared host.
- Set up PHPUnit/Dusk/Pint and CI (Docker build + tests).

**Acceptance:** `docker compose up` works; Laravel app boots on the shared host; static shell matches the reference; assets build/upload; tests run.

### Phase 2 — Public site + product page + SEO (9–13 days)

- Build the content schema for public sections/product data or use temporary seed data.
- Port header, hero, marquee, story, journey, catalog, wholesale, footer.
- Build `/products/{slug}` with gallery, details, related products, CTA prefill.
- Implement QR resolution: `/q/{code}`, fallback `qr_path` lookup, 301, unpublished 404, reserved-path validation.
- Implement Alpine carousel/menu/filters/gallery; scroll modules; reveals; cursor; marquee.
- Implement the contact form markup and server states.
- Implement the full SEO layer: metadata, canonical, JSON-LD (no offers), sitemap, robots, redirects, hidden h1, image SEO.
- Run the visual parity gate; fix differences.

**Acceptance:** home pixel parity; product page consistent and approved; SEO tags/JSON-LD/sitemap pass; form works end-to-end; Lighthouse/Core Web Vitals checks pass.

### Phase 3 — Content model and admin (8–12 days)

- Finalize migrations/models/seeders (all content, media, redirects, contact messages, audit).
- Build the custom admin layout, dashboard, and all CRUD screens.
- Implement product-page fields (long description, gallery, SEO, QR scan address), SEO preview, media upload/conversions, reordering, search/filter/pagination, bulk actions, delete guards.
- Implement roles/Gates, auth, forced password change, password reset by admin/CLI, audit.
- Seed the exact current content and sample media.
- Enforce the no-commerce rule: no price/stock/availability fields or purchase CTAs.

**Acceptance:** every visible string/image editable; product pages manageable; seeded site matches; role restrictions pass; image replacement works; audit recorded.

### Phase 4 — Contact messages and notifications (3–4 days)

- Form Request/validation/honeypot/timing/rate limit.
- Store/reference/redirect/flash/old input/product prefill.
- Admin inbox: filters, detail, status, assignment, notes, read/unread, mark-all-read, export, delete guard.
- Unread badge, topbar bell, dashboard card, browser-title prefix.
- Add `messages:prune` command (optional cron).
- No email; document the monitoring workflow.

**Acceptance:** real submission stored and visible; unread notifications work; validation/rate-limit tests pass; no email side effects.

### Phase 5 — Hardening and launch (4–6 days)

- Security headers, IP allowlist (optional), file permissions, `.env` protection.
- Image/asset optimization; cache config; `optimize`; backups.
- Full test suite, Dusk, visual sign-off, SEO audit.
- Admin updates contact details; reviews/replaces sample product photos; writes product long descriptions/SEO.
- Deployment runbook, admin guide, rollback.
- Remove the reference worktree; final cutover.

**Acceptance:** launch checklist complete; backups verified; UAT signed off; Next app removed.

### Phase 6 — Optional (post-launch)

- Optional 2FA (TOTP).
- Optional email notifications/auto-reply (requires a mail provider and likely a queue/cron).
- Optional real-time admin notifications (would require polling/AJAX or email; not in v1).
- Optional drag-and-drop ordering.
- Optional media library bulk cleanup.
- Optional analytics.
- Optional scheduled publishing.
- Optional image sitemap.

### Priority summary

| Priority | Items |
|---|---|
| **P0 (launch blockers)** | Host audit, Laravel foundation, Blade port with visual parity, product detail page, SEO layer, DB content/admin, contact form + inbox + unread notifications, auth/roles, shared-host deploy |
| **P1 (professional polish)** | Docker Compose/release artifact, media conversions, audit log, CSV export, password reset tooling, cache, tests/Dusk, admin guide, backups |
| **P2 (later)** | 2FA, email notifications, real-time notifications, drag-and-drop, JSON-LD extras, analytics, scheduled publishing |

### Definition of done

- One Laravel 13 app; no React/Next/API.
- Public home page is Blade-rendered and visually identical at all breakpoints; motion approved.
- Every published product has a working, SEO-complete page at `/products/{slug}`.
- Every visible string/image is admin-editable; contact and sample photos are managed by the admin.
- Contact form stores messages, shows success/errors, appears in the admin, and increments unread notifications; no email is required.
- Roles/Gates enforced; audit log records changes.
- Shared-hosting deployment works with prebuilt assets, writable storage, and `artisan`.
- Docker Compose builds/runs/tests locally/CI and produces the release artifact.
- SEO tests (metadata, canonical, JSON-LD, sitemap, redirects) pass.
- Tests (PHPUnit/Dusk) pass; backups/monitoring/docs in place.
- English/LTR verified on every screen.
- UAT signed off.

### Launch checklist

- [ ] Shared host audit passed (PHP 8.3+, MySQL, SSH/artisan, document root, GD/Imagick).
- [ ] Docker decision recorded (dev/CI/release only vs VPS production).
- [ ] Admin updates real contact email/phone/hours.
- [ ] Admin reviews/replaces sample product photos.
- [ ] Admin writes product long descriptions and SEO fields.
- [ ] Favicon and OG image set.
- [ ] Confirm nav labels/order and footer copy.
- [ ] Confirm “Pickles” category timing.
- [ ] Verify no email is expected; sales knows to monitor `/admin/messages`.
- [ ] Password reset procedure tested (super admin + `admin:password`).
- [ ] `.env` secure, `APP_DEBUG=false`, HTTPS/HSTS.
- [ ] `public/build/manifest.json` present; assets load.
- [ ] `storage` writable; media upload/display works with symlink or fallback.
- [ ] `php artisan migrate --force`, `db:seed --force`, `optimize`.
- [ ] Backups configured; restore tested.
- [ ] `/up`, homepage, product page, admin, 404, 429, 419 verified.
- [ ] Submit a real contact message; verify admin unread badge/bell/detail.
- [ ] Set a QR scan address on a product; verify 301 in production; change the slug and verify the QR still works.
- [ ] Confirm no price/cart/checkout/stock appears anywhere; product JSON-LD has no offers.
- [ ] SEO audit: home/product titles, descriptions, canonicals, JSON-LD, sitemap, robots, redirects.
- [ ] Visual parity sign-off; Next app removed.
- [ ] English/LTR confirmed on all pages.
- [ ] `docker compose build/up/test` and `make release` verified.
- [ ] Admin guide and credentials handed over securely.

## 12. Risks and mitigations

| Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|
| Shared host cannot run Laravel 13 (PHP < 8.3, no artisan/SSH, docroot locked) | High | High | Phase 0 go/no-go; change host if needed; documented path adjustment |
| Docker required in production but host is shared | High | High | Clarify in Phase 0; Docker for dev/CI/release; VPS if production Docker is mandatory |
| Visual/motion drift during the React→Blade port | High | High | Reference worktree; section-by-section port; screenshot/motion gate |
| Product page design feels disconnected | Medium | High | Reuse tokens/typography/components; design review before build |
| SEO regressions or thin product pages | Medium | High | SEO fields + fallbacks + health warnings; tests; unique descriptions |
| Product slug changes break old links | Medium | High | Auto 301 redirects + fallback route + tests |
| QR scan paths collide with real routes or duplicate each other | Medium | High | Unique validation, reserved-prefix rejection, `/q/` prefix, tests |
| Printed QR codes point to a different host or lose the path | Medium | High | Admin shows resolved absolute URL; host warning; stable `qr_path`; never change printed codes casually |
| Unpublished/archived product QR returns 404 | Medium | Medium | Expected; admin warns when setting a QR on an unpublished product; publish before printing |
| Accidental commerce creep (price/offers/buy button) | Low–Medium | High | No price fields, no offers schema, no purchase CTAs, tests enforce the no-sales rule |
| Product page QR address changed after printing | Medium | High | Auto-create a 301 from the old QR path to the product page; warn in the admin before saving |
| Custom admin takes longer than Filament | Medium–High | Medium | Reuse Blade components; prioritize P0 screens; defer P2 |
| No email means missed messages/password resets | Medium | Medium | Admin badge/bell/dashboard; sales monitoring; admin/CLI password reset |
| In-app notifications are not real-time | Medium | Low | Counts update on page load; document; optional email/polling later |
| Image processing too heavy for shared hosting | Medium | Medium | 8 MB limit, 8000 px cap, sync WebP quality 80; fail gracefully |
| `symlink()` disabled | Medium | Medium | Media route fallback |
| Font/Tailwind rendering differences | Medium | Medium | Self-host exact fonts; port tokens; side-by-side QA |
| Framer Motion layout/spring parity | Medium | Medium | CSS + FLIP helper; spring cursor; document unavoidable differences |
| No cron | Medium | Low | No core feature depends on it; manual pruning |
| Backups not configured | Medium | High | Host-level backups + periodic export; restore test |
| Scope creep into redesign | Medium | High | Freeze visuals; this plan is the scope contract |
| Sample/low-res content shipped | Medium | Medium | Admin warning; replacement workflow; UAT |
| Privacy/GDPR complaint | Low–Medium | High | Retention, access control, privacy notice decision |
| Security misconfiguration on shared hosting | Medium | High | `.env` protection, docroot, headers, permissions, audit |
| Dependency vulnerability | Medium | Medium | Minimal dependencies; audit; prompt updates |
| Docker image/permission issues | Medium | Low | Pin versions; `www-data`; documented `make` targets |

## 13. Remaining decisions

Resolved: pure Laravel/Blade/Alpine/Tailwind, no APIs, shared hosting production, no email, admin-managed contact/photos, English/LTR, product detail pages, SEO-first, Docker Compose, **product-introduction only (no sales/prices)**, **one QR scan address per product**.

| # | Question | Recommended default |
|---|---|---|
| 1 | **Shared-host details:** PHP version, MySQL/MariaDB version, SSH/artisan, cron, document root, GD/Imagick, `symlink()` | Must be verified in Phase 0; if PHP < 8.3 or no artisan access, change host |
| 2 | **Docker in production?** | No — Docker for dev/CI/release; shared hosting production. If yes, move to a VPS |
| 3 | **Database:** MySQL or MariaDB (host-provided) | Use the host’s supported version; MySQL 8/MariaDB 10.6 preferred |
| 4 | **Product page content:** long description/gallery required? | Recommended; the page works with short description + details, but thin content is flagged |
| 5 | **Product page design:** approve the two-column gallery/details layout and related-products section | Reuse home tokens; review before build |
| 6 | **Contact notifications:** in-app only (v1) or add email later? | In-app only now; leave a Mailable hook for later |
| 7 | **Smooth scroll:** Lenis utility or vanilla custom module? | Lenis for exact parity (single utility); vanilla only if zero extra libraries is required |
| 8 | **Admin visual style:** brand-coloured or neutral? | Brand accents on neutral surfaces; English/LTR |
| 9 | **Privacy notice/consent:** add near the form? | Recommended if selling to the EU; requires approval because it adds visible content |
| 10 | **“Pickles” category:** create now or later? | Later, when real products/photos exist |
| 11 | **Message retention:** keep indefinitely, or prune after 24 months? | Optional `messages:prune` command; 24 months |
| 12 | **Analytics:** none or a first-party counter? | None in v1 |
| 13 | **2FA:** required? | Optional P2 (TOTP), since email is unavailable |
| 14 | **Scheduled publishing:** needed? | Not in v1; status changes are immediate |
| 15 | **Slug changes:** auto-301 always? | Yes; keep redirects forever (or review annually) |
| 16 | **Reference worktree/cutover:** confirm deleting Next after parity | Yes — tag and remove only after sign-off |
| 17 | **Contact/photo update timing:** when will the admin update them? | Before or shortly after launch; not a code blocker |
| 18 | **Fonts:** self-host (recommended) or Google Fonts CDN? | Self-host WOFF2 for parity/privacy |
| 19 | **QR address format:** generated `/q/{code}` only, or also arbitrary printed paths? | Support both; recommend `/q/{random}` for new codes |
| 20 | **Multiple QR codes per product:** one alias in v1, or multiple? | One in v1; multiple aliases are P2 |
| 21 | **QR image generation:** do you need the admin to download QR images, or do you print codes externally? | External printing now; admin only stores/resolves addresses. Add generation later if needed |
| 22 | **Unpublished product QR:** 404 or redirect to catalog? | 404; do not expose unpublished products |
| 23 | **Product CTA wording:** “Request a Quote” vs “Contact us about this product” | Keep “Request a Quote” (existing success copy); content is admin-editable |
| 24 | **Do existing printed QR addresses use query strings** (e.g. `/scan?id=123`) or plain paths? | Plain paths recommended. If query strings exist, provide samples; extend the resolver to match the full URI |
| 25 | **Are the printed QR codes already generated?** | If yes, paste their addresses into the admin. If not, the admin can copy the resolved URL for external QR printing |

---

## Appendix A — Implementation checklist

1. Tag `pre-laravel`; create a reference worktree; run the Next site.
2. Audit the shared host (2.7); confirm PHP 8.3+, DB, SSH/artisan, docroot, GD/Imagick, storage.
3. Decide Docker scope (dev/CI/release vs VPS production).
4. Scaffold Laravel 13 at the repository root.
5. Add Dockerfile/compose/Makefile; verify `docker compose up`.
6. Configure `.env`: file cache/sessions, `sync` queue, `public` disk, `MAIL_MAILER=log`.
7. Install Vite/Tailwind 4/Alpine; port `globals.css`; self-host fonts.
8. Create `layouts/site`, `layouts/admin`, and shared Blade components.
9. Build the static Blade shell of every section; deploy to the host; verify assets.
10. Implement content migrations/models/seeders; import the 24 referenced images.
11. Implement the home controller/data cache/observers.
12. Port each home section; add Alpine components and vanilla scroll/cursor modules.
13. Build `/products/{slug}`: controller, view, gallery, details, related products, CTA prefill.
14. Implement QR scan addresses: `qr_path` field/validation, `/q/{code}`, fallback resolver, 301, unpublished 404.
15. Implement SEO: metadata service, canonical, JSON-LD (no offers), sitemap, robots, redirects, image alt, hidden h1.
16. Implement the contact route/Form Request/rate limit/honeypot/timing/redirect/flash/product prefill.
17. Build the admin auth, Gates, layout, dashboard, and CRUD screens.
18. Implement product-page fields/gallery/SEO preview/QR field in the admin.
19. Implement media upload/Laravel image pipeline/conversions/fallback media route.
20. Implement messages inbox/read-unread/badge/bell/notes/export/prune command.
21. Implement audit logging and password reset (admin + `admin:password`).
22. Audit for no-commerce: no price/stock fields, no offers schema, no purchase CTAs.
23. Write PHPUnit feature/unit tests and Dusk browser tests.
24. Run the visual parity gate and SEO audit; fix differences.
25. Harden: headers, permissions, `.env` protection, `optimize`, backups.
26. UAT, launch, remove the reference worktree/Next files, tag `laravel-parity`.

## Appendix B — Package list

**Runtime (Composer)**

- `laravel/framework` ^13.0
- `intervention/image` ^4.0 — required by Laravel's built-in image manipulation; no separate media library

**Frontend (npm, build-time only)**

- `alpinejs`
- `tailwindcss` + `@tailwindcss/vite`
- `vite` + `laravel-vite-plugin`
- Recommended: `lenis` (single framework-agnostic utility) for exact smooth scrolling; remove it if zero extra libraries is required

**No QR generation library in v1:** the admin stores and resolves the addresses printed in existing QR codes. QR image generation is an optional P2 tool.

**Dev/test**

- `phpunit/phpunit` (Laravel 13 default)
- `laravel/dusk`
- `laravel/pint`

**Infrastructure**

- Docker + Docker Compose (local/CI/release only on shared hosting)

**Explicitly not used:** React, Next.js, Vue, Livewire, Filament, Inertia, jQuery, Bootstrap, shadcn, Framer Motion, Spatie packages, Redis, Sanctum, CORS, API resources.

**Strictest interpretation:** if even Laravel's documented image driver package is considered “something else,” replace the `Image` facade calls with a small first-party GD/Imagick service (resize, WebP encode, dominant colour). The rest of this plan is unchanged. The same applies to Lenis: drop it and use the vanilla smooth-scroll fallback.

## Appendix C — Docker Compose file sketch

```yaml
services:
  app:
    build:
      context: .
      target: app
    ports:
      - "8080:80"
    environment:
      APP_URL: http://localhost:8080
      DB_HOST: db
      DB_DATABASE: foodking
      DB_USERNAME: foodking
      DB_PASSWORD: secret
      CACHE_STORE: file
      SESSION_DRIVER: file
      QUEUE_CONNECTION: sync
      MAIL_MAILER: log
    volumes:
      - ./storage:/var/www/html/storage
    depends_on:
      db:
        condition: service_healthy

  db:
    image: mysql:8.4
    environment:
      MYSQL_DATABASE: foodking
      MYSQL_USER: foodking
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: root
    volumes:
      - db-data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 5s
      retries: 10

  node:
    image: node:24
    working_dir: /app
    volumes:
      - .:/app
    command: npm run dev -- --host 0.0.0.0
    profiles: ["dev"]

  dusk:
    image: selenium/standalone-chromium
    profiles: ["dusk"]

volumes:
  db-data:
```

> This is a sketch; the implementation will pin exact PHP/MySQL/Node tags to the production versions and add the multi-stage Dockerfile.

## Appendix D — Shared-hosting go-live checklist

- [ ] PHP 8.3–8.5 selected; OPcache enabled.
- [ ] MySQL/MariaDB version supports JSON and utf8mb4.
- [ ] Document root points to `public/` **or** path-adjustment pattern applied.
- [ ] `storage/` and `bootstrap/cache/` writable (775).
- [ ] `.env` outside the web root; `APP_DEBUG=false`; `APP_KEY` set.
- [ ] `public/build/manifest.json`, fonts, and images uploaded.
- [ ] `php artisan migrate --force` and seeders run.
- [ ] `php artisan optimize`; caches cleared after seeding.
- [ ] `storage:link` works **or** media fallback route verified.
- [ ] HTTPS + HSTS; HTTP→HTTPS redirect.
- [ ] Admin login, role restrictions, password reset tested.
- [ ] Contact form tested from an external network; admin badge/bell/detail verified.
- [ ] Product page tested; SEO tags/JSON-LD/sitemap verified.
- [ ] QR scan address tested (301) and not present in the sitemap.
- [ ] No prices/cart/checkout/stock anywhere; product JSON-LD has no offers.
- [ ] Slug-change 301 and QR-path-change 301 verified.
- [ ] No email configuration present (`MAIL_MAILER=log`).
- [ ] Backups configured; restore tested.
- [ ] `robots.txt`, `sitemap.xml`, 404, 419, 429 verified.
- [ ] English/LTR on public and admin.
- [ ] Visual parity sign-off; Next app removed.

## Appendix E — SEO launch checklist

- [ ] Unique title/description on home and every product.
- [ ] Canonical URLs absolute and query-free.
- [ ] One H1 per page; logical H2/H3.
- [ ] Product page has visible H1, description, details, gallery alt, related links.
- [ ] Product JSON-LD valid; **no offers/price/availability** and no fake ratings.
- [ ] No price/cart/checkout/stock anywhere on the public site.
- [ ] BreadcrumbList on product pages.
- [ ] Organization/WebSite JSON-LD on home.
- [ ] Sitemap includes all published products; excludes drafts and QR paths; has lastmod.
- [ ] Robots allows public, disallows admin and `/q/`; staging noindex.
- [ ] Product slug changes 301; old URLs work.
- [ ] QR scan paths 301 to product pages; QR not canonical/in sitemap; unpublished QR 404.
- [ ] 404 is noindex.
- [ ] Images have alt/dimensions; hero preloaded; WebP/AVIF.
- [ ] Internal links from catalog/related/breadcrumbs.
- [ ] Core Web Vitals targets met (LCP/CLS/INP).
- [ ] HTTPS/HSTS.
- [ ] `lang="en" dir="ltr"`.
- [ ] Admin `noindex, nofollow`.
- [ ] SEO tests pass in CI.

## Appendix F — Out of scope (explicit)

- Any API, JSON endpoint, SPA, or client-side data fetching.
- React, Next.js, Vue, Livewire, Filament, Inertia, or any admin framework.
- Email notifications, auto-replies, password-reset emails, newsletters.
- Real-time notifications/polling (v1).
- E-commerce, cart, checkout, payments, shipping, inventory, pricing, stock, availability, orders.
- Customer accounts, reviews, wishlists.
- QR image generation in v1 (the admin stores/resolves printed addresses; generation is P2).
- Blog/news/recipes/events/FAQ/careers or any new page other than product pages.
- Multi-language/RTL (English/LTR only).
- Page builder or new public sections.
- Analytics/tracking (v1).
- Scheduled publishing (v1).
- Soft-delete recycle bin.
- 2FA (P2).
- Docker in production on shared hosting.

## Appendix G — Glossary

| Term | Meaning |
|---|---|
| **Blade** | Laravel's server-side templating engine |
| **Alpine.js** | Lightweight JavaScript framework for declarative UI state in HTML |
| **PRG** | POST/Redirect/GET — the standard form pattern that prevents duplicate submissions |
| **Form Request** | Laravel class that encapsulates validation/authorization for a request |
| **Gate** | Laravel authorization check for an ability |
| **JSON-LD** | Structured data embedded in `<script type="application/ld+json">` |
| **Canonical** | The preferred URL for a page, used to avoid duplicate content |
| **301** | Permanent redirect, used when a product slug changes or a QR address resolves |
| **QR scan address** | The stable path/URL encoded in a product’s printed QR code; 301s to the product page |
| **No-commerce** | The site introduces products but does not sell them: no prices, cart, checkout, payments, stock, or availability |
| **Media conversion** | A resized/re-encoded derivative (thumb/card/web) of an uploaded image |
| **Honeypot** | Hidden form field that humans leave empty; bots fill it |
| **LCP** | Largest Contentful Paint — a Core Web Vital |
| **CLS** | Cumulative Layout Shift — a Core Web Vital |
| **INP** | Interaction to Next Paint — a Core Web Vital |
| **Shared hosting** | A single server hosting multiple sites; limited daemons/Node/Redis/Docker |
| **Docker Compose** | Multi-container local/CI/release environment; not the shared-host production runtime |

---

*End of plan. No application code has been created or modified; only this document was updated.*
