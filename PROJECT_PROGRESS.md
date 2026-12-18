# Propshouse Indonesia — Project Progress

## Project location

`C:\Users\Acer\propshouse` — Laravel 9 company-profile site for Propshouse Indonesia. Static profile architecture: no database, auth, booking, checkout, or marketplace features.

## Phase 1 — Audit

- Laravel `9.52.24`, PHP `8.3.30` (Laragon binary required for vendor/runtime), Vite 4, Tailwind 3, Alpine.js.
- Previous implementation was a low-fidelity “film archive” wireframe: numbered section labels, visible `[placeholder]` copy, config instructions inside image frames, Cormorant Garamond + mono micro-labels, 20 media slots with `src => null`.
- Only genuine brand assets are the supplied original logo and its cropped header version:
  - `public/images/propshouse-logo-original.jpeg` (1080×1080)
  - `public/images/propshouse-logo.jpg` (1077×198, cropped from the original)
- No authentic company photography, project stills, portraits, contact details, history, team names, or approved statistics were available. These remain marked as pending in `config/propshouse.php` and are never fabricated.

## Phase 2 — Design system

Direction: **Vintage Cinematic Editorial** - period character expressed through the **Archive Grotesque** typography system, photography slots, warm monochrome surfaces, and restrained editorial layouts rather than sepia filters, grain overlays, or decorative archive labels.

### Typography - Archive Grotesque

Refreshed on 2026-12-18, replacing Newsreader Variable + Manrope Variable.

- Display, headings, body, and UI: **Archivo** (latin subsets, bundled locally through `@fontsource/archivo`): 400 normal/italic, 500 normal/italic, 600, 700, 800. No external font or CDN requests.
- Archive metadata, captions, and plate notes: **Courier Prime** (latin 400/700, bundled locally through `@fontsource/courier-prime`).
- Tailwind stacks in `tailwind.config.js`: `font-display` and `font-sans` → `Archivo, "Helvetica Neue", Arial, sans-serif`; `font-mono` → `"Courier Prime", "Courier New", Courier, monospace`.
- Centralised in `resources/css/app.css`:
  - `.type-display` (Archivo 800, `clamp(2.45rem, 5vw, 4.35rem)`, line-height 0.95, tracking -0.04em), `.type-h2` (800, -0.035em), `.type-h3` (700, -0.03em).
  - Heavy display headings take a lighter Archivo 500 italic `<em>` accent; no serif fallback remains.
  - `.type-kicker` (11px Archivo 700 uppercase, 0.12em tracking), `.type-label` (13px Archivo 600), `.link-arrow` and `.btn` (12px Archivo 700 uppercase, 0.08em tracking), `.field-label` (12px Archivo 600 uppercase, 0.08em tracking).
  - `.type-lead` (17px→18px Archivo 400, 1.68), `.type-body` (16px Archivo 400, 1.72), `.type-small` (14px Archivo 400).
  - `.archive-meta` (12px Courier Prime 400) reserved for archival metadata: project archive lines, plate notes, and captions.
  - Image-plate decoration (`.plate::after` monogram and project numerals) uses Archivo 800.
  - Labels were tightened from mono/wide-tracked micro-labels to Archivo sans uppercase with moderate tracking; uppercase is limited to kickers, actions, and field labels.

### Colour and surfaces

Monochrome tokens in `tailwind.config.js`: `ink`, `charcoal`, `graphite`, `ash`, `muted`, `line`, `fog`, `paper`, `chalk`. No added accent colour, gradients, sepia, or decorative overlays. The original logo keeps its own colours as the single brand-asset exception.

### Components and shared rules

- `.site-container` (`max-w-site` 1360px), `.section-pad`, `.btn` variants, `.field-label`, `.field-input`, `.link-arrow`.
- Sharp 2px corners, hairline rules, borderless imagery, restrained hover/focus states.
- Global `:focus-visible` ring; dark sections override the ring offset/colour.
- Reduced-motion support disables link/button icon transitions and smooth scrolling.

### Image fallback

Real photography slots live in `config/propshouse.php` (`media`). While `src` is `null`, `x-media-image` renders a clean monochrome brand plate in the intended aspect ratio:

- original logo on a white plate;
- short visitor-facing plate words from `label` / `note`;
- editorial monogram or large project numeral rendered as CSS decoration;
- no config instructions, no `FRAME 001`, no `[placeholder]`, no wireframe notes.

Setting `src` to a path below `public/` replaces the plate with a normal `<img>` in the same frame.

## Phase 3 — Pages

| Route | Layout |
| --- | --- |
| `/` | Hero with business-area index → company introduction → alternating Studio/Property capabilities → asymmetric selected projects → verified-facts highlights → dark inquiry CTA. |
| `/about` | Wide cinematic hero image → overview + company facts → background/direction with tall interior plate → two rental offers → dark organization preview → paper CTA. |
| `/services` | Dark editorial hero with in-page service index → two wide capability spreads with details/inquiry → dark comparison table → paper CTA. |
| `/projects` | Paper hero → staggered six-project mosaic. |
| `/projects/{slug}` | Breadcrumb → project hero with wide plate → overview, props/spaces, production notes → back/next project navigation. |
| `/organization` | Image/text hero → three functional areas ledger → profiles/structure status → dark CTA. |
| `/contact` | Contact hero → details + inquiry form → inquiry guide with preselection links. |

Home required order is preserved with section markers `hero-heading`, `intro-heading`, `capabilities-heading`, `projects-heading`, `highlights-heading`, `contact-cta-heading`.

## Phase 4 — File inventory

### Core

| Path | Purpose |
| --- | --- |
| `config/propshouse.php` | Single source for verified company facts, navigation, business areas, capabilities, comparison, highlights, about/background notes, organization areas, projects, contact notices, and media slots. |
| `app/Http/Controllers/PageController.php` | Page actions, project lookup/404/next project, inquiry preselection, validation-only submit. |
| `routes/web.php` | Named home/about/services/projects/organization/contact routes plus project detail and contact POST. |
| `resources/views/layouts/app.blade.php` | HTML shell, skip link, Vite entry, theme colour, header/footer. |
| `resources/css/app.css` | Font imports, Tailwind layers, centralised type scale, buttons, fields, media-plate decoration. |
| `resources/js/app.js` | Alpine.js start-up only. |
| `tailwind.config.js` | Monochrome tokens, display/sans families, container width, content globs. |

### Active components

- `site-header` — sticky header, logo, desktop nav, single inquiry CTA, Alpine mobile/tablet menu.
- `site-footer` — dark footer, original logo plate, navigation, services, inquiry link.
- `section-label` - uppercase Archivo kicker (no numbering).
- `button` — primary/outline/light/ghost variants with arrow icon.
- `media-image` — real image or intentional monochrome plate; editorial and project variants.
- `project-card` — plate, project title, circular arrow.
- `contact-cta` — dark or paper closing band.

Removed obsolete wireframe components: `archive-image`, `business-area-index`, `person-card`, `organization-chart`, `social-list`.

### Pages

`resources/views/pages/home.blade.php`, `about.blade.php`, `services.blade.php`, `projects.blade.php`, `project-show.blade.php`, `organization.blade.php`, `contact.blade.php`.

### Dependencies

- Added: `@fontsource/archivo`, `@fontsource/courier-prime`.
- Removed: `@fontsource-variable/newsreader`, `@fontsource-variable/manrope` (and previously `@fontsource/cormorant-garamond`).
- Existing Tailwind 3.4, Alpine 3.17, Vite 4.5, Laravel 9.52, PHPUnit 9.6, Pint remain.
- Laravel 9 is EOL; dependency security advisories from the previous build remain a deployment caveat. No auth/database/user query surface is used by this profile.

## Phase 5 — Content and behaviour

- Company name, focus, base, two rental services, and the existence of the company profile are verified and used directly.
- Everything else unverified is either omitted from rendered UI or expressed as a visitor-friendly status note (for example “Official phone, email, and address details are being finalised…”). No fake numbers, names, clients, testimonials, milestones, addresses, or project claims.
- Highlights use only four verified facts: vintage-themed focus, two rental capabilities, film/photography use, Indonesia base.
- Contact form validates server-side (name, email, phone, inquiry type, message) and redirects to `/contact#contact-form` with a transparent status. It does not send or store anything yet.
- Inquiry type can be preselected with `?service=studio-rental`, `?service=property-rental`, or `?service=general`; unknown/malformed values fall back to general.
- Mobile navigation uses Alpine, closes on Escape, and exposes `aria-expanded`, `aria-controls`, and active `aria-current="page"` states.

## Phase 6 — Validation (performed 2026-12-18)

Environment: Windows, Node 26.13.0, headless Chrome 159, Laragon PHP 8.3.30. Server: `php artisan serve --host=127.0.0.1 --port=8000`.

### Build and static checks

- `npm run build` — passed:
  - CSS `app-618e83ac.css` 35.89 kB (gzip 6.76 kB)
  - JS `app-000ff54b.js` 55.68 kB (gzip 19.80 kB)
  - Local latin subsets bundled: Archivo 400 normal/italic, 500 normal/italic, 600, 700, 800 and Courier Prime 400/700 (WOFF2 + WOFF). No Newsreader, Manrope, or Cormorant assets remain.
- `vendor/bin/pint --test ...` — passed.
- `vendor/bin/phpunit` — **OK (29 tests, 241 assertions)** after the typography refresh (`artisan view:clear` run first).
- `artisan view:cache`, `config:cache`, `route:cache` — passed; `artisan optimize:clear` run afterwards.
- `artisan route:list --except-vendor` — eight profile routes plus stock `api/user`.

### Browser checks

- 7 pages × 3 viewports (1440×1000, 768×1024, 390×844): all HTTP 200, zero horizontal overflow, zero out-of-viewport visible elements, one `<h1>` per page, no console errors or failed requests.
- Typography computed in-browser after the refresh: display and headings render Archivo 800 with Archivo 500 italic accents; body/UI/buttons/kickers render Archivo; `.archive-meta` renders Courier Prime. Courier Prime loads only on pages that use archive metadata (all pages except `/contact`), and the built CSS declares no legacy font families.
- Edge widths 320, 360, 390, 414, 640, 768, 1024, 1180, 1280, 1440, 1920: all 7 pages clean, no header overflow.
- Axe (WCAG 2.0/2.1 A/AA + best-practice) on all 7 pages at desktop and mobile: **0 violations** (re-run after the typography refresh).
- Mobile menu at 390px: `aria-expanded` false→true→false, label Menu→Close→Menu, panel display none→block→none, Escape closes, active item identified.
- Logo images (header, footer, plates) resolve and decode; below-fold lazy logo instances load on scroll.
- Link audit: 15 internal targets and 74 fragment links resolve with 0 failures; 0 empty hrefs and 0 external asset requests.
- Contact form browser flow:
  - `/contact?service=studio-rental` preselects Studio Rental.
  - Valid submit redirects to `/contact#contact-form`, shows status, preserves name/email/phone/type, clears message.
  - Invalid submit shows error summary, three `aria-invalid` fields, field messages, and retains email.
- Keyboard: first Tab reveals the visible 128×44 “Skip to content” link (ink background, chalk text, focus ring); mobile menu links and dark-section links have visible light focus rings.
- Full-page screenshots reviewed at desktop/tablet/mobile for all main page types plus open mobile menu and valid/invalid contact states.

### Caveats

- No genuine company photography exists yet; all media slots still render designed monochrome plates.
- Company history, vision/mission, team names/roles, direct contact details, social profiles, and project documentation are pending approval.
- Inquiry delivery is not connected; the form intentionally says so. Before launch, connect mail/queue or a form service and add spam/rate limiting.
- Laravel 9/PHP 8 runtime remains an inherited technical constraint; use PHP 8.3 for Artisan/tests.

## Commands reference (PowerShell)

```powershell
$php83 = 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'

npm run build
& $php83 artisan serve --host=127.0.0.1 --port=8000
& $php83 vendor/bin/phpunit
& $php83 vendor/bin/pint --test app/Http/Controllers/PageController.php config/propshouse.php routes/web.php tests/Feature/CompanyProfileTest.php
& $php83 artisan route:list --except-vendor
& $php83 artisan view:cache
& $php83 artisan optimize:clear
```
