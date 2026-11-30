# Alumni Hall of Fame + Hub — Design Spec

**Date:** 2026-12-01  
**Status:** Approved for planning  
**Approach:** Refine in place (home spotlight) + new alumni hub page

## Goal

Make the homepage Notable Nasrarians section feel like a Hall of Fame (more motion, less clutter) and give new alumni a clear path to register via a dedicated hub page — matching competitor expectations (Beaconhouse / City School / Habib) without shipping a full registration form yet.

## Decisions (locked)

| Topic | Choice |
| --- | --- |
| Home CTA destination | Link to `/community/alumni` (form later) |
| Home vibe | Hall of Fame: auto-rotate + horizontal face strip + join CTA |
| Home CTA placement | Gold bar under the face rail |
| Alumni page | Full hub (classic stack) |
| Register block | “Coming soon” + email alumni desk (no mini form) |

## Out of scope

- Full alumni registration form and backend persistence
- Alumni login / member portal / mobile app
- Redesigning unrelated homepage sections
- Changing the floating WhatsApp/contact FAB

## Home — Hall of Fame section

### Current state

Dark-green `alumni-spotlight` on `home.php`: centered portrait carousel, wrapped thumb grid, prev/next. No join CTA. Feels static and the wrapped thumbs clutter mobile.

### Target UX

1. **Header** — Keep eyebrow “Notable Nasrarians”, title “They Walked These Halls”, short lead.
2. **Spotlight** — Large circular portrait + field / name / role with existing fade/scale transitions.
3. **Auto-rotate** — Advance ~every 5s; pause on hover, keyboard focus, or manual thumb/arrow interaction; resume after idle.
4. **Face rail** — Single-row horizontal strip (scroll/swipe on small screens). Active face gets gold ring. No multi-row wrap.
5. **Progress tick** — Thin gold progress bar under the rail reflecting autoplay position.
6. **Controls** — Keep prev/next circles.
7. **CTA** — Gold “Register as Alumni” bar under the rail; supporting line “Join the Nasrarian network”; links to `/community/alumni`.
8. **A11y** — Existing slide `aria-*` preserved; CTA is a real link; honor `prefers-reduced-motion` (no autoplay / no transform motion).

### Visual language

- Background: existing green gradient (`#004D26` → `#002616`)
- Accent: `#FFCC00`
- Watermark “NASRARIANS” retained (subtle)

## Alumni hub — `/community/alumni`

### Routing

- Add page route in `app/routes.php` (nav already links here from `header.php`).
- New view: `app/views/pages/alumni.php`.

### Page stack (top → bottom)

1. **Hero (`page-stage`)** — Eyebrow “Alumni”, title (e.g. “Once a Nasrarian, always”), short lead, primary CTA jump/scroll to register block `#register`.
2. **Message** — Special message from Shahnaz Wazir Ali (S.I.) adapted from live nasraschool.edu.pk/alumni copy.
3. **Notable Nasrarians** — Responsive grid from shared alumni data (photo/monogram, name, field/role).
4. **Testimonials** — Shared testimonials data (“What our alumni say”).
5. **Register block (`#register`)** — Dark green panel:
   - Title: “Register as Alumni”
   - Copy: online registration coming soon; reconnect via email for now
   - Primary: `mailto:` using `config('contact.email')` (`info@nasraschool.edu.pk`) with subject like “Alumni registration interest”
   - Secondary chip/label: “Coming soon”
6. **Events teaser (light)** — One short line that reunions/network events will appear here later — no calendar UI in v1.

### Visual language

Match Careers / other interior pages: `page-stage`, eyebrows, section titles, Montserrat, green + gold accents. No purple/cream AI-default looks; stay on Nasra brand.

## Components & files

| Area | Files |
| --- | --- |
| Home markup | `app/views/pages/home.php` |
| Home / shared styles | `public/assets/css/app.css` (`.alumni-spotlight*` + new hub classes) |
| Spotlight JS | `public/assets/js/app.js` (`[data-alumni-spotlight]`: autoplay, pause, progress) |
| Hub page | `app/views/pages/alumni.php` (new) |
| Route | `app/routes.php` |
| Nav | `app/views/partials/header.php` (already points to `/community/alumni`) |

## Data

- Notable alumni list: same eight people as home (Humayun Saeed, Saife Hassan, Shakeel, Wasim Bari, Arif Khan, Justice Mushir Alam, Dr. Junaid Razzaq, Shahnaz Wazir Ali). Hub uses the same set.
- Testimonials: same copy as home `$testimonials`.
- Photos: existing `public/assets/images/alumni/{slug}.jpg` via `photo()` helper.
- Sharing: extract a small PHP data include (e.g. `app/data/alumni.php`) used by home + hub so the lists stay in sync. Do not invent a CMS.

## Error handling & empty states

- Missing alumni photo → existing monogram fallback.
- No JS → first slide visible; CTA link still works; no autoplay required.
- Invalid/missing mailto target → fall back to Contact page link `/contact`.

## Testing / acceptance

- Mobile: face rail scrolls horizontally without wrapping into a messy grid.
- Autoplay pauses on interaction and respects reduced motion.
- Home CTA and hub hero both reach `#register` / hub page correctly.
- `/community/alumni` returns 200 and appears in sitemap via routes `$pages`.
- Keyboard: thumbs, arrows, and CTA are reachable and labeled.

## Competitor alignment (intent only)

Competitors emphasize **join/register** as a first-class action. This design adds that CTA on home and a real hub destination, while deferring the full form until a later phase.
