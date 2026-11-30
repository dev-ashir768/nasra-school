# UI Consistency — Shared Inner Page Shell

**Date:** 2026-12-01  
**Status:** Approved for planning  
**Goal:** Make typography, CTAs, and page heroes consistent and symmetric across the Nasra School site.

## Problem

Inner pages currently use three different shells (`about-hero`, `page-stage`, and a plain About header). CTA buttons use one-off size overrides (especially home `!px-8 !py-4 text-base`). Script slogan sizes vary from `text-xl` to `text-4xl`. The result feels uneven: oversized buttons, mismatched type hierarchy, and different layout rhythms per page.

## Decision

**Approach 1 — standardize on `about-hero` + `about-cta`.**

- Home keeps its carousel hero (different job).
- Every other content page uses the same dark hero shell and the same bottom CTA band.
- Buttons use only the shared `.btn` sizing; no padding/font overrides on CTAs.

## Shared page shell

### Hero (`about-hero about-hero--dark`)

Order:

1. Kicker (`about-hero__kicker`)
2. Title (`about-hero__title`)
3. Lede (`about-hero__lede`)
4. Optional meta chips (`about-hero__meta`) when useful

Rules:

- No watermark text
- No jump-pill navigation in the hero
- Soft (`about-hero--soft`) only if a page specifically needs a light hero; default is dark

### Bottom CTA (`about-cta`)

Structure:

- Title (`section-title !text-white`)
- One short supporting sentence
- Actions: max **2** buttons
  - Primary: `btn btn-accent`
  - Secondary (optional): `btn btn-outline` with white border treatment on dark

Rules:

- No `!px-*`, `!py-*`, or `text-base` overrides on CTA buttons
- Home “Join the Nasra Family” block becomes this same `about-cta` pattern

## Typography tokens

| Role | Class / token |
|------|----------------|
| Page H1 | `about-hero__title` only |
| Section H2 | `section-title` |
| Smaller heading | `title-sm` |
| Intro blurb | `lead` |
| Body copy | `body-text` |
| Script slogan (content) | `font-script text-2xl` + `text-accent` or `text-primary/70` in light sections |
| Script in home carousel only | may stay slightly larger (`text-xl` / `sm:text-2xl`) |

Base button size remains `.btn` (`px-6 py-3 text-sm`). Variants: `btn-primary`, `btn-accent`, `btn-outline`.

## Page migration map

| Page | Hero change | Bottom CTA |
|------|-------------|------------|
| About | Plain header → `about-hero--dark` | Add `about-cta` (e.g. History / Contact) |
| History | `page-stage` → `about-hero--dark`; drop jump pills | Keep/align `about-cta` |
| Faculty | Already `about-hero` | Keep/align `about-cta` |
| Facilities | Already `about-hero` | Keep/align `about-cta` |
| Board of Trustees | Already `about-hero` | Keep/align `about-cta` |
| Contact | Already `about-hero` | Align any terminal CTA to `about-cta` if present |
| Sports | `page-stage` → `about-hero--dark`; drop jump pills | Convert to `about-cta` |
| Careers | `page-stage` → `about-hero--dark`; drop jump pills | Convert to `about-cta` |
| Activities Calendar | `page-stage` → `about-hero--dark`; drop jump pills | Convert to `about-cta` |
| Home | Carousel unchanged | Ink CTA → `about-cta` + normal `btn` |

Body section content and meaning stay; only shell/type/CTA chrome is unified.

## CSS cleanup

- Stop using `page-stage*` markup on pages.
- Leave unused `page-stage` CSS in place initially; remove in a follow-up once no references remain.
- Do not introduce a third shell. `about-hero` / `about-cta` are the only inner-page shells.

## Out of scope

- Redesigning home carousel content or slide imagery
- New visual brand direction (colors/fonts stay)
- Rewriting page copy beyond what shell migration requires
- Deleting `page-stage` CSS in the first implementation pass (optional cleanup after)

## Verification

- Mobile and desktop: hero + bottom CTA match across sample pages (e.g. Faculty, History, Sports)
- Home bottom CTA button matches Faculty/History button size
- No `page-stage` heroes remain on History / Sports / Careers / Calendar
- No CTA button size overrides remain on home or elsewhere
- Script slogans in content sections use the shared `text-2xl` size

## Success criteria

Visitors moving between pages see the same hero rhythm, the same button scale, and the same closing CTA band. Text hierarchy no longer jumps page-to-page.
