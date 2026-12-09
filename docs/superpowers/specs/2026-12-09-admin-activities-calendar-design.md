# Admin Activities Calendar — design

**Date:** 2026-12-09  
**Status:** Approved for implementation  
**Public route:** `/campus-life/activities-calendar`  
**Admin route:** `/admin/calendar`

## Goal

Let admins create, edit, and delete academic-year activities from the admin panel. The public Activities Calendar reads the same MySQL data (no more hand-edited JSON as source of truth).

## Decisions (locked)

| Topic | Choice |
|--------|--------|
| Storage | **A** — MySQL `calendar_events` |
| Approach | **1** — Admin CRUD + public page reads DB |
| Categories | Fixed brand list in PHP helper (same IDs/colors as current JSON) |
| Date UI | Flatpickr pickers + Moment.js for display/format |
| Admin list UI | DataTables + Add/Edit modal (contacts/careers pattern) |
| Academic year | Field on each event; default `2026–2027` for seed and new rows |

## Schema

```sql
CREATE TABLE calendar_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  category VARCHAR(40) NOT NULL,
  campus VARCHAR(120) NOT NULL DEFAULT 'All campuses',
  blurb TEXT NULL,
  academic_year VARCHAR(20) NOT NULL DEFAULT '2026–2027',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY calendar_events_start_date_index (start_date),
  KEY calendar_events_category_index (category),
  KEY calendar_events_academic_year_index (academic_year)
);
```

Seed from `public/assets/data/activities-calendar-2026-27.json` events once.

## Admin module

- Sidebar nav item: **Activities Calendar** → `/admin/calendar`
- List: title, start–end, category, campus, actions (view/edit/delete)
- Filters (optional light): category, academic year
- Modal form fields: title, start date, end date (optional), category (Select2), campus, blurb, academic year
- CSRF on all mutating POSTs; JSON responses for modal AJAX like other admin modules where applicable
- Brand copy: **Nasra School** only (never ETNS)

## Public page

- `activities-calendar.php` loads events from DB for the active academic year
- Categories from PHP helper (not DB)
- Existing calendar UI/JS contract preserved: payload shape `{ academicYear, note, categories, events }` with event keys `id`, `title`, `date`, `endDate`, `category`, `campus`, `blurb`
- If DB empty, fall back to empty events (or graceful empty state) — do not silently re-read JSON after cutover (seed migration covers initial data)

## Out of scope

- Admin UI to edit category colors/labels
- Multi-year year toggle beyond filtering by `academic_year`
- FullCalendar drag-drop scheduling UI
- Per-campus separate calendars

## Success criteria

- Admin can add/edit/delete an event with Flatpickr dates
- Public calendar shows DB events with existing interactive browser
- Existing sample events available after seed
- Matches existing admin auth/CSRF/DataTables patterns
