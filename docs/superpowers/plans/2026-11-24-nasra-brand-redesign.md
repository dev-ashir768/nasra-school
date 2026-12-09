# Nasra Brand Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the Nasra School site look around the poster brand — forest green `#004D26`, yellow `#FFCC00`, Montserrat + Source Sans 3 + Caveat — with a poster-style homepage hero and matching header/footer.

**Architecture:** Update Tailwind CDN tokens and shared component classes first so every page inherits the new brand. Restyle chrome (header/footer/CSS chrome). Rewrite `home.php` section-by-section to the poster composition. Sweep leftover rainbow/serif classes on About, Contact, 404 and JS.

**Tech Stack:** PHP views, Tailwind CDN 3.4, Google Fonts, jQuery, existing `photo()` helper, Docker on `:8080`

## Global Constraints

- Colors: primary `#004D26`, primary.dark `#00331A`, primary.light `#0A6B3A`, accent `#FFCC00`, accent.dark `#E6B800`, text `#111111`, muted `#5C5C5C`, surfaces `#FFFFFF` / `#FAFAF7`
- Fonts: Montserrat (display), Source Sans 3 (body), Caveat (script tagline only)
- Do not use purple, cyan, plum, lime-as-brand, Inter, Libre Baskerville, or Kaushan Script
- Hero first viewport: brand + poster headline + one support line + CTA group + faded photo only — no stats/chips/badges
- Cards only for clickable pathway tiles; modest button radius (not pill-default)
- Tagline copy: `Rooted in Values, Ready for the Future`
- Verify at `http://localhost:8080/` (Docker already running)
- Do not commit unless the user explicitly asks

---

## File map

| File | Responsibility |
|------|----------------|
| `public/assets/js/tailwind-config.js` | Brand color + font tokens |
| `app/views/layouts/main.php` | Font links, theme-color, body classes |
| `app/views/partials/styles.php` | Shared type/button/nav component classes |
| `public/assets/css/app.css` | Scrollbar, drawer, progress, hero helpers — hex colors |
| `app/views/partials/header.php` | Nav chrome |
| `app/views/partials/footer.php` | Wave + deep-green footer |
| `app/views/pages/home.php` | Full homepage redesign |
| `public/assets/js/app.js` | Testimonial dot classes using old lime token |
| `app/views/pages/404.php` | Drop `font-serif` |
| `app/views/pages/about.php` / `contact.php` | Inherit theme (minimal) |

---

### Task 1: Design tokens + fonts + shared components

**Files:**
- Modify: `public/assets/js/tailwind-config.js`
- Modify: `app/views/layouts/main.php`
- Modify: `app/views/partials/styles.php`

**Interfaces:**
- Produces: Tailwind classes `bg-primary`, `text-primary-dark`, `text-accent`, `bg-accent`, `font-display`, `font-sans`, `font-script`, `text-ink`, `text-muted`, `bg-surface`; components `.display`, `.section-title`, `.btn`, `.btn-primary`, `.btn-outline`, `.nav-link`, `.eyebrow`, `.brush-word`

- [ ] **Step 1: Replace `tailwind-config.js` entirely**

```js
/**
 * Tailwind CDN config — Nasra poster brand
 */
tailwind.config = {
    theme: {
        container: {
            center: true,
            padding: { DEFAULT: '1rem', lg: '2rem', xl: '3rem' },
        },
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#004D26',
                    light:   '#0A6B3A',
                    dark:    '#00331A',
                },
                accent: {
                    DEFAULT: '#FFCC00',
                    dark:    '#E6B800',
                },
                ink:    '#111111',
                muted:  '#5C5C5C',
                surface: {
                    DEFAULT: '#FFFFFF',
                    soft:    '#FAFAF7',
                },
            },
            fontFamily: {
                sans:    ['"Source Sans 3"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                script:  ['Caveat', 'cursive'],
            },
        },
    },
};
```

- [ ] **Step 2: Update font links and chrome in `main.php`**

Replace the Google Fonts preload/stylesheet URLs with:

```
https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Montserrat:wght@700;800;900&family=Source+Sans+3:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap
```

Change:
- `<meta name="theme-color" content="#004D26">`
- Body class to: `flex min-h-screen flex-col overflow-x-clip bg-surface font-sans text-ink antialiased`

Remove any Inter / Libre Baskerville / Kaushan references.

- [ ] **Step 3: Rewrite `styles.php` component layer**

Replace the `@layer components` block so typography uses `font-display`, buttons use `rounded-lg` (not `rounded-full`), eyebrows use accent sparks (no lime→cyan gradient), and add brush helper:

```html
<style type="text/tailwindcss">
    @layer base {
        html { -webkit-text-size-adjust: 100%; text-rendering: optimizeLegibility; }
        body { @apply text-[15px] leading-[1.75] sm:text-[16px]; }
        h1, h2, h3, h4 { text-wrap: balance; }
        p, li, blockquote { text-wrap: pretty; }
    }

    @layer components {
        .display {
            @apply font-display text-[2.5rem] font-black leading-[1.05] tracking-[-0.02em] text-primary sm:text-[3rem] xl:text-[3.75rem];
        }
        .section-title {
            @apply font-display text-[1.75rem] font-extrabold leading-[1.15] tracking-[-0.02em] text-primary md:text-[2.25rem];
        }
        .title-sm {
            @apply font-display text-[1.375rem] font-extrabold leading-[1.2] tracking-[-0.015em] text-primary md:text-[1.75rem];
        }
        .card-title {
            @apply font-display text-[1.0625rem] font-bold leading-[1.35] text-primary md:text-[1.125rem];
        }
        .lead {
            @apply text-[1.0625rem] leading-[1.7] text-muted md:text-[1.1875rem];
        }
        .body-text {
            @apply leading-[1.75] text-muted;
        }
        .eyebrow {
            @apply inline-flex items-center gap-2 text-xs font-semibold uppercase leading-none tracking-[0.16em] text-primary;
        }
        .stat-number {
            @apply font-display text-[2rem] font-extrabold leading-none tracking-[-0.02em] tabular-nums md:text-[2.25rem];
        }

        .btn {
            @apply inline-flex items-center justify-center gap-2 rounded-lg px-6 py-3 text-sm font-semibold leading-none tracking-[0.01em] transition disabled:cursor-not-allowed disabled:opacity-60;
        }
        .btn-primary {
            @apply bg-primary text-white hover:bg-primary-dark;
        }
        .btn-outline {
            @apply border-2 border-primary text-primary hover:bg-primary hover:text-white;
        }
        .btn-white {
            @apply bg-white text-primary shadow-md hover:bg-accent hover:text-primary-dark;
        }

        .nav-link {
            @apply relative py-2 text-sm font-semibold text-ink/80 transition hover:text-primary;
        }
        .nav-link-active {
            @apply text-primary after:absolute after:inset-x-0 after:-bottom-1 after:h-0.5 after:rounded after:bg-accent;
        }

        .form-label {
            @apply mb-1 block text-sm font-medium text-ink;
        }
        .form-input {
            @apply w-full rounded-lg border border-muted/30 px-4 py-2 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20;
        }

        .brush-word {
            @apply relative inline-block px-2 text-ink;
        }
        .brush-word::before {
            content: '';
            @apply absolute inset-x-0 bottom-[0.15em] -z-10 h-[0.55em] -skew-x-3 rounded-sm bg-accent;
        }
    }
</style>
```

- [ ] **Step 4: Verify tokens load**

Run: open `http://localhost:8080/` (volume-mounted; refresh).  
Expected: fonts request Montserrat/Source Sans 3/Caveat; page may look broken where old `gradient-*` / `complement-*` / `font-serif` classes remain — that is OK until later tasks.

- [ ] **Step 5: Commit only if user asked** — otherwise skip.

---

### Task 2: CSS chrome (scrollbar, drawer, progress) to new palette

**Files:**
- Modify: `public/assets/css/app.css`

**Interfaces:**
- Consumes: hex values from Global Constraints
- Produces: chrome that no longer uses `#7ED957`, `#3F188D`, `#0D6616`

- [ ] **Step 1: Update brand comment and global hexes in `app.css`**

Replace header comment and these values throughout the file:

| Old | New |
|-----|-----|
| `#0D6616` | `#004D26` |
| `#162716` | `#00331A` |
| `#177B12` | `#0A6B3A` |
| `#7ED957` | `#FFCC00` |
| `#3F188D` | `#004D26` |
| `rgba(13, 102, 22, …)` | `rgba(0, 77, 38, …)` |
| selection text `#162716` | `#00331A` |

Specific spots that must change:
- scrollbar-color / thumb gradient / selection
- `#scroll-progress` gradient → `linear-gradient(90deg, #FFCC00, #004D26)`
- `#back-to-top` background/hover
- `.burger` colors
- `.drawer-panel::before` → solid `#004D26` or `linear-gradient(180deg, #FFCC00, #004D26)` (no purple)
- drawer link hover backgrounds: use `rgba(255, 204, 0, .18)` instead of lime tints
- `.hero-dots` focus / `.dot-fill` → `#FFCC00`

- [ ] **Step 2: Soften hero-curve helpers if they assume lime**

If `.hero-curve` or ken-burns rules remain, leave geometry; only update any hard-coded lime/purple colors to primary/accent.

- [ ] **Step 3: Hard refresh and spot-check chrome**

Open home → scroll → open mobile menu.  
Expected: progress bar yellow→green; drawer left edge green/yellow; no purple strip.

---

### Task 3: Header + footer

**Files:**
- Modify: `app/views/partials/header.php`
- Modify: `app/views/partials/footer.php`

**Interfaces:**
- Consumes: `.nav-link`, `.btn-primary`, `font-display`, `text-accent`, `bg-primary`
- Produces: poster-aligned chrome used by all pages

- [ ] **Step 1: Restyle header wordmark and accents**

In `header.php`:
- Header classes: `sticky top-0 z-50 border-b-2 border-primary bg-white/95 backdrop-blur …` (drop `border-primary/10` soft only — use clear green edge)
- Replace `font-serif` on “Nasra School” with `font-display`
- Subtitle: `text-muted` instead of `text-complement-slate`
- Dropdown hover: `hover:bg-accent/20 hover:text-primary` (not `gradient-lime`)
- Drawer: same `font-display` / `text-muted`; replace `border-gradient-lime/50` with `border-accent/60`
- Keep nav structure and links unchanged

- [ ] **Step 2: Rewrite footer to deep green + wave + script tagline**

Replace `footer.php` content with:

```php
<footer class="relative bg-primary text-white/75">
    <!-- Wave from page into footer -->
    <svg class="absolute left-0 top-0 h-10 w-full -translate-y-[99%] text-primary" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor" d="M0,48 C360,0 1080,0 1440,48 L1440,48 L0,48 Z"/>
    </svg>

    <div class="container grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <a href="<?= base_url() ?>" class="flex items-center gap-3">
                <img src="<?= asset('images/branding/logo.webp') ?>" alt="" width="48" height="48" loading="lazy" class="h-12 w-12">
                <span class="font-display text-lg font-extrabold text-white">Nasra School</span>
            </a>
            <p class="mt-4 text-sm leading-relaxed">
                Education Trust Nasra School (ETNS) is a not-for-profit organization established in 1949 under the Trust Act of 1882.
            </p>
            <p class="mt-5 font-script text-2xl text-accent">Rooted in Values, Ready for the Future</p>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Quick Links</h3>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="<?= base_url('about') ?>" class="hover:text-accent">About Us</a></li>
                <li><a href="<?= base_url('academics') ?>" class="hover:text-accent">Academics</a></li>
                <li><a href="<?= base_url('admissions') ?>" class="hover:text-accent">Admissions</a></li>
                <li><a href="<?= base_url('campus-life') ?>" class="hover:text-accent">Campus Life</a></li>
                <li><a href="<?= base_url('alumni') ?>" class="hover:text-accent">Alumni</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Head Office</h3>
            <p class="mt-4 flex gap-3 text-sm leading-relaxed">
                <i class="fa-solid fa-location-dot mt-1 text-accent"></i>
                13, Modern Cooperative Housing Society, Block 7/8, Tipu Sultan Road, Karachi
            </p>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Contact Us</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li><a href="tel:+922132361313" class="flex items-center gap-3 hover:text-accent"><i class="fa-solid fa-phone text-accent"></i> (92-21) 32361313-18</a></li>
                <li><a href="mailto:info@nasraschool.edu.pk" class="flex items-center gap-3 hover:text-accent"><i class="fa-solid fa-envelope text-accent"></i> info@nasraschool.edu.pk</a></li>
            </ul>
            <div class="mt-5 flex gap-3">
                <a href="<?= e(config('social.facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-accent hover:text-primary"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="<?= e(config('social.instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-accent hover:text-primary"><i class="fa-brands fa-instagram"></i></a>
                <a href="<?= e(config('social.youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-accent hover:text-primary"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container flex flex-col items-center justify-between gap-2 py-5 text-center text-xs sm:flex-row sm:text-left">
            <span>&copy; <?= date('Y') ?> Education Trust Nasra School. All rights reserved.</span>
            <a href="https://nasraschool.edu.pk" class="font-semibold text-white hover:text-accent">nasraschool.edu.pk</a>
        </div>
    </div>
</footer>
```

- [ ] **Step 3: Verify chrome**

Open `/`, `/about`, `/contact`.  
Expected: green header edge, Montserrat wordmark, deep-green footer with yellow script tagline and wave.

---

### Task 4: Homepage — poster hero

**Files:**
- Modify: `app/views/pages/home.php` (hero section only; leave later sections for Task 5)

**Interfaces:**
- Consumes: `.brush-word`, `.btn-primary`, `.btn-outline`, `font-display`, `photo()`
- Produces: first-viewport poster composition

- [ ] **Step 1: Replace the HERO section (from `<!-- ============ HERO ============ -->` through end of that `<section>`) and remove the VALUES STRIP section entirely**

New hero (keep `$heroSlides` array at top for optional later use, or simplify to a single photo — prefer single strong photo `home/hero-2.jpg` or `home/hero.jpg` for poster feel):

```php
<!-- ============ HERO ============ -->
<section class="relative overflow-hidden bg-surface">
    <!-- Photo: soft left fade (desktop) -->
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[48%] lg:block xl:w-[52%]">
        <?= photo('home/hero-2.jpg', 'Nasra School student', 'h-full w-full object-cover object-[center_20%]', true) ?>
        <div class="absolute inset-0 bg-gradient-to-r from-surface via-surface/80 to-transparent"></div>
    </div>

    <div class="container relative pb-16 pt-12 lg:min-h-[78vh] lg:pb-24 lg:pt-20">
        <div class="max-w-xl xl:max-w-[36rem]">
            <h1 class="font-display text-[2.35rem] font-black uppercase leading-[1.02] tracking-tight sm:text-[3rem] xl:text-[3.6rem]">
                <span class="hero-in block text-primary" style="--d:.1s">Real Education</span>
                <span class="hero-in block text-ink" style="--d:.22s">Begins With</span>
                <span class="hero-in relative mt-1 inline-block text-ink" style="--d:.34s">
                    <span class="absolute -top-3 left-0 flex gap-1" aria-hidden="true">
                        <span class="h-3 w-0.5 rotate-[-25deg] bg-accent"></span>
                        <span class="h-4 w-0.5 bg-accent"></span>
                        <span class="h-3 w-0.5 rotate-[25deg] bg-accent"></span>
                    </span>
                    A Child's
                </span>
                <span class="hero-in mt-1 block" style="--d:.46s">
                    <span class="brush-word text-ink">Thinking</span>
                </span>
            </h1>
            <p class="hero-in lead mt-6 max-w-md" style="--d:.58s">
                Affordable, high-quality English-medium education rooted in character, tolerance, and opportunity — since 1949.
            </p>
            <div class="hero-in mt-8 flex flex-wrap gap-4" style="--d:.7s">
                <a href="<?= base_url('admissions') ?>" class="btn btn-primary">Explore Admissions <i class="fa-solid fa-arrow-right"></i></a>
                <a href="<?= base_url('about') ?>" class="btn btn-outline">Our Story</a>
            </div>
        </div>

        <!-- Mobile photo -->
        <div class="hero-in relative mt-10 aspect-[4/3] overflow-hidden lg:hidden" style="--d:.8s">
            <?= photo('home/hero-2.jpg', 'Nasra School student', 'h-full w-full object-cover', true) ?>
            <div class="absolute inset-0 bg-gradient-to-t from-surface via-transparent to-transparent"></div>
        </div>
    </div>
</section>
```

Delete the entire VALUES STRIP section that followed the old hero (Tolerance/Teamwork chips).

- [ ] **Step 2: Verify first viewport**

Open `http://localhost:8080/`.  
Expected: poster headline with yellow brush under THINKING, sparks above A CHILD'S, faded photo on right (desktop), no value chips overlapping the fold.

---

### Task 5: Homepage — remaining sections

**Files:**
- Modify: `app/views/pages/home.php` (About through Closing CTA)

**Interfaces:**
- Consumes: new tokens, `photo()`, existing `$testimonials`, `$stages` (update accent arrays)

- [ ] **Step 1: Update `$values` / `$stages` accent arrays at top of `home.php`**

If `$values` is unused after Task 4, remove it.  
Rewrite `$stages` accents to green-only:

```php
$stages = [
    ['Pre-Primary',      'fa-child-reaching', 'pre-primary',      ['bg-primary', 'bg-primary/10 text-primary', 'group-hover:bg-primary group-hover:text-white']],
    ['Primary',          'fa-graduation-cap', 'primary',          ['bg-primary', 'bg-primary/10 text-primary', 'group-hover:bg-primary group-hover:text-white']],
    ['Secondary',        'fa-book-open',      'secondary',        ['bg-primary', 'bg-primary/10 text-primary', 'group-hover:bg-primary group-hover:text-white']],
    ['Higher Secondary', 'fa-user-graduate',  'higher-secondary', ['bg-primary', 'bg-primary/10 text-primary', 'group-hover:bg-primary group-hover:text-white']],
];
```

- [ ] **Step 2: Restyle About / Legacy**

- Drop offset lime/cyan frame; use simple photo + `border-l-4 border-accent` on the text column or a thin green rule under eyebrow
- Move “11,000+” into the numbers band instead of a floating sticker (remove absolute stat card)

- [ ] **Step 3: Numbers band**

Replace gradient `from-primary to-gradient-green` / lime icons with:

```html
<section class="container" aria-label="Nasra School in numbers">
    <div class="grid grid-cols-2 gap-y-8 rounded-xl bg-primary px-6 py-9 text-center text-white md:grid-cols-4 md:divide-x md:divide-white/15" data-animate="zoom">
        <!-- each cell: accent icon chip bg-accent/20 text-accent, stat-number, label text-white/80 -->
        ...
    </div>
</section>
```

Keep the same four facts: 5 campuses, PK–12, 1949, 500,000+ alumni.

- [ ] **Step 4: Academic pathways**

Keep grid of 4 linked tiles. Ensure top bar uses `bg-primary` only. Border: `border-muted/20`. Hover: slight lift, no multi-colored shadows (`hover:shadow-lg`).

- [ ] **Step 5: Motto — replace purple banner**

```html
<section class="container" aria-label="Our motto">
    <div class="rounded-xl border border-primary/10 bg-surface-soft px-8 py-10 md:px-12" data-animate="fade-up">
        <h2 class="title-sm">Our Motto: <span class="relative text-primary after:absolute after:inset-x-0 after:-bottom-1 after:h-1 after:bg-accent">Tolerance</span></h2>
        <p class="mt-4 max-w-xl text-muted">At Nasra School, we respect different beliefs, backgrounds and perspectives.</p>
    </div>
</section>
```

- [ ] **Step 6: Campus life — untilt photos**

Replace tilted postcard grid with a simple 3-column photo strip (`gap-3`, no rotate classes).

- [ ] **Step 7: Testimonials**

- Background: `bg-primary` or `bg-surface-soft` with `text-ink` — prefer deep green with white text for contrast, but **no** navy/cyan gradients
- Replace `!bg-gradient-lime` dots (in PHP markup) with `!bg-accent`
- Quote: use `font-sans` or light italic, not `font-serif`
- Initials circle: `bg-accent text-primary-dark`

- [ ] **Step 8: Founder section**

- Replace lime curve overlays with `bg-primary/40` or remove colored overlay frames
- Keep copy and quote; `font-display` for title; quote without serif requirement

- [ ] **Step 9: Closing CTA**

```html
<section class="relative overflow-hidden bg-primary text-white">
    <svg class="absolute left-0 top-0 h-12 w-full text-surface" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor" d="M0 0h1440v10C1200 40 960 0 720 14S240 44 0 10z"/>
    </svg>
    <div class="container relative flex flex-col items-start gap-6 pb-14 pt-24 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Be Part of the Nasra Story</h2>
            <p class="mt-3 font-script text-3xl text-accent">Rooted in Values, Ready for the Future</p>
        </div>
        <a href="<?= base_url('admissions') ?>" class="btn btn-white !px-8 !py-4 text-base">View Admissions <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>
```

- [ ] **Step 10: Full homepage visual pass**

Scroll entire home on desktop and mobile width.  
Expected: green/yellow only; no purple/cyan/lime; no value chips in hero; wave into CTA/footer.

---

### Task 6: Sweep leftovers (JS + inner pages)

**Files:**
- Modify: `public/assets/js/app.js`
- Modify: `app/views/pages/404.php`
- Modify: `app/views/pages/about.php` / `contact.php` only if old tokens remain
- Grep whole repo for dead tokens

**Interfaces:**
- Consumes: `bg-accent` class name for testimonial dots

- [ ] **Step 1: Fix testimonial dots in `app.js`**

Replace:

```js
$dots.removeClass('w-8 !bg-gradient-lime').addClass('w-2.5')
    .eq(index).removeClass('w-2.5').addClass('w-8 !bg-gradient-lime');
```

with:

```js
$dots.removeClass('w-8 !bg-accent').addClass('w-2.5')
    .eq(index).removeClass('w-2.5').addClass('w-8 !bg-accent');
```

- [ ] **Step 2: Fix 404**

Change `font-serif text-7xl ... text-primary` to `font-display text-7xl font-black ... text-primary`.

- [ ] **Step 3: Repo grep for banned tokens**

Run (PowerShell):

```powershell
rg -n "gradient-(purple|cyan|plum|lime|night)|complement-|font-serif|Libre Baskerville|Kaushan|Inter|accent-rust|#7ED957|#3F188D|#0D6616" app public --glob "!docs/**"
```

Expected: no matches in views/assets (docs may still mention old values historically — leave docs as-is). Fix any remaining hits.

- [ ] **Step 4: Final verification**

```powershell
# pages respond
@( '/', '/about', '/contact', '/not-a-page' ) | ForEach-Object {
  $r = Invoke-WebRequest "http://localhost:8080$_" -UseBasicParsing
  "$_ -> $($r.StatusCode)"
}
```

Expected: `/` `/about` `/contact` → 200; `/not-a-page` → 404 page still branded.

Manual: homepage first fold matches poster language; footer shows yellow script tagline.

---

## Spec coverage checklist

| Spec item | Task |
|-----------|------|
| Color tokens | 1 |
| Fonts Montserrat / Source Sans 3 / Caveat | 1 |
| Component buttons/nav/brush | 1 |
| CSS chrome hex update | 2 |
| Header | 3 |
| Footer wave + tagline | 3 |
| Poster hero | 4 |
| Remove values strip from fold | 4 |
| About, numbers, pathways, motto, campus, alumni, founder, CTA | 5 |
| JS + 404 sweep | 6 |

## Execution handoff

Plan saved. Choose how to implement:

1. **Subagent-Driven (recommended)** — fresh subagent per task, review between tasks  
2. **Inline Execution** — run tasks in this session with checkpoints  

Which approach?
