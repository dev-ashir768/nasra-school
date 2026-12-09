# Board of Trustees Page — Design

**Date:** 2026-11-30  
**Route:** `/about/board-of-trustees`  
**Status:** Approved for planning  
**Content source:** https://nasraschool.edu.pk/about/trustees/  
**Layout choice:** C — Editorial Magazine  
**Portraits:** Option A — photo when available; branded monogram initials otherwise  

## Goal

Ship a premium, professional Board of Trustees page that matches Nasra’s existing brand system, uses live-site content, and feels editorial rather than dashboard-like. Nav already links here; the route and view do not exist yet.

## Scope

**In**
- New route and page view for `/about/board-of-trustees`
- Editorial hero + alternating trustee profiles + advisors band + short ETNS close
- Monogram fallbacks and ready image paths under `public/assets/images/trustees/`
- Sitemap inclusion via existing `$pages` map in `app/routes.php`
- Light fade-up motion consistent with other pages (`data-animate`)

**Out**
- Downloading or hosting remote trustee photos from the live WordPress site in this pass (paths prepared; user adds files later)
- Leadership / Faculty / History sibling pages
- CMS or admin editing of bios

## Page structure

1. **Hero** — Full-bleed deep primary green plane. Eyebrow: “Education Trust Nasra School”. Title: “Board of Trustees”. One supporting line: “Lifelong advocates of education”. No cards, stats, or secondary CTAs in the first viewport.
2. **Trustees** — Alternating portrait | bio rows (odd: portrait left; even: portrait right). Desktop two-column; mobile stacks portrait above bio.
3. **Advisors** — Softer surface band (`surface-soft`) with the same alternating pattern, visually quieter (smaller titles / muted role labels).
4. **Close** — Brief ETNS not-for-profit note + link back to `/about`.

## People & roles (content order)

### Board of Trustees
| Name | Role |
|------|------|
| Mr. Salim Raza | Chairman Board of Trustees |
| Mr. Amir S. Fancy | ETNS Managing Trustee |
| Ms. Shahnaz Wazir Ali (S.I.) | ETNS Trustee & Treasurer |
| Dr. Tahir Ali | ETNS Trustee |
| Ms. Aliya Iqbal Naqvi | ETNS Trustee (since 2012) |
| Ms. Saba Bilal Malik | ETNS Trustee |
| Mr. Asif Peer (S.I.) | ETNS Trustee |

### Advisors
| Name | Role |
|------|------|
| Mr. Towfiq Chinoy | Advisor Finance |
| Mr. Syed Nayab H. Shah | Advisor Academic Committee |

Bios: full copy from the live trustees page (cleaned for typos where obvious: e.g. “Nasra Wazir Ali”, spacing). Do not invent new biographical claims.

## Visual treatment

- **Brand:** Existing tokens — primary `#004D26`, accent `#FFCC00`, ink/muted/surface; fonts Montserrat (display) + Source Sans 3.
- **Hero:** Brand-first composition; title must not overpower the school/trust identity signal.
- **Portraits:** Fixed aspect (approx. 4:5). If `images/trustees/{slug}.{ext}` exists, show photo; else green monogram with gold or white initials (intentional design, not grey placeholder / not the generic `photo()` missing-file box).
- **Cards:** No card chrome on profiles (no shadow boxes). Hairline dividers or spacing between rows only.
- **Motion:** Staggered `data-animate="fade-up"` on profile rows (2–3 intentional motions max for the page including hero).

## Technical approach

| Piece | Detail |
|-------|--------|
| Route | Add to `$pages` in `app/routes.php`: `/about/board-of-trustees` → view `board-of-trustees`, title `Board of Trustees`, meta description summarizing ETNS board governance |
| View | `app/views/pages/board-of-trustees.php` |
| Data | Trustee/advisor arrays defined at top of the view (same pattern as `home.php` / `about.php`) — name, role, slug, bio paragraphs, optional image path |
| Images | Expect files at `public/assets/images/trustees/{slug}.jpg` (or `.webp`); ship empty folder or `.gitkeep` only |
| Nav | Already present in `header.php` — no change required |
| Helpers | Prefer a small inline monogram markup in the view (or a tiny local helper) when image missing; avoid using `photo()`’s “missing file” UI for this page |

## Success criteria

- `/about/board-of-trustees` renders with correct title and SEO meta
- All seven trustees and two advisors appear with accurate roles and bios
- Layout is editorial (alternating rows), responsive, and on-brand
- Missing photos show branded monograms, not broken images
- Desktop and mobile both readable; no hero clutter

## Non-goals / constraints

- Do not restyle global header/footer or invent a new color system
- Do not add interactive “expand bio” modals (full bios inline)
- Do not scrape or hotlink live WordPress media URLs
