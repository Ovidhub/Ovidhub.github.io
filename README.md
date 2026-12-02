# Developer Portfolio (Laravel)

[![CI](https://github.com/Ovidhub/portfolio/actions/workflows/ci.yml/badge.svg)](https://github.com/Ovidhub/portfolio/actions/workflows/ci.yml)

A server-rendered, SEO-optimized web developer portfolio built with **Laravel 11**,
**Blade**, **Tailwind CSS v4** and **Alpine.js**, backed by a database with a full
admin panel for managing content.

## Features

- **Public site** (server-rendered for SEO): hero, services, about, tools, projects,
  blog, testimonials and a working contact form.
- **Dedicated pages** with crawlable, slugged URLs: `/projects`, `/projects/{slug}`,
  `/blog`, `/blog/{slug}`.
- **Admin panel** (`/admin`): authentication + CRUD for projects, blog posts,
  testimonials, services and tools; editable profile/SEO settings with image & CV
  uploads; and a contact-message inbox.
- **Contact form** stores submissions in the database **and** emails a notification.
- **SEO**: per-page title/description/canonical, Open Graph + Twitter cards, JSON-LD
  structured data (`Person`, `WebSite`, `Article`, `BreadcrumbList`), auto-generated
  `sitemap.xml` and `robots.txt`, semantic HTML and lazy-loaded images.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm

## Setup

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

# SQLite (default). Create the database file:
#   Windows (PowerShell):  New-Item database/database.sqlite -ItemType File
#   macOS / Linux:         touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link

# Build assets (or use `npm run dev` while developing)
npm run build

php artisan serve
```

Visit `http://localhost:8000`.

### Admin access

The seeder creates an admin account:

- **URL:** `/admin/login`
- **Email:** `admin@example.com`
- **Password:** `password`

> Change these immediately for any real deployment (update the seeder or the user
> record, and set a strong password).

## Configuration

- **Database:** SQLite by default. To use MySQL, set `DB_CONNECTION=mysql` and the
  related `DB_*` values in `.env`.
- **Email (SMTP):** The contact form always saves submissions to the database (visible
  under **Admin → Messages**) and additionally emails a notification. To send real
  email, set the SMTP credentials in `.env`:

  ```dotenv
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.gmail.com      # Mailgun: smtp.mailgun.org · Postmark: smtp.postmarkapp.com
  MAIL_PORT=587
  MAIL_SCHEME=tls
  MAIL_USERNAME=you@gmail.com
  MAIL_PASSWORD=your-app-password   # Gmail: create at https://myaccount.google.com/apppasswords
  MAIL_FROM_ADDRESS=you@gmail.com
  CONTACT_NOTIFICATION_EMAIL=you@gmail.com   # where submissions are sent
  ```

  After editing `.env`, run `php artisan config:clear`. Send a quick test with:

  ```bash
  php artisan tinker --execute="Mail::raw('SMTP works', fn(\$m) => \$m->to(config('mail.contact_notification'))->subject('Test'));"
  ```

  > Gmail requires 2-Step Verification plus a 16-character **App Password** (your normal
  > password won't work). Set `MAIL_MAILER=log` to disable real sending — notifications
  > then go to `storage/logs/laravel.log` and nothing breaks.
  >
  > If SMTP is misconfigured the visitor still sees a success message and the submission
  > is saved; the delivery error is logged rather than shown.
- **Content:** Everything (name, bio, stats, contact details, social links, SEO
  defaults, images, CV) is editable under **Admin → Profile & SEO**.

## Deployment (GitHub Pages — recommended)

The public site has no runtime dependencies: every page is rendered from seeders
and committed to git. `php artisan site:export` renders the whole site to static
HTML, which GitHub Pages serves from a CDN — free indefinitely, no cold start,
and nothing that expires.

```bash
APP_URL=https://your-project.pages.dev php artisan site:export   # → dist/
```

The command exports `/`, `/projects`, every published project and post, `/blog`,
`/funnel`, `sitemap.xml`, `robots.txt` and a `404.html`. Unpublished work is
skipped, and admin routes are never exported — there is no server to
authenticate against once the site is static.

`APP_URL` becomes every canonical, Open Graph and internal link in the output, so
it must match the URL the site is served from.

> **Serve from a domain root, not a subdirectory.** This repo is named
> `Ovidhub.github.io`, so GitHub Pages serves it at `https://ovidhub.github.io/`.
> That matters: web font URLs baked into the compiled CSS by Vite, and image
> paths stored in seeders (`/images/daniel-hero.png`), are root-relative and
> **404 under a `/<repo>/` subpath**. Vite's `base` and `ASSET_URL` do not fix
> the font case — the fonts plugin writes `/build/` regardless. Root hosting
> avoids the whole problem.

### One-time setup

1. In the repo: **Settings → Pages → Build and deployment → Source →
   GitHub Actions**.
2. Push to `main`.

That's it. [`.github/workflows/deploy-github-pages.yml`](.github/workflows/deploy-github-pages.yml)
reads the correct base URL from `actions/configure-pages`, so there is nothing to
configure by hand. The site is live at <https://ovidhub.github.io>.

> Requires a public repo on a free GitHub plan; Pages on private repos needs a
> paid plan.

### Other static hosts

`dist/` is plain HTML and works anywhere — Cloudflare Pages, Netlify, Vercel,
S3, nginx. Export with `APP_URL` set to that host's URL and upload the folder.
A Cloudflare Pages workflow lived at `.github/workflows/deploy-pages.yml` before
commit `57ffcdf` if you want it back.

### Deploying to Vercel

Vercel's build image ships no PHP, so [`scripts/vercel-build.sh`](scripts/vercel-build.sh)
fetches a self-contained PHP 8.3 CLI (with Composer) from the npm registry, runs
this same export against a throwaway SQLite database, and hands Vercel a `dist/`
of plain files. [`vercel.json`](vercel.json) wires that up: no serverless functions
and no runtime, so the deployment is static hosting and stays inside the free tier.

1. On Vercel: **Add New → Project**, import this repository.
2. Leave **Framework Preset** on *Other* — the install command, build command and
   output directory all come from `vercel.json`. Nothing to type by hand.
3. Optionally set a **`CONTACT_FORM_ENDPOINT`** project environment variable.
4. Deploy. Pushes to `main` (or your chosen production branch) redeploy it.

`APP_URL` is read from `VERCEL_PROJECT_PRODUCTION_URL` / `VERCEL_URL`, so canonical,
Open Graph and sitemap links match the domain the deployment is served from. The
first deployment of a project also has to land on a domain **root** — see the note
above; `https://<project>.vercel.app` and any custom domain both qualify.

> **Gotcha:** `composer.lock` must be committed, and the export fails the build if
> any route renders non-200 — a broken seeder shows up as a failed deployment
> rather than a half-built site.

### The contact form

A static host can't run the Laravel contact controller. Set
`CONTACT_FORM_ENDPOINT` to a third-party form endpoint (Formspree, Basin, a
Cloudflare Pages Function) and the form posts there instead.

Leave it unset and the exported site **replaces the form** with direct email and
WhatsApp links. That is deliberate: a form that posts into the void loses
enquiries silently, which is worse than not offering one.

### Editing content

Content lives in `database/seeders/`. Edit, commit, push — the workflow re-seeds
a throwaway database at build time and re-renders. Run the admin panel locally
(`php artisan serve`) when you want a UI for it.

## Deployment (Render)

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/Ovidhub/portfolio)

This repo ships with a `Dockerfile`, `docker/entrypoint.sh` and a `render.yaml`
blueprint for one-click deployment on [Render](https://render.com).

1. Push the repo to GitHub (already done).
2. On Render: **New + → Blueprint**, connect this repository. Render reads
   `render.yaml` and configures a free Docker web service.
3. When prompted, set the **`APP_KEY`** environment variable to a value generated
   with `php artisan key:generate --show` (a `base64:...` string).
4. Click **Apply / Deploy**. The container builds, runs migrations, seeds the
   database, caches views and serves the app. Your URL will be
   `https://<service-name>.onrender.com`.

The entrypoint sets `APP_URL` automatically from Render's external URL, so
canonical, Open Graph and sitemap links are correct.

> **Free-tier notes:**
> - `render.yaml` provisions a **managed Postgres** database, so posts,
>   testimonials, settings and contact messages persist across restarts.
>   Projects are the exception: `docker/entrypoint.sh` re-runs `ProjectSeeder`
>   on every boot, so edit projects in the seeder, not the admin panel.
> - **Render's free Postgres is deleted about 30 days after creation.** When it
>   goes, `migrate` fails on boot and the whole service stops responding — not
>   just the database. Watch for this, or point `DB_*` at an external free
>   Postgres (Neon, Supabase) that doesn't expire.
> - Free web services sleep after inactivity and cold-start in ~50s.
>
> The Cloudflare Pages route above avoids all three problems.

## Testing

```bash
php artisan test
```

## Tech

Laravel 11 · Blade · Tailwind CSS v4 · Alpine.js · SQLite · Pest/PHPUnit
