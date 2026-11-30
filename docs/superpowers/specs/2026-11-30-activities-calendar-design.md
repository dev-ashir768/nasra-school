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

- Title: **Activities Calendar** (matches nav)
- Year pill: `2026 – 2027` (static, brand green fill / gold edge)
- Stats (derived from JSON): **Activities** = event count; **Streams** = category count; **Months** = distinct `YYYY-MM` with ≥1 event

### 2. Search + actions

- Text input: placeholder `Search activities, e.g. 'Sports Day' or 'Iqbal'`
- **Show All** — clears search + sets category filter to all
- **Clear** — clears search text and clears day selection; keeps active category

### 3. Stream chips

- Chips for every category from JSON, plus an **All** chip
- Each category chip shows **label + count** (events in that category; multi-day events count once)
- Chip color from `category.color`
- Active chip: filled / strong border; others outline
- Click sets filter; re-renders grid dots + day list intersected with search

### 4. Month pills

- Fixed academic year strip: Aug 2026 → Jul 2027 (12 months), including empty months
- Active month: primary green pill
- Click sets cursor month, clears day selection, re-renders grid
- Include prev/next month arrow buttons for a11y

### 5. Month grid (left)

- Mon-first week headers
- Day cells: date number + up to 4 **category color dots** for events that day (unique categories; if more, show 3 dots + “+N”)
- Weekend cells: subtle muted green-tint background (not cream)
- Selected day: primary green fill, white number
- Outside-month cells: muted; clickable only when they have visible events
- Click day → select + populate right panel (0 matches → empty state)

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

Use exactly these **10** streams:

1. Academic  
2. Sports  
3. Creative Arts  
4. Community  
5. National Days  
6. Holiday  
7. Assemblies  
8. Open Days  
9. Library  
10. Green School  

Colors: distinct on-brand accents (greens, gold, charcoal, deep forest, warm amber, teal). UI chrome stays Nasra green/gold — no purple month pills or navy selected cells.

### Event expansion

Grow from ~27 to **~55–80** plausible sample events across Aug 2026–Jul 2027 so chips/counts/dots feel alive. Still clearly marked as provisional sample data.

## Behaviour (JS)

Rebuild `activitiesCalendar()` in `public/assets/js/app.js`:

1. Parse `#cal-data` JSON  
2. State: `activeCat`, `query`, `cursor` (month), `selectedKey` (YYYY-MM-DD)  
3. `visibleEvents()` = category ∩ search (title, blurb, campus, category label)  
4. Render: chips+counts, month pills, grid+dots, day cards (header stats stay PHP-rendered from full JSON)  
5. Default cursor: August 2026; on load auto-select the first day-with-visible-events in that month (else leave unselected)  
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
