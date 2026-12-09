# Academics editorial polish + site-wide elevation

Date: 2026-12-08  
Status: Approved for planning

## Goal

Make Nasra School academics sub-pages feel premium and human-designed (not AI-template), and replace cheap soft card shadows across the site with a quiet editorial elevation system.

## Decisions

| Topic | Choice |
|---|---|
| Scope | Academics pages **and** site-wide decorative card shadows |
| Shadow language | Soft but tight — 1px quiet border + subtle near-shadow |
| Academics direction | Sharper editorial — type, hairlines, flat surfaces; less decoration |
| Approach | Token-first CSS in `app.css`; keep existing markup |

## Elevation system

Add tokens (in `:root` / `app.css`):

| Token | Value / role |
|---|---|
| `--border-quiet` | `1px solid rgba(0, 51, 26, 0.10)` |
| `--elevation-0` | none — lists, rules, flat panels |
| `--elevation-1` | `0 1px 2px rgba(0, 0, 0, 0.04)` used with quiet border — default raised surface |
| `--elevation-2` | Slightly stronger near-shadow — rare real UI only (dropdowns / overlays) |

### Replace

Decorative soft green floaters of the form roughly:

`box-shadow: 0 16–30px … -24/-40px rgba(0, 51, 26, …)`

Use `--elevation-1` (or flat + `--border-quiet`) instead.

### Kill on decorative cards

Hover patterns that combine `translateY(-Npx)` with a large soft shadow. Prefer border darken or a hairline accent only.

### Leave alone

- Header scrolled shadow
- Form focus rings / Select2 chrome
- Intentional photo overlays that are not soft card glow
- Button states that are not “floating card” elevation

## Academics pages

Shared shell: `app/views/partials/academic-stage.php`  
Pages: Pre-Primary, Primary, Secondary, Higher Secondary  
Hub: `app/views/pages/academics.php`

CSS-led changes (no content rewrite, no new templates):

1. **Learning block** — remove radial yellow/green washes; flat `#F4F6F2` or white. Remove glass float (`backdrop-filter` + heavy shadow) on the copy panel. Solid white + quiet border + `--elevation-1`, or sit copy beside the photo with a hairline rule instead of a floating card.
2. **Portrait / story media** — clean frames; no soft multi-layer glow. Caption may keep left accent bar; drop blur if it reads as gimmick.
3. **Hero** — keep full-bleed photo + green scrim; reduce or remove oversized watermark so it does not read as AI decoration.
4. **Pillars / levels / stories** — keep numbered editorial lists; no card shells; no lift-on-hover.
5. **Hub `/academics`** — stage tiles remain image + border with `--elevation-1` if any soft shadow exists; AKU points stay flat border panels.

## Site-wide shadow pass

**In:** sports pillars / tournament blocks, history legacy & facts frames, calendar panels, partner/alumni-style tiles, giving/facilities raised panels, and any similar decorative floaters in `app.css`.

**Out of scope:** content rewrite, new page templates, color-system overhaul, non-academics layout redesign beyond elevation.

## Primary files

- `public/assets/css/app.css` — tokens + academics polish + shadow replacements
- `app/views/partials/styles.php` — only if Tailwind `shadow-sm` / `shadow-md` on decorative surfaces fights the new system
- Markup changes only if a glass/float pattern cannot be fixed in CSS alone (prefer CSS)

## Success criteria

1. Academics sub-pages read as sharp editorial, not soft SaaS/AI cards.
2. Decorative cards site-wide use quiet border + tight near-shadow (or flat).
3. No widespread hover-lift + large green shadow on non-interactive marketing tiles.
4. Forms, header, and real overlays still feel interactive and clear.
5. Brand name remains **Nasra School** in all user-facing copy (unchanged by this work).

## Non-goals

- Redesigning academic content or stage data
- Rebuilding section order or adding new sections
- Dark mode or new color palette
- Changing photography assets
