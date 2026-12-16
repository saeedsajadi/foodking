# Food King — Laravel 13

A single Laravel 13 application for the Food King product-introduction site. Blade + Alpine.js + Tailwind CSS. No React, no Next.js, no API layer, no sales/prices, no email in v1.

## What is included

- Public home page with hero slideshow, marquee, story, journey, catalog, contact/wholesale form, and footer.
- Product detail pages at `/products/{slug}` with gallery, long description, details, related products, SEO metadata, Product + Breadcrumb JSON-LD, and an enquiry CTA.
- QR scan addresses: each product can store the path/URL printed in its QR code; visiting it 301-redirects to the product page. Old QR paths are preserved through redirects when changed.
- Contact/wholesale messages stored in the admin inbox with unread badges, topbar bell, dashboard counts, read/unread, notes, assignment, CSV export, and status workflow. **No email notifications in v1.**
- Custom Blade admin for all sections, products, categories, media, settings, users, and audit log.
- SEO: per-page metadata, canonical URLs, OpenGraph/Twitter, sitemap, robots, slug/QR redirects, image alt text, hidden home H1, and no `offers`/price/availability schema.
- Docker Compose for local development/CI; shared-hosting build artifacts via `make release`.
- Self-hosted fonts in `public/fonts` (no external font request), with global and per-section font selection in Admin → Appearance.

## Local setup (without Docker)

Requirements: PHP 8.3–8.5, Composer 2, Node 24, SQLite (or MySQL), GD/Imagick.

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link  # optional; Laravel serves /storage/{path} without it
npm install
npm run build
php artisan serve
```

Admin: `http://localhost:8000/admin`

The contact details and product photos are placeholders/samples; update them in **Admin → Settings → Contact** and **Admin → Products**.
Default local account from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` (defaults: `admin@foodking.test` / `Password!12345`). The first login forces a password change.

## Docker Compose

```bash
make up          # starts the stack; builds the image only if it does not exist yet
docker compose exec app php artisan migrate --seed
```

The app is available at `http://localhost:${APP_HOST_PORT:-8081}` (`APP_HOST_PORT` is configurable in `.env`; the local `.env` in this repository uses `8091`). MySQL is exposed on `3309` for local tools. Both host ports are configurable with `APP_HOST_PORT` and `DB_HOST_PORT` if they are already taken.

phpMyAdmin is available at `http://localhost:8083` and is bound to `127.0.0.1` only. It opens pre-authenticated as the `foodking` database user (`foodking` / `secret`); use `root` / `root` for full server access. Override the port with `PMA_HOST_PORT`.

The image contains only the PHP/Apache runtime and Composer. It does not copy the application source, `vendor/`, or compiled assets, so rebuilds are not needed for code changes:

- The whole project is bind-mounted at `/var/www/html`; PHP, Blade, route, and config edits apply immediately (OPcache timestamp validation is enabled).
- `vendor/` is a named Docker volume. The entrypoint runs `composer install` automatically on first start or when `composer.json`/`composer.lock` changes, so dependency updates do not require an image rebuild.
- `node_modules/` is a named Docker volume for the `node` service. Start the Vite dev server with `make dev` (or `docker compose --profile dev up node`) for live CSS/JS updates with HMR, or run `make assets` to build `public/build` without rebuilding the PHP image.
- Use `make build` only when `Dockerfile`, system packages, or the PHP/Apache configuration change.

The image runs Apache as a user matching your host UID/GID so the bind-mounted project stays writable. `make` exports `WWWUSER`/`WWWGROUP` from `id`; when calling Compose directly, override them if your UID is not `1000`:

```bash
WWWUSER=$(id -u) WWWGROUP=$(id -g) docker compose up -d
```

> **Shared hosting note:** Docker Compose is for development/CI/release builds. Typical shared hosting cannot run Docker; production is a file deployment. If you require Docker in production, use a VPS/container host.

## Iranian package mirrors

Docker Hub, Packagist, npm, and Debian's default apt repositories are not reliably reachable from Iran. This project therefore uses Iranian mirrors by default:

| Package source | Mirror | Override |
|---|---|---|
| Docker base images | `docker.kernel.ir` | `DOCKER_REGISTRY=docker.io docker compose build` |
| Debian apt | `repo.iut.ac.ir` | `DEBIAN_MIRROR=deb.debian.org` build arg |
| Composer / Packagist | `mirror.kargadan.ir/repository/composer-jamko` | Edit `repositories` in `composer.json` |
| npm | `mirror.kargadan.ir/repository/npm-group/` | `NPM_REGISTRY=...` environment variable for the `node` service, or `.npmrc` for local installs |

The Dockerfile rewrites the base image's apt sources to the Iranian Debian mirror before `apt-get update` and prefixes all `FROM`/Compose images with `docker.kernel.ir`. The `node` service receives the npm registry through `NPM_REGISTRY`. Composer reads the mirror directly from `composer.json`, including package archives, so no GitHub access is required.

Outside Iran you can build and run against the upstream registries:

```bash
DOCKER_REGISTRY=docker.io \
DEBIAN_MIRROR=deb.debian.org \
NPM_REGISTRY=https://registry.npmjs.org/ \
docker compose up -d
```

To go back to the official Packagist repository, remove the two entries from `repositories` in `composer.json`.

## Deploying to shared hosting

1. Set the domain document root to `public/`, or upload the contents of `public/` to `public_html` and adjust `index.php` paths.
2. Build locally/CI: `composer install --no-dev --optimize-autoloader` and `npm install && npm run build` (or `make release`).
3. Upload the app, `vendor`, `public/build`, `public/fonts`, and `public/images`. Create `.env` on the server.
4. Run via SSH/cPanel terminal:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force   # first deploy
   php artisan storage:link       # optional: Laravel also serves /storage/{path} without a symlink
   php artisan optimize
   ```
5. Ensure `storage/` and `bootstrap/cache/` are writable. Ensure `public/build/manifest.json` exists.
6. Use PHP 8.3–8.5; MySQL 8+ / MariaDB 10.6+; GD/Imagick enabled.
7. Configure HTTPS and a daily backup.

No Redis, queue worker, Node runtime, or email configuration is required in production.

## Contact messages

Messages are saved to `contact_messages`. The sales team monitors **Admin → Messages**; unread messages show in the sidebar badge, topbar bell, dashboard card, and browser title. There is no email notification in v1. Password resets are handled by a super admin in **Users** or by:

```bash
php artisan admin:password admin@example.com
```

## QR scan addresses

- Admin → Products → Edit → **QR scan address**.
- Paste the full URL or path printed in the QR code, or use **Suggest** for `/q/{random}`.
- Visiting the address returns a 301 to `/products/{slug}`.
- Arbitrary printed paths (e.g. `/scan/abc123`) are supported.
- Old QR paths are preserved through `redirects` when changed. Product slug changes never break the QR address.
- Unpublished products return 404 for their QR address.
- QR paths are not in the sitemap and `/q/` is disallowed in `robots.txt`.

## No sales / no prices

The site is product-introduction only. There is no cart, checkout, payment, stock, or availability. Product pages use **Request a Quote**. Product JSON-LD intentionally omits `offers`/`price`/`availability`.

## Commands

```bash
php artisan test          # PHPUnit feature/unit tests
php artisan migrate --seed
php artisan optimize
php artisan admin:password {email}
```

## Documentation

The full review and implementation plan is in [`docs/BACKEND-PLAN.md`](docs/BACKEND-PLAN.md).
