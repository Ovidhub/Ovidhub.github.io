# Case Studies + Platform Repositioning — Design

**Date:** 2026-08-02
**Status:** Approved

## Goal

Reposition the portfolio from generic web-dev services ("fast, SEO-friendly websites")
to platform engineering, and make three case studies the centerpiece. Target buyer:
founders, funded startups and agencies paying $2K–$8K+ per project.

Positioning line: **"I build marketplace, fintech, and blockchain platforms."**

## Decisions

| Decision | Choice |
|---|---|
| Repositioning scope | Whole home page. Hero, meta and about rewritten; `services` leaves the home page; existing 7 projects demoted to "Other work" |
| Content store | Extend the `projects` table — stays admin-editable, reuses existing routes/SEO/sitemap |
| CTA target | `mailto:` fallback, stored as an editable setting so a calendar URL can replace it without a redeploy |
| Incomplete case study | Scaffolded with `published = false` so it never renders publicly with placeholder text. Resolved for Nexiae — now published with real detail |
| Pricing | Not stated anywhere. The CTA qualifies |

## Data layer

### Migration: `add_case_study_fields_to_projects`

All columns nullable or defaulted; the existing 7 projects are unaffected.

| Column | Type | Purpose |
|---|---|---|
| `is_case_study` | bool, default `false` | Marks a flagship project |
| `published` | bool, default `true` | Hides a scaffolded case study from the public site |
| `role` | string, nullable | e.g. "CEO/CTO — led the full technical build" |
| `problem` | text, nullable | The problem the platform solves |
| `status` | string, nullable | Short label, e.g. "In active development" |
| `status_detail` | text, nullable | Honest specifics, e.g. "backend scaffold built" |
| `stack` | json, nullable | `[{group, items[]}]` — grouped, unlike the flat `tags` |
| `screenshots` | json, nullable | `[{path, caption}]`; empty renders labelled placeholder frames |

`tags` is retained for card chips. `stack` drives the case-study detail page.

### Migration: `add_positioning_and_cta_to_site_settings`

`positioning` (string), `cta_label` (string), `cta_url` (string).

### Model

`Project` gains `scopePublished()`, `scopeCaseStudies()`, and casts for
`stack`, `screenshots`, `is_case_study`, `published`.

**Every public query applies `published`:** `HomeController`,
`ProjectController@index`, `@show` (404 when unpublished), the related-projects
query, and `SitemapController`. Admin queries deliberately do not, so hidden
case studies remain editable.

## Content

`ProjectSeeder` gains three entries at `sort_order` 0–2 with `is_case_study => true`.
The existing seven shift to 3–9 and stay `false`.

1. **FarmBux** — Nigerian farm-to-consumer agriculture marketplace.
   Role: CEO/CTO, led the full technical build.
   Stack: Laravel 11 backend / Next.js dashboard / React Native (Expo) customer app.
   Status: in active development.

2. **RiskLock AI** — fintech risk-enforcement platform connecting investors, traders
   and account managers via MT5. Enforces max drawdown, daily loss and position
   limits; auto-disables trading on breach.
   Stack: Python, FastAPI, PostgreSQL, MetaApi.
   Status: backend scaffold built, in development.

3. **Nexiae** — non-custodial BNB Smart Chain wallet, built as a proof of concept.
   Role: sole developer. Stack: React Native / Expo / TypeScript, ethers v6,
   expo-secure-store, WebAuthn, EAS Build, Vercel.
   Status: live demo on mainnet with a 0.01 BNB send ceiling.

   Details were read from the private `Ovidhub/demo_wallet` repo rather than
   supplied in the brief. **Correction on the way in:** the brief described
   "MPC-based recovery", but the codebase contains no MPC — recovery is a standard
   BIP-39 12-word mnemonic. The case study says mnemonic. Do not re-add an MPC
   claim unless it actually ships.

No outcome metrics, user counts, revenue figures or client names are written —
none were supplied.

### Known trap: re-seeding overwrites admin edits

`ProjectSeeder` uses `updateOrCreate` keyed on slug, and Render's free tier
re-seeds SQLite on every container restart. Admin-panel edits do not survive.
The wallet's details should be filled in **in the seeder and committed**, not typed
into `/admin`. Pre-existing behaviour; documented because it directly affects the
"fill it in later" plan. Permanent fix is managed Postgres.

## Views

Home page order (`services` removed from home; its records and admin CRUD stay):

```
hero → marquee → CASE STUDIES → how I work → about
     → other work → tools → testimonials → blog → contact
```

| File | Change |
|---|---|
| `partials/home/hero.blade.php` | Rewritten. H1 = positioning line; primary CTA. Existing blob/pills/spinner character retained |
| `partials/home/case-studies.blade.php` | New. Wide cards, stacked on mobile |
| `components/case-study-card.blade.php` | New. Role, grouped stack, status pill |
| `partials/home/process.blade.php` | New. "How I work" — 4 steps + 3 timeline bands |
| `partials/home/projects.blade.php` | Becomes "Other work" — compact grid of non-case-study projects |
| `projects/show.blade.php` | Branches: case studies get the structured layout, others keep today's `body` rendering |
| `components/cta-band.blade.php` | New. Reusable; on each case-study page and above the footer |
| `partials/navbar.blade.php` | "Case Studies" link added; "Contact Me" → "Book a Call" |

Case-study detail layout: problem → role → stack → status → screenshot frames → CTA.

Screenshot placeholders are dashed CSS frames carrying their intended caption —
zero network cost, and they read as deliberate rather than broken.

## How I work (approved copy)

1. **Scoping call** — 30 min, free. Goals, constraints, budget. You leave with a
   written scope whether we work together or not.
2. **Technical proposal** — 2–3 days. Architecture, stack, milestones, fixed price.
3. **Build in milestones** — 2–8 weeks typical. Weekly demo links; working software,
   not status reports.
4. **Handover + support** — 30 days included. Deployment, docs, walkthrough, bug fixes.

Typical timelines: MVP / single platform 4–6 weeks · multi-surface (web + mobile)
8–12 weeks · scoped feature or rescue 1–3 weeks.

## Non-functional

- No new JS, no new dependencies, no new image assets. Tailwind only, existing
  `#1a3c2a` / `#f5a623` palette.
- Mobile-first; case-study cards stack single-column.
- `SiteSettingSeeder` meta rewritten to platform language.

## Tests

Added to `PublicPagesTest`:

- home renders case studies
- a case-study page renders its structured sections
- an unpublished project returns 404 and is absent from `/projects`
- the sitemap excludes unpublished projects

Full `php artisan test` suite must pass.

## Out of scope

Pricing tables. Managed Postgres migration. Testimonial/blog rewrites.
The wallet's real name, stack and status until supplied.
