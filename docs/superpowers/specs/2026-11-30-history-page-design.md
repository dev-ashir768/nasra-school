# History Page Design

**Date:** 2026-11-30  
**Status:** Approved in conversation (Approach 1 — Editorial chronicle)  
**Goal:** Build a premium `/about/history` page using official nasraschool.edu.pk/about/history/ content, structured as an editorial chronicle that feels professional and archival — not a generic template or wall of text.

## Context

The header and About page already link to `/about/history`, but no route or view exists. The live reference page covers school origins, founder Nasra Wazir Ali (S.I.), brother Zafrullah Khan Malik, former trustee Kaniz Wajid Khan, a campus growth timeline (1949–2007), and fun facts. The site brand is forest green `#004D26`, accent yellow `#FFCC00`, Montserrat + Source Sans 3 + Caveat, with recent copy preferring “Nasra School” over “ETNS / Education Trust Nasra School”.

## Decisions locked

| Topic | Choice |
| --- | --- |
| Content scope | Full reference: origin + founder + timeline + brother + Kaniz + fun facts |
| Naming | Prefer “Nasra School”; keep legal Trust Act / 1950 registration facts where needed |
| Imagery | Founder photo where available; monogram/initial panels for others (no broken/path placeholders) |
| Layout approach | Editorial chronicle (Approach 1) |

## Scope

**In scope**
- Register `/about/history` in `$pages` with title + meta description
- New `app/views/pages/history.php` with the section order below
- History-specific CSS in `app.css` (timeline, monogram, facts)
- Reuse existing `data-animate` scroll reveals; light timeline stagger
- Condensed official copy adapted to Nasra School naming

**Out of scope**
- CMS / admin editing
- Old site “click icon to view timeline” modal
- Downloading or scraping new images from the live site
- Rewriting About Us beyond its existing CTA (already links here)
- New JS animation libraries

## Page structure

1. **Page hero** — soft surface band; eyebrow `About · History`; title `Our History`; one lead (1949 beginnings → five campuses).
2. **Origin** — short opening on two rooms in the founder’s home, registration 1950 under the Trust Act of 1882, mission to serve underserved communities / bridge education and gender gaps.
3. **Founder** — portrait via `photo('home/founder.jpg', …)` + Nasra Wazir Ali (S.I.) biography (1922–2015): early life, education, marriage/travel, founding of the school in Feb 1949 on Bunder Road, growth through Depot Lines / Saddar era. One optional Caveat script line under the name.
4. **Timeline** — vertical year rail with entries:
   - 1949–1955 — School starts in Nasra Wazir Ali’s home (Bunder Road)
   - 1955–1957 — Rental property behind Empress Market
   - 1957 — First permanent campus, 55 Depot Lines, Saddar
   - 1963 — Secondary School building
   - 1980 — Pre-Primary building on Saddar campus
   - 1981 — Malir Campus (2nd)
   - 1992 — Korangi Campus (Kaniz Wajid Khan) and Super Highway Campus (4th)
   - 2007 — North Karachi Campus (5th)
5. **Legacy figures**
   - Zafrullah Khan Malik (1919–1992) — WWII veteran, Muslim League activist, older brother
   - Kaniz Wajid Khan (1920–2021) — pioneer social worker; former trustee; Chief Welfare Officer context from source
6. **Fun facts** — four items:
   - Founded as Froebel School (1949), renamed Nasra School in 1965
   - Neem tree at Saddar campus from 1957, planted by Malik Wazir Ali
   - Sitara-e-Imtiaz awarded to Nasra Wazir Ali, 23 March 2012
   - Sitara-e-Imtiaz awarded to Shahnaz Wazir Ali, 2015
7. **CTA** — deep green band linking to About and/or Guiding Principles

## Visual & motion

- Alternating white / `#FAFAF7` bands; deep green CTA band
- Yellow accent rules and year markers; no purple, no dense card grids, no floating badges
- Founder portrait large, editorial (homepage founder treatment OK)
- Timeline: vertical rail, Montserrat years, body copy beside markers
- Legacy: asymmetric split + monogram circle when no photo
- Fun facts: 2×2 editorial list with thin rules — not icon candy
- Motion: existing `data-animate` fades; timeline items stagger on enter; optional one-shot accent on founder header
- Honor `prefers-reduced-motion`

## Technical shape

| Piece | Where |
| --- | --- |
| Route + SEO | `app/routes.php` — `$pages['/about/history']` |
| View | `app/views/pages/history.php` — data arrays for timeline, figures, facts |
| Styles | `public/assets/css/app.css` — `.history-*` |
| JS | Prefer zero new JS; reuse `[data-animate]`. Optional tiny IO only if timeline accent needs it |
| Assets | Existing `home/founder.jpg` (and `founder-01` if useful); monograms for others |

Header already includes History under About Us. Sitemap picks up new `$pages` entries automatically.

## Success criteria

- `/about/history` renders with full legacy content, premium editorial layout
- Naming consistent with Nasra School branding
- No broken image placeholders; monograms look intentional
- Timeline readable on mobile
- Scroll motion calm; reduced-motion safe
- Nav and About CTA resolve to a real page (no 404)

## Non-goals / later

- Dedicated image set under `images/history/`
- Interactive zoomable archival gallery
- Separate pages per legacy figure
