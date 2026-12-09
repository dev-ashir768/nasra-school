# Unified page CTA — extend `about-cta`

**Date:** 2026-12-08  
**Status:** Approved — implementation plan ready  
**Decision:** Approach **C** (dark `about-cta` visual everywhere; optional contact slots) via implementation **1** (extend `about-cta` in place)

## Goal

Make every page bottom CTA look and behave the same: dark `about-cta` band, consistent layout, and responsive full-width buttons on small screens. Keep page-specific copy and button targets. Allow phone/email (and partners person block) inside the same shell where needed.

## Problem

- Most pages already use `about-cta` (dark `#111`, left accent strip, text + actions row from `md`).
- Partners and several Admissions subpages use near-duplicate green gradient bands (`partners-cta`, `adm-cta`, `adm-sched-cta`, `adm-fee-cta`, `adm-age-cta`).
- Mobile full-width button rules exist only on those green CTAs, not on `about-cta`.

## In scope

1. Extend `about-cta` CSS with optional elements and shared mobile button behavior.
2. Convert these bottom CTAs to `about-cta` markup (preserve copy, links, `id`/`aria` where present):
   - `partners.php` (`#partner-with-us`)
   - `admission-process.php`
   - `admission-schedule.php`
   - `fee-structure.php`
   - `age-criteria.php`
3. Remove obsolete `partners-cta` / `adm-*-cta` CSS after conversion.
4. Pages already on `about-cta` keep markup; they inherit the new responsive action rules (including `academic-stage.php` partial).

## Out of scope

- New shared PHP partial (`page-cta.php`) — deferred
- Changing CTA copy or destination URLs
- Hero / mid-page CTAs (e.g. alumni spotlight register link, hero button rows)
- Contact page itself (no bottom band needed for this pass)
- Enforcing a hard max of 2 buttons on pages that already ship 3 (fee/age) — leave button counts as-is

## Canonical markup

```html
<section class="about-cta" aria-labelledby="…"> <!-- aria optional -->
  <div class="container about-cta__inner" data-animate="fade-up">
    <div>
      <!-- optional --> <p class="eyebrow !text-accent">…</p>
      <h2 class="section-title !text-white">…</h2>
      <!-- optional --> <p class="about-cta__lede">…</p>
      <!-- or existing: <p class="mt-3 max-w-lg text-white/75">…</p> -->
      <!-- optional --> <p class="about-cta__detail"><a>…</a> · <a>…</a></p>
      <!-- optional partners -->
      <div class="about-cta__person">
        <p class="about-cta__name">…</p>
        <p class="about-cta__role">…</p>
        <p class="about-cta__detail">…</p>
      </div>
    </div>
    <div class="about-cta__actions">
      <a class="btn btn-accent">…</a>
      <a class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">…</a>
    </div>
  </div>
</section>
```

Partners keeps `id="partner-with-us"` and `scroll-margin` on that id (move rule off `.partners-cta` if needed).

## CSS additions (on `about-cta`)

| Element | Role |
|---------|------|
| `about-cta__lede` | Supporting paragraph (white/75, readable line-height) |
| `about-cta__detail` | Phone/email line; accent link color; `word-break` on small screens |
| `about-cta__person` | Contact person block wrapper |
| `about-cta__name` / `__role` | Name + role for partners |
| `@media (max-width: 639px)` on `__actions .btn` | `flex: 1 1 100%`; centered text |

Existing layout (`__inner` column → row at `768px`) stays. No new padding/font overrides on `.btn`.

Legacy classes (`partners-cta*`, `adm-cta*`, `adm-sched-cta*`, `adm-fee-cta*`, `adm-age-cta*`) deleted once markup no longer references them. Keep non-CTA rules for those pages (grids, timelines, etc.).

## Button / visual rules

- Primary: `btn btn-accent` (arrow icon allowed)
- Secondary: outline white treatment on dark (existing Tailwind-style utility classes already used sitewide)
- No `!px-*` / `!py-*` / `text-base` size overrides on CTA buttons
- Existing `about-cta` pages may keep `mt-3 max-w-lg text-white/75` for lede; new/converted pages may use `about-cta__lede` equivalently

## Brand

- User-facing copy continues to say **Nasra School** only (no ETNS wording).

## Acceptance checks

- [ ] Partners + four Admissions subpage bottom bands match dark `about-cta` look
- [ ] Optional phone/email (and partners person block) still render where they do today
- [ ] Mobile (&lt;640px): CTA buttons stack full-width on all `about-cta` pages
- [ ] Desktop (`md+`): text left / actions right on standard bands
- [ ] `#partner-with-us` scroll target still works
- [ ] No leftover unused `partners-cta` / `adm-*-cta` stylesheet blocks
- [ ] Spot-check a few existing `about-cta` pages (home, about, academics) for no visual regression beyond mobile button stacking
