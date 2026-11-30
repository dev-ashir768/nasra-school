# Activities Calendar — Compact Interactive Browser

**Date:** 2026-11-30  
**Status:** Approved for implementation (approach 1)  
**Route:** `/campus-life/activities-calendar`  
**Page:** `app/views/pages/activities-calendar.php`

## Goal

Rebuild the Activities Calendar into a **single compact interactive browser** matching the reference UX (search, stream chips with counts, month pills, month grid with category dots, selected-day activity cards), restyled in **Nasra brand** (primary green `#004D26`, accent gold `#FFCC00`, Montserrat, existing page tokens). Expand sample 2026–27 JSON so the UI feels populated.

## Decisions locked

| Topic | Choice |
|--------|--------|
| Data | **A** — Expand sample Nasra events/categories (not official import yet) |
| Page layout | **A** — Compact reference layout; short/light header, no full-page hero stack |
| Approach | **1** — Full rebuild of page + calendar JS/CSS; drop multi-section agenda list |
| Brand | Nasra green/gold; **not** cream/navy/purple of the reference |

## Out of scope

- Official 2026–27 schedule import from school spreadsheets
- Multi-year year toggle (single academic year `2026–2027` for now)
- Backend CMS / admin editing
- Per-campus calendar tabs (campus remains a field on each event)
- Push/deploy to Hostinger

## Information architecture

One primary section (the browser), plus a slim note + Contact CTA.

```
[ Short header: title · year pill · 3 stats ]
[ Search + Show all / Clear ]
[ Stream chips with counts ]
[ Month pills Aug ’26 → Jul ’27 ]
[ Month grid (left) | Day activity cards (right) ]
[ Provisional-dates note ]
[ Contact CTA ]
```

Remove:

- Tall `page-stage` hero with jump nav
- Separate “At a glance” section above filters
- Full-year chronological agenda list section
- “Month by month” centered intro block above the shell

## UI sections

### 1. Header bar

- Title: **Annual Activity Calendar** (or keep “Activities Calendar” — prefer **Activities Calendar** for nav consistency)
- Year pill: `2026 – 2027` (static, brand green fill / gold edge)
- Stats (derived from JSON): **Activities** count, **Streams** (= categories) count, **Months** (= distinct `YYYY-MM` in events, or fixed 12 for academic year — use **distinct months with ≥1 event**, label “Months”)

### 2. Search + actions

- Text input: placeholder e.g. `Search activities, e.g. 'Sports Day' or 'Iqbal'`
- **Show All** — clears search + category filter (activeCat = all)
- **Clear** — clears search text only (or both search + selection; prefer: Clear = search text + resets day selection to none, keeps category)

### 3. Stream chips

- One chip per category from JSON + optional “All”
- Each chip shows **label + count** (events in that category, counting multi-day once)
- Chip color from `category.color`
- Active chip: filled / strong border; others outline
- Click toggles filter; re-renders grid dots + day list + search intersection

### 4. Month pills

- Academic year strip: Aug 2026 → Jul 2027 (12 months), even if some months have zero events
- Active month: primary green pill
- Click sets cursor month, clears day selection, re-renders grid
- Keep prev/next month arrows optional (recommended: keep for a11y)

### 5. Month grid (left)

- Mon-first week headers
- Day cells: date number + up to ~3–4 **category color dots** for events that day (unique categories; overflow “+N” if needed)
- Weekend cells: subtle muted background (green-tint, not beige cream)
- Selected day: primary green fill, white number
- Days outside month: muted; still selectable if they have events (or disable — prefer mute + allow if in academic year)
- Click day → select + populate right panel (even if 0 events → empty state)

### 6. Day activity list (right)

- Header: `N activities` + formatted date
- Empty: “No activities on this day.”
- Cards (interaction containers — allowed):
  - Left date block: day number + short month (`13` / `SEP`)
  - Title
  - Stream tag (colored)
  - Optional range line if `endDate` ≠ `date` (e.g. `9–15 Sep`)
  - Campus line
  - Blurb optional (one line / clamped)

When a **category or search** filter is active, cards and dots only show matching events. If the selected day has no matches after filter, show empty state but keep selection.

### 7. Note + CTA

- Existing provisional note from JSON `note`
- Short disclaimer: sample data for preview
- Contact CTA (existing pattern)

## Data model

Keep file: `public/assets/data/activities-calendar-2026-27.json`

```json
{
  "academicYear": "2026–2027",
  "note": "...",
  "categories": [
    { "id": "academic", "label": "Academic", "color": "#004D26" }
  ],
  "events": [
    {
      "id": "e01",
      "title": "...",
      "date": "2026-08-03",
      "endDate": null,
      "category": "academic",
      "campus": "All campuses",
      "blurb": "..."
    }
  ]
}
```

### Category expansion (streams)

Expand beyond the current 6 toward ~8–10 distinct Nasra-relevant streams, e.g.:

- Academic  
- Sports  
- Creative Arts  
- Community  
- Celebration / National Days  
- Holiday  
- Assemblies  
- Open Days / Admissions  
- Library / Literary *(optional)*  
- Green School / Environment *(optional)*

Colors: distinct but on-brand (greens, gold, charcoal, deep forest, warm amber) — avoid purple-primary UI chrome. Stream dot colors may use a wider accent set for scanability.

### Event expansion

Grow from ~27 to **~55–80** plausible sample events across Aug 2026–Jul 2027 so chips/counts/dots feel alive. Still clearly marked as provisional sample data.

## Behaviour (JS)

Rebuild `activitiesCalendar()` in `public/assets/js/app.js`:

1. Parse `#cal-data` JSON  
2. State: `activeCat`, `query`, `cursor` (month), `selectedKey` (YYYY-MM-DD)  
3. `visibleEvents()` = category ∩ search (title, blurb, campus, category label)  
4. Render: stats (optional live), chips+counts, month pills, grid+dots, day cards  
5. Default: first month with events (or Aug 2026); auto-select first day-with-events in that month on load  
6. Filters update dots/cards without full page reload  
7. Preserve keyboard: buttons focusable; selected day `aria-pressed` / `aria-selected`

## Visual / brand rules

- Background: white / soft green-tint surface — **not** cream `#F4F1EA`
- Chrome: primary green, accent gold underlines/focus, Montserrat
- Avoid: purple month pills, navy selected cells, generic Inter
- Cards only for day activity items (user interaction)
- Motion: subtle chip/selection transitions; 2–3 small intentional motions max (e.g. day panel fade, chip press)

## Files to change

| File | Change |
|------|--------|
| `app/views/pages/activities-calendar.php` | Compact markup rebuild |
| `public/assets/js/app.js` | Rewrite calendar module |
| `public/assets/css/app.css` | Replace/extend `.cal-*` calendar styles |
| `public/assets/data/activities-calendar-2026-27.json` | Expand categories + events |

No route/nav changes required (path already exists).

## Success criteria

- Page matches reference **interaction model** at a glance (search, chips+counts, pills, grid+dots, day cards)
- Looks like Nasra (green/gold), not the reference palette
- Filters + search correctly narrow dots and cards
- Mobile: stack search → chips → pills → grid → day list; usable without horizontal page overflow
- Sample data dense enough that Sep/Oct-like months show multiple dots
- No full-year agenda list; no tall cinematic hero

## Implementation notes

- Prefer progressive enhancement: PHP still embeds JSON; JS required for interactive browser (acceptable — current page already JS-driven for grid)
- Keep `id="cal-data"` payload pattern
- Reuse existing toast/notify only if needed (not required for calendar)
