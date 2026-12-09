# Admin Activities Calendar — Implementation Plan

> **For agentic workers:** Execute task-by-task. Checkboxes for tracking.

**Goal:** MySQL-backed academic activities with admin CRUD and public calendar reading from DB.

**Architecture:** Migration + seed → PHP categories helper → admin routes/views/JS (Flatpickr + Moment) → wire public page to DB.

**Tech Stack:** PHP/PDO, MySQL, jQuery, DataTables, Select2, Flatpickr, Moment.js

**Spec:** `docs/superpowers/specs/2026-12-09-admin-activities-calendar-design.md`

## Global Constraints

- Brand: Nasra School (never ETNS)
- Preserve public payload shape: `id, title, date, endDate, category, campus, blurb`
- CSRF on all mutating admin POSTs
- Follow contacts/careers admin patterns

---

### Task 1: Migration + seed + categories helper

- Create `database/migrations/002_calendar_events.sql`
- Create seed script or SQL inserts from JSON
- Create `app/data/calendar-categories.php` (fixed category list)
- Create `app/data/calendar-events.php` helpers to fetch/map rows for public payload

### Task 2: Admin CRUD routes + view

- Sidebar link + `/admin/calendar` list
- POST create/update/delete + GET one
- View with DataTables + modal form

### Task 3: Admin JS — Flatpickr + Moment + AJAX

- Wire modal, date pickers, save/delete

### Task 4: Public page reads DB

- Replace JSON load in `activities-calendar.php`

### Task 5: Smoke verify + commit
