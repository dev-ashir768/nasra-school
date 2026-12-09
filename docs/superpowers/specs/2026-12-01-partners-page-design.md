# Partners page design — `/community/partners`

**Date:** 2026-12-01  
**Status:** Approved for planning (pending user review of this spec)  
**Source content:** https://nasraschool.edu.pk/partnerships/  
**Logo reference:** legacy “More to Explore” partner logo wall (old site UI)

## Goal

Build the missing `/community/partners` page already linked in Community nav. Port live partnerships copy into the new site patterns, and replace the old uneven green logo wall with a modern, uniform logo grid.

## Brand rules

- Use **Nasra School** in all user-facing copy.
- Do not use ETNS / Education Trust Nasra School wording from the legacy page.
- Match existing Community/About visual language (Alumni hub patterns).

## Scope

### In

1. Route + page view for `/community/partners`
2. Shared data file for intro, featured collaborations, partner logos, and contact
3. Page sections: hero, intro, featured collaborations, logo grid, partner CTA
4. CSS for editorial list + soft studio logo tiles
5. Download/normalize partner logos from the legacy WordPress site into `public/assets/images/partners/`
6. Name-text fallback when a logo file is missing

### Out

- Partner admin/CMS
- Click-through partner detail pages
- Partner login / portal
- New contact form (mailto + phone only)
- Homepage partners strip (unless added later)

## Page architecture

Top to bottom:

| # | Section | Purpose |
|---|---------|---------|
| 1 | Dark hero (`about-hero--dark`) | Brand-aligned entry: Community · Partners, headline, lede, meta chips |
| 2 | Intro (white) | Partnership mission copy from live site, Nasra School wording |
| 3 | Featured collaborations | Five live-site stories as an editorial list |
| 4 | Partners logo grid | Uniform soft studio tiles for all partner logos |
| 5 | Partner with us CTA | Contact Ms. Sadaf Imam (email + head-office phone) |

## Visual decisions (approved)

### Logo grid — Soft studio tiles

- Light green-grey section background
- Equal-size white tiles with subtle border / soft radius
- Logos centered with consistent max height; `object-fit: contain`
- No green full-bleed wall; no mixed tile sizes
- Missing logos: render partner name as typography inside the same tile

### Featured collaborations — Editorial list

- Not card grid
- Each row: partner name + activity label (left), short blurb (right)
- Hairline dividers; compact and readable
- Five stories from live site:
  1. British Council — STEM career consultation
  2. English Access Microscholarship Program — Access Program
  3. Horizon Welfare Association — Teacher training workshop
  4. Community Advisory Welfare Services — Landscape & tree plantation
  5. Nestlé Pakistan — Milo promotional activity

## Content

### Hero

- Kicker: `Community · Partners`
- Title: `Meaningful collaborations`
- Lede: short paraphrase of live intro (learning experiences, awareness, mentoring for students and faculty)
- Meta chips: `STEM` · `English` · `Environment` · `Mentorship`

### Intro

- Adapted from live “Forging meaningful collaborations…” body
- Emphasize reputable organizations sharing knowledge, resources, and time with students and faculty
- All references say Nasra School

### Partner contact

- Name: Ms. Sadaf Imam
- Role: Manager, Communications & Resource Mobilization
- Email: sadaf.imam@nasraschool.edu.pk
- Phone: 021-32361313-4 (Head Office)
- CTA: mailto button; supporting sentence for speakers, mentors, sponsors, workplace/landmark visits, ongoing initiatives

### Partner logos

- Seed inventory from the legacy logo wall (~35–40 orgs: e.g. British Council, Nestlé, UBL, Unilever, AKU, USAID, SZABIST, PCB, DHL, Roche, etc.)
- Pull image assets from old site media where available; skip unavailable files and use name fallback
- Store under `public/assets/images/partners/{slug}.png` (or `.webp`/`.jpg` as sourced)
- Data entries: `name`, `slug`, optional `logo` filename
- View checks `is_file` and falls back to name label
- Logos are display-only (no external partner URL required in v1)

## Technical design

### Files

| Path | Role |
|------|------|
| `app/routes.php` | Add `/community/partners` page entry |
| `app/data/partners.php` | Intro, featured list, logos, contact |
| `app/views/pages/partners.php` | Page markup |
| `public/assets/css/app.css` | `.partners-*` styles |
| `public/assets/images/partners/*` | Logo assets |

### Patterns to reuse

- Alumni-style dark hero (`about-hero`, kicker, title, lede, meta)
- Eyebrow / section-title / body-text / lead utilities
- `data-animate` entrance motion (2–3 intentional motions across sections)
- `photo()` helper where applicable; plain `<img>` for partner logos with alt = partner name
- `e()` escaping for all text output

### Data shape (illustrative)

```php
$partnersIntro = [ /* eyebrow, title, paras[] */ ];

$featuredCollaborations = [
  ['partner' => '...', 'label' => '...', 'blurb' => '...'],
];

$partnerLogos = [
  ['name' => '...', 'slug' => '...', 'logo' => 'ubl.png'], // logo optional
];

$partnersContact = [
  'name' => 'Ms. Sadaf Imam',
  'role' => 'Manager, Communications & Resource Mobilization',
  'email' => 'sadaf.imam@nasraschool.edu.pk',
  'phone' => '021-32361313-4',
];
```

## Responsive behavior

- Hero: existing about-hero behavior
- Featured list: stacks to single column on small screens (name/label above blurb)
- Logo grid: ~2 cols mobile → 3–4 tablet → 5–6 desktop
- CTA: readable stack on mobile; email + phone always tappable

## Accessibility

- Section landmarks with `aria-labelledby`
- Logo images have meaningful `alt` (partner name); decorative wrappers `aria-hidden` only when appropriate
- Name fallback tiles are text, not empty boxes
- Sufficient contrast: logos sit on white tiles, not on green

## Success criteria

- `/community/partners` resolves (no 404) and appears in sitemap via routes list
- Page includes intro, 5 featured stories, logo grid, and contact CTA
- Logo tiles are uniform; no patchwork sizing
- Copy uses Nasra School branding only
- Missing logos degrade to name labels without breaking layout
- Desktop and mobile layouts remain readable and aligned with site design system

## Implementation notes

1. Add route + empty view shell first
2. Add data file with copy and logo inventory
3. Build sections in page order
4. Fetch/normalize logos; wire paths; verify fallbacks
5. Style + light motion polish
6. Manual check on `/community/partners` desktop and mobile widths
