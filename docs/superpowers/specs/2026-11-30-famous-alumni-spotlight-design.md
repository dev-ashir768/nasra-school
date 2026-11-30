# Famous Alumni Spotlight + Motion Polish

**Date:** 2026-11-30  
**Status:** Approved in conversation (Approach 1 — Spotlight stage)  
**Goal:** Add a prestige “Notable Nasrarians” section that impresses visitors with large featured profiles, replace the campus mosaic rotating logo with a quieter premium crest treatment, and tighten scroll/moment animations for a polished experience — without replacing the existing Voices of Nasra quote carousel.

## Context

The homepage already has campus life (with a continuously spinning center logo), a video block, Instagram, and a “Voices of Nasra” alumni testimonial carousel. Visitors get warmth from quotes, but not a clear “look who came from these halls” prestige moment. Official nasraschool.edu.pk lists notable Nasrarians (actors, athletes, judges, academics). The mosaic logo spin reads gimmicky rather than premium.

## Decisions locked

| Topic | Choice |
| --- | --- |
| Alumni content source | Official notable list (8 names + roles); photos optional with monogram fallback |
| Voices of Nasra | Keep as a separate section (quotes = warmth; spotlight = prestige) |
| Homepage placement | After Campus Life, before Video |
| Mosaic crest | Static logo + yellow accent ring that draws in once on scroll (no spin) |
| Layout approach | Spotlight stage: one large featured profile + thumb strip |

## Scope

**In scope**
- New Famous Alumni / Notable Nasrarians spotlight section on the homepage
- Data array + photo/monogram rendering for 8 notable alumni
- CSS/JS for spotlight auto-advance, thumbs, swipe, reduced-motion
- Replace `mosaicLogoSpin` with static crest + one-shot ring draw
- Light polish to shared scroll-reveal timing/easing language used by the new section

**Out of scope**
- Dedicated `/alumni` page or CMS
- Changing Voices of Nasra content or carousel behavior
- New JS animation libraries
- Page-transition overlays, cursor followers, continuous logo loops, heavy parallax

## Content

Eight featured alumni (from the official Notable Nasrarians list):

1. Humayun Saeed — Pakistani actor, producer; co-founder of a major production house  
2. Saife Hassan — Pakistani actor and producer  
3. Shakeel (Yusuf Kamal) — Acclaimed Pakistani actor (film & television)  
4. Wasim Bari — Former Pakistan cricket team wicket-keeper (1967–1984)  
5. Arif Khan — International table tennis champion  
6. Justice Mushir Alam — Judge of the Supreme Court of Pakistan; former Chief Justice of Sindh High Court  
7. Dr. Junaid Razzaq — Professor and Director of Telemedicine, Johns Hopkins (USA)  
8. Shahnaz Wazir Ali (S.I.) — President of SZABIST University; ETNS Trustee & Treasurer  

Each entry stores: `slug`, `name`, `role` (primary title line), `field` (short tag, e.g. Film · Cricket · Law).

**Photos:** Prefer `public/assets/images/alumni/{slug}.jpg` when the file exists. Otherwise render a branded monogram (initials on primary/accent) so the section never shows broken images. Dropping a real JPG into that path is enough to upgrade a card later.

**Copy (section chrome)**
- Eyebrow: `Notable Nasrarians`
- Title: `They Walked These Halls`
- One short supporting sentence about Nasra graduates making their mark across fields

## Section design — Spotlight stage

**Visual band:** Deep primary green (`#004D26` family), soft large watermark text `NASRARIANS`, thin yellow accent hairline. White/light text for hierarchy; accent yellow for active states.

**Layout**
- Centered header (eyebrow + title + lead)
- Featured stage: large portrait (or monogram), name in Montserrat display weight, role underneath, optional field tag
- Thumb strip (below on mobile; below or beside on desktop): circular portraits/monograms; active thumb has a yellow ring
- Controls: thumb strip is the primary pager (active yellow ring); prev / next arrows for stepping; no separate dot row. Pause auto-advance on hover/focus; touch swipe on the featured stage

**Behavior**
- Auto-advance about every 5 seconds
- Featured change: opacity crossfade + slight scale (≈0.96 → 1)
- Name/role: short slide-up on change
- Thumbs: stagger-in once when the section enters the viewport
- `prefers-reduced-motion`: no auto-advance animation loop required; show first (or current) profile fully; transitions instant or omitted

**Accessibility**
- Section labelled with `aria-labelledby`
- Featured region uses live polite updates or clear slide labelling
- Thumbs and prev/next are real buttons with accessible names
- Keyboard: left/right when focus is inside the spotlight

## Mosaic crest (Campus Life)

- Remove continuous `mosaicLogoSpin` on `.ss-mosaic__logo img`
- Keep the static crest image in the mosaic center gap
- Add a thin yellow SVG/CSS stroke ring that draws roughly 270° once when the mosaic scrolls into view, then holds
- Soft opacity fade-in of the crest on reveal
- Reduced motion: crest and ring appear fully drawn with no animation

## Site-wide motion polish

- Keep Lenis smooth scroll and existing `[data-animate]` IntersectionObserver reveals
- Align new alumni motions to the same ease-out curve family already used on hero/testimonials (`cubic-bezier(.16, 1, .3, 1)` or equivalent)
- Use existing `data-delay` staggers for thumb strip / section children
- Do not add decorative motion that competes with content; target a few intentional moments only (section reveal, featured swap, crest ring)

## Technical shape

| Piece | Where |
| --- | --- |
| Data + markup | `app/views/pages/home.php` — `$notableAlumni` array; section between Campus Life and Video; root attribute `data-alumni-spotlight` |
| Styles | `public/assets/css/app.css` — `.alumni-spotlight*` stage/thumbs/monogram; mosaic crest ring; delete/disable spin keyframes |
| Behavior | `public/assets/js/app.js` — spotlight controller; mosaic ring one-shot observer |
| Assets | `public/assets/images/alumni/{slug}.jpg` (optional per person) |

Reuse existing eyebrow / section-title / brand tokens. No new libraries. Photo helper should mirror existing `photo()` / `is_file` patterns used elsewhere on the homepage.

## Success criteria

- Visitors see a clear prestige alumni moment with large featured names after Campus Life
- Missing photos still look intentional (monograms), not broken
- Mosaic crest feels premium and calm (no continuous spin)
- Scroll/moment animations feel smooth and purposeful; reduced-motion users get a stable, readable page
- Voices of Nasra remains intact below later on the page

## Non-goals / follow-ups (explicitly later)

- Full alumni directory page with bios
- Pulling photos from the live nasraschool.edu.pk site automatically
- Merging spotlight and Voices into one module
