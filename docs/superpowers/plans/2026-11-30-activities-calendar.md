# Activities Calendar Compact Browser Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild `/campus-life/activities-calendar` into a compact interactive browser (search, stream chips with counts, month pills, dotted month grid, day activity cards) using Nasra green/gold brand and expanded sample 2026–27 JSON.

**Architecture:** PHP page embeds calendar JSON in `#cal-data` and renders the compact shell + PHP stats. A single `activitiesCalendar()` IIFE in `app.js` owns filter/search/month/day state and paints chips, pills, grid dots, and day cards. Styles live under `.cal-*` in `app.css`, replacing the old glance/agenda/browser skin.

**Tech Stack:** PHP views, vanilla JS (existing `app.js`), CSS in `app.css`, JSON data file, Docker site at `http://127.0.0.1:8080`.

## Global Constraints

- Brand chrome: primary `#004D26`, accent `#FFCC00`, Montserrat — no cream `#F4F1EA`, no purple month pills, no navy selected cells
- Exactly 10 streams: Academic, Sports, Creative Arts, Community, National Days, Holiday, Assemblies, Open Days, Library, Green School
- ~55–80 sample events Aug 2026–Jul 2027; mark as provisional sample data
- Compact layout only — no tall `page-stage` hero, no full-year agenda list
- Keep route `/campus-life/activities-calendar` and `#cal-data` JSON embed pattern
- No Hostinger deploy / no CMS in this plan
- No automated unit-test suite in repo — verify with curl + browser checks

## File map

| File | Responsibility |
|------|----------------|
| `public/assets/data/activities-calendar-2026-27.json` | Categories + events source of truth |
| `app/views/pages/activities-calendar.php` | Compact shell markup + PHP stats + JSON embed |
| `public/assets/css/app.css` | Replace `/* ---------- Activities calendar ---------- */` block |
| `public/assets/js/app.js` | Replace `activitiesCalendar()` IIFE (~line 591–807) |

---

### Task 1: Expand sample calendar JSON

**Files:**
- Modify: `public/assets/data/activities-calendar-2026-27.json`

**Interfaces:**
- Consumes: existing event shape `{ id, title, date, endDate, category, campus, blurb }`
- Produces: 10 categories with distinct colors; 60 events spanning Aug 2026–Jul 2027; `academicYear`, `note`

- [ ] **Step 1: Replace the JSON file with expanded data**

Overwrite `public/assets/data/activities-calendar-2026-27.json` with:

```json
{
  "academicYear": "2026–2027",
  "note": "Dates are provisional and may shift. Islamic observances are subject to moon sighting.",
  "categories": [
    { "id": "academic", "label": "Academic", "color": "#004D26" },
    { "id": "sports", "label": "Sports", "color": "#0A6B3A" },
    { "id": "arts", "label": "Creative Arts", "color": "#E6B800" },
    { "id": "community", "label": "Community", "color": "#5C5C5C" },
    { "id": "national", "label": "National Days", "color": "#8B1E1E" },
    { "id": "holiday", "label": "Holiday", "color": "#00331A" },
    { "id": "assemblies", "label": "Assemblies", "color": "#1F6F5B" },
    { "id": "opendays", "label": "Open Days", "color": "#2F5D8C" },
    { "id": "library", "label": "Library", "color": "#8A5A2B" },
    { "id": "green", "label": "Green School", "color": "#3D8B37" }
  ],
  "events": [
    { "id": "e01", "title": "Academic Year Begins", "date": "2026-08-03", "endDate": null, "category": "academic", "campus": "All campuses", "blurb": "Welcome assemblies and orientation for new and returning students." },
    { "id": "e02", "title": "Parent Orientation — Pre-Primary", "date": "2026-08-08", "endDate": null, "category": "opendays", "campus": "All campuses", "blurb": "Meet teachers and learn classroom routines for the year ahead." },
    { "id": "e03", "title": "House Captain Elections", "date": "2026-08-11", "endDate": null, "category": "assemblies", "campus": "All campuses", "blurb": "Student leadership nominations and house voting." },
    { "id": "e04", "title": "Independence Day Assembly", "date": "2026-08-14", "endDate": null, "category": "national", "campus": "All campuses", "blurb": "Flag hoisting, student performances, and patriotic presentations." },
    { "id": "e05", "title": "Library Orientation Week", "date": "2026-08-17", "endDate": "2026-08-21", "category": "library", "campus": "All campuses", "blurb": "Borrowing rules, reading challenges, and catalogue tours." },
    { "id": "e06", "title": "Inter-House Football Trials", "date": "2026-08-22", "endDate": "2026-08-24", "category": "sports", "campus": "Saddar & Malir", "blurb": "House selection trials for the autumn football season." },
    { "id": "e07", "title": "Classroom Planting Drive", "date": "2026-08-28", "endDate": null, "category": "green", "campus": "All campuses", "blurb": "Seedling pots for each class — Green School kickoff." },
    { "id": "e08", "title": "Defence Day Commemoration", "date": "2026-09-06", "endDate": null, "category": "national", "campus": "All campuses", "blurb": "Special assembly honouring the armed forces." },
    { "id": "e09", "title": "Welcome Week — Parents Meet & Greet", "date": "2026-09-09", "endDate": "2026-09-15", "category": "opendays", "campus": "All campuses", "blurb": "Campus walks and teacher introductions for families." },
    { "id": "e10", "title": "Spelling Bee — Campus Heats", "date": "2026-09-12", "endDate": null, "category": "academic", "campus": "All campuses", "blurb": "Primary and middle school heats." },
    { "id": "e11", "title": "Morning Assembly — Values Theme", "date": "2026-09-13", "endDate": null, "category": "assemblies", "campus": "All campuses", "blurb": "Integrity and kindness presentations by houses." },
    { "id": "e12", "title": "Art Club Sketch Walk", "date": "2026-09-13", "endDate": null, "category": "arts", "campus": "Saddar", "blurb": "Outdoor sketching in the school courtyard." },
    { "id": "e13", "title": "Science Fair — Secondary", "date": "2026-09-18", "endDate": "2026-09-19", "category": "academic", "campus": "Saddar", "blurb": "Student projects, experiments, and guest judges." },
    { "id": "e14", "title": "Community Clean-Up Saturday", "date": "2026-09-20", "endDate": null, "category": "community", "campus": "Korangi", "blurb": "Neighbourhood litter pick with student volunteers." },
    { "id": "e15", "title": "Art Exhibition Opening", "date": "2026-09-25", "endDate": null, "category": "arts", "campus": "Korangi", "blurb": "Visual arts showcase from Primary through Higher Secondary." },
    { "id": "e16", "title": "Book Fair Preview", "date": "2026-09-28", "endDate": null, "category": "library", "campus": "Malir", "blurb": "Publishers’ stalls open for student browsing." },
    { "id": "e17", "title": "Teachers’ Day Assembly", "date": "2026-10-05", "endDate": null, "category": "assemblies", "campus": "All campuses", "blurb": "Student tributes and house performances." },
    { "id": "e18", "title": "Mid-Term Assessments", "date": "2026-10-12", "endDate": "2026-10-23", "category": "academic", "campus": "All campuses", "blurb": "Scheduled assessments — see campus notices for timetables." },
    { "id": "e19", "title": "Open Day for Prospective Families", "date": "2026-10-18", "endDate": null, "category": "opendays", "campus": "North Karachi", "blurb": "Tours, faculty meet-and-greet, admissions desk." },
    { "id": "e20", "title": "Inter-House Basketball", "date": "2026-10-24", "endDate": "2026-10-25", "category": "sports", "campus": "Super Highway", "blurb": "Knockout matches for middle and secondary." },
    { "id": "e21", "title": "Community Service Week", "date": "2026-10-26", "endDate": "2026-10-30", "category": "community", "campus": "All campuses", "blurb": "Campus drives and student-led outreach." },
    { "id": "e22", "title": "Recycling Challenge Launch", "date": "2026-10-29", "endDate": null, "category": "green", "campus": "All campuses", "blurb": "Class competitions for plastic reduction." },
    { "id": "e23", "title": "Iqbal Day Reflections", "date": "2026-11-09", "endDate": null, "category": "national", "campus": "All campuses", "blurb": "Poetry, speeches, and classroom discussions." },
    { "id": "e24", "title": "Drama Club Showcase", "date": "2026-11-14", "endDate": null, "category": "arts", "campus": "Saddar", "blurb": "One-act plays by secondary students." },
    { "id": "e25", "title": "Reading Marathon", "date": "2026-11-18", "endDate": "2026-11-20", "category": "library", "campus": "All campuses", "blurb": "Timed reading challenges with house points." },
    { "id": "e26", "title": "Parent–Teacher Conferences", "date": "2026-11-21", "endDate": "2026-11-22", "category": "academic", "campus": "All campuses", "blurb": "Book slots via campus offices." },
    { "id": "e27", "title": "Blood Donation Awareness Talk", "date": "2026-11-26", "endDate": null, "category": "community", "campus": "Malir", "blurb": "Guest speakers and student Q&A." },
    { "id": "e28", "title": "Winter Concert Rehearsals", "date": "2026-12-08", "endDate": "2026-12-12", "category": "arts", "campus": "Super Highway", "blurb": "Music and drama rehearsals for families’ evening." },
    { "id": "e29", "title": "Quaid Week Morning Assemblies", "date": "2026-12-15", "endDate": "2026-12-19", "category": "assemblies", "campus": "All campuses", "blurb": "Daily themes on Quaid’s life and values." },
    { "id": "e30", "title": "Winter Concert", "date": "2026-12-18", "endDate": null, "category": "arts", "campus": "Super Highway", "blurb": "Music and drama evening for families." },
    { "id": "e31", "title": "Quaid-e-Azam Day", "date": "2026-12-25", "endDate": null, "category": "holiday", "campus": "School closed", "blurb": "Public holiday — school closed." },
    { "id": "e32", "title": "Winter Break Begins", "date": "2026-12-26", "endDate": null, "category": "holiday", "campus": "All campuses", "blurb": "Classes resume after the new year — confirm with campus office." },
    { "id": "e33", "title": "Classes Resume", "date": "2027-01-05", "endDate": null, "category": "academic", "campus": "All campuses", "blurb": "Second term begins." },
    { "id": "e34", "title": "New Year Assembly", "date": "2027-01-06", "endDate": null, "category": "assemblies", "campus": "All campuses", "blurb": "Resolutions and house goals for the term." },
    { "id": "e35", "title": "Admissions Open Day", "date": "2027-01-10", "endDate": null, "category": "opendays", "campus": "All campuses", "blurb": "Prospectus desks and campus tours." },
    { "id": "e36", "title": "Table Tennis Tournament", "date": "2027-01-16", "endDate": "2027-01-18", "category": "sports", "campus": "Saddar", "blurb": "Wazir Ali Memorial Table Tennis — inter-school invitation." },
    { "id": "e37", "title": "Author Visit", "date": "2027-01-22", "endDate": null, "category": "library", "campus": "Korangi", "blurb": "Storytelling session and book signing." },
    { "id": "e38", "title": "Open Day for Prospective Families", "date": "2027-01-24", "endDate": null, "category": "opendays", "campus": "All campuses", "blurb": "Campus tours and admissions desk." },
    { "id": "e39", "title": "Compost Workshop", "date": "2027-01-29", "endDate": null, "category": "green", "campus": "North Karachi", "blurb": "Hands-on composting for Green Prefects." },
    { "id": "e40", "title": "Kashmir Solidarity Day", "date": "2027-02-05", "endDate": null, "category": "national", "campus": "All campuses", "blurb": "Special morning assembly and student presentations." },
    { "id": "e41", "title": "Literary Week", "date": "2027-02-09", "endDate": "2027-02-13", "category": "library", "campus": "North Karachi", "blurb": "Debates, storytelling, and book displays." },
    { "id": "e42", "title": "Ramadan Timings Begin", "date": "2027-02-18", "endDate": null, "category": "holiday", "campus": "All campuses", "blurb": "Adjusted school hours — details from each campus (provisional)." },
    { "id": "e43", "title": "Charity Collection Drive", "date": "2027-02-20", "endDate": "2027-02-25", "category": "community", "campus": "All campuses", "blurb": "Food and essentials for partner organisations." },
    { "id": "e44", "title": "Annual Sports Day", "date": "2027-02-27", "endDate": null, "category": "sports", "campus": "Malir", "blurb": "Track events, house competition, and family picnic atmosphere." },
    { "id": "e45", "title": "Eid-ul-Fitr Break", "date": "2027-03-10", "endDate": "2027-03-14", "category": "holiday", "campus": "School closed", "blurb": "Subject to moon sighting — watch campus notices." },
    { "id": "e46", "title": "Pakistan Day Rehearsals", "date": "2027-03-16", "endDate": "2027-03-20", "category": "assemblies", "campus": "All campuses", "blurb": "March-past and cultural programme preparations." },
    { "id": "e47", "title": "Spring Art Fair", "date": "2027-03-21", "endDate": null, "category": "arts", "campus": "Malir", "blurb": "Student stalls and live demos." },
    { "id": "e48", "title": "Pakistan Day", "date": "2027-03-23", "endDate": null, "category": "holiday", "campus": "School closed", "blurb": "Public holiday — school closed." },
    { "id": "e49", "title": "Career Guidance Talk", "date": "2027-03-28", "endDate": null, "category": "academic", "campus": "Saddar", "blurb": "Alumni panel for higher secondary students." },
    { "id": "e50", "title": "Sibling Open Morning", "date": "2027-04-03", "endDate": null, "category": "opendays", "campus": "All campuses", "blurb": "Trial classes for siblings of current students." },
    { "id": "e51", "title": "Cricket Inter-House Finals", "date": "2027-04-10", "endDate": "2027-04-11", "category": "sports", "campus": "Super Highway", "blurb": "Finals day with guest umpire." },
    { "id": "e52", "title": "Neighbourhood Literacy Camp", "date": "2027-04-17", "endDate": null, "category": "community", "campus": "Korangi", "blurb": "Student tutors support local primary readers." },
    { "id": "e53", "title": "Earth Day Plantation Drive", "date": "2027-04-22", "endDate": null, "category": "green", "campus": "All campuses", "blurb": "Tree planting and sustainability workshops." },
    { "id": "e54", "title": "Poetry Recitation Finals", "date": "2027-04-28", "endDate": null, "category": "library", "campus": "Saddar", "blurb": "Urdu and English finals with faculty judges." },
    { "id": "e55", "title": "Labour Day", "date": "2027-05-01", "endDate": null, "category": "holiday", "campus": "School closed", "blurb": "Public holiday — school closed." },
    { "id": "e56", "title": "Final Term Assessments", "date": "2027-05-10", "endDate": "2027-05-28", "category": "academic", "campus": "All campuses", "blurb": "Year-end assessments — schedules issued by campuses." },
    { "id": "e57", "title": "Staff Appreciation Breakfast", "date": "2027-05-15", "endDate": null, "category": "assemblies", "campus": "All campuses", "blurb": "Student-hosted thank-you morning." },
    { "id": "e58", "title": "Green Audit Presentations", "date": "2027-05-22", "endDate": null, "category": "green", "campus": "All campuses", "blurb": "Classes present energy and waste findings." },
    { "id": "e59", "title": "Graduation & Prize Day", "date": "2027-06-05", "endDate": null, "category": "assemblies", "campus": "Saddar", "blurb": "Awards and performances across grades." },
    { "id": "e60", "title": "Summer Break Begins", "date": "2027-06-12", "endDate": null, "category": "holiday", "campus": "All campuses", "blurb": "Have a restful summer — see you in the new academic year." }
  ]
}
```

- [ ] **Step 2: Validate JSON parses**

Run:

```powershell
php -r "$j=json_decode(file_get_contents('public/assets/data/activities-calendar-2026-27.json'), true); echo (is_array($j)?'OK':'FAIL').' cats='.count($j['categories']).' events='.count($j['events']);"
```

Expected: `OK cats=10 events=60`

- [ ] **Step 3: Commit**

```bash
git add public/assets/data/activities-calendar-2026-27.json
git commit -m "data: expand 2026-27 activities calendar sample to 10 streams"
```

---

### Task 2: Rebuild compact calendar page markup

**Files:**
- Modify: `app/views/pages/activities-calendar.php` (full rewrite)

**Interfaces:**
- Consumes: JSON categories/events for PHP stats and chip markup; embeds payload as `#cal-data`
- Produces: DOM hooks — `[data-cal-root]`, `[data-cal-search]`, `[data-cal-show-all]`, `[data-cal-clear]`, `[data-cal-filters]`, `[data-cal-cat]`, `[data-cal-count]`, `[data-cal-prev]`, `[data-cal-next]`, `[data-cal-month-label]`, `[data-cal-month-strip]`, `[data-cal-grid]`, `[data-cal-day-panel]`, `[data-cal-day-meta]`, `[data-cal-day-list]`

- [ ] **Step 1: Replace `activities-calendar.php` with compact shell**

Overwrite `app/views/pages/activities-calendar.php` with:

```php
<?php
$dataFile = PUBLIC_PATH . '/assets/data/activities-calendar-2026-27.json';
$calendar = is_file($dataFile)
    ? json_decode((string) file_get_contents($dataFile), true)
    : null;

if (!is_array($calendar)) {
    $calendar = [
        'academicYear' => '2026–2027',
        'note'         => 'Calendar data will appear here shortly.',
        'categories'   => [],
        'events'       => [],
    ];
}

$categories = $calendar['categories'] ?? [];
$events     = $calendar['events'] ?? [];
$yearLabel  = $calendar['academicYear'] ?? '2026–2027';
$note       = $calendar['note'] ?? '';

$monthKeys = [];
foreach ($events as $ev) {
    $key = substr((string) ($ev['date'] ?? ''), 0, 7);
    if ($key !== '') {
        $monthKeys[$key] = true;
    }
}

$stats = [
    ['count' => (string) count($events), 'label' => 'Activities'],
    ['count' => (string) count($categories), 'label' => 'Streams'],
    ['count' => (string) count($monthKeys), 'label' => 'Months'],
];

$catCounts = [];
foreach ($categories as $c) {
    $catCounts[$c['id']] = 0;
}
foreach ($events as $ev) {
    $cid = $ev['category'] ?? '';
    if (isset($catCounts[$cid])) {
        $catCounts[$cid]++;
    }
}

$payload = [
    'academicYear' => $yearLabel,
    'note'         => $note,
    'categories'   => $categories,
    'events'       => $events,
];
?>

<section class="cal-app" data-cal-root aria-labelledby="cal-app-title">
    <div class="container py-10 lg:py-14">
        <header class="cal-app__header" data-animate="fade-up">
            <div class="cal-app__heading">
                <p class="eyebrow">Campus Life</p>
                <h1 id="cal-app-title" class="cal-app__title">Activities Calendar</h1>
                <span class="cal-year-pill"><?= e($yearLabel) ?></span>
            </div>
            <ul class="cal-app__stats" aria-label="Calendar statistics">
                <?php foreach ($stats as $s): ?>
                    <li>
                        <span class="cal-app__stat-num"><?= e($s['count']) ?></span>
                        <span class="cal-app__stat-label"><?= e($s['label']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </header>

        <div class="cal-app__toolbar" data-animate="fade-up" data-delay="40">
            <label class="cal-search">
                <span class="sr-only">Search activities</span>
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    type="search"
                    data-cal-search
                    placeholder="Search activities, e.g. 'Sports Day' or 'Iqbal'"
                    autocomplete="off"
                >
            </label>
            <div class="cal-app__actions">
                <button type="button" class="cal-btn cal-btn--ghost" data-cal-show-all>Show All</button>
                <button type="button" class="cal-btn cal-btn--ghost" data-cal-clear>Clear</button>
            </div>
        </div>

        <div class="cal-filters" data-cal-filters data-animate="fade-up" data-delay="60" role="group" aria-label="Activity streams">
            <button type="button" class="cal-chip is-active" data-cal-cat="all" aria-pressed="true">
                All <span class="cal-chip__count" data-cal-count="all"><?= count($events) ?></span>
            </button>
            <?php foreach ($categories as $cat): ?>
                <button
                    type="button"
                    class="cal-chip"
                    data-cal-cat="<?= e($cat['id']) ?>"
                    aria-pressed="false"
                    style="--chip: <?= e($cat['color']) ?>"
                >
                    <?= e($cat['label']) ?>
                    <span class="cal-chip__count" data-cal-count="<?= e($cat['id']) ?>"><?= (int) ($catCounts[$cat['id']] ?? 0) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="cal-browser__toolbar cal-app__monthbar" data-animate="fade-up" data-delay="80">
            <button type="button" class="cal-nav-btn" data-cal-prev aria-label="Previous month">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </button>
            <h2 class="cal-browser__month" data-cal-month-label>August 2026</h2>
            <button type="button" class="cal-nav-btn" data-cal-next aria-label="Next month">
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="cal-month-strip" data-cal-month-strip role="tablist" aria-label="Academic year months"></div>

        <div class="cal-app__main" data-animate="fade-up" data-delay="100">
            <div class="cal-grid-wrap">
                <div class="cal-dow" aria-hidden="true">
                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
                <div class="cal-grid" data-cal-grid role="grid" aria-labelledby="cal-app-title"></div>
                <ul class="cal-legend" data-cal-legend aria-label="Stream legend"></ul>
            </div>

            <aside class="cal-day-panel" data-cal-day-panel>
                <p class="cal-day-panel__meta" data-cal-day-meta>Select a day</p>
                <ul class="cal-day-panel__list" data-cal-day-list></ul>
            </aside>
        </div>
    </div>
</section>

<section class="cal-note bg-surface-soft py-12 lg:py-16">
    <div class="container max-w-3xl" data-animate="fade-up">
        <p class="eyebrow">Please note</p>
        <p class="body-text mt-4"><?= e($note) ?></p>
        <p class="mt-3 text-sm text-muted">This calendar uses sample data for layout preview and will be replaced with the official 2026–27 schedule.</p>
    </div>
</section>

<section class="relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about dates?</h2>
            <p class="mt-3 max-w-lg text-white/75">Campus offices can confirm timings, venues and any last-minute changes.</p>
        </div>
        <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<script type="application/json" id="cal-data"><?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
```

- [ ] **Step 2: Verify page renders hooks**

Run:

```powershell
curl.exe -sS -m 15 "http://127.0.0.1:8080/campus-life/activities-calendar" | Select-String -Pattern "data-cal-search|data-cal-day-list|cal-app__title|page-stage--calendar|cal-agenda"
```

Expected: matches for `data-cal-search`, `data-cal-day-list`, `cal-app__title`. **No** matches for `page-stage--calendar` or `cal-agenda`.

- [ ] **Step 3: Commit**

```bash
git add app/views/pages/activities-calendar.php
git commit -m "feat: rebuild activities calendar page as compact browser shell"
```

---

### Task 3: Replace calendar CSS for compact Nasra UI

**Files:**
- Modify: `public/assets/css/app.css` — replace block starting at `/* ---------- Activities calendar ---------- */` through the end of the old `.cal-agenda*` / `.cal-note*` calendar rules (stop before the next major section comment)

**Interfaces:**
- Consumes: markup classes from Task 2 (`cal-app`, `cal-chip`, `cal-cell`, `cal-day-card`, etc.)
- Produces: styled compact browser; green selected day; gold accents; category dots via `.cal-cell__dots span`

- [ ] **Step 1: Delete the old calendar CSS block**

In `public/assets/css/app.css`, remove everything from `/* ---------- Activities calendar ---------- */` up to (but not including) the next `/* ----------` section comment after the calendar styles (currently contact/forms may follow — keep non-calendar sections intact).

- [ ] **Step 2: Insert the new calendar CSS**

Paste this replacement block at the same location:

```css
/* ---------- Activities calendar ---------- */
.cal-app {
    position: relative;
    background:
        radial-gradient(ellipse 50% 40% at 100% 0%, rgba(255, 204, 0, 0.1), transparent 55%),
        radial-gradient(ellipse 45% 35% at 0% 20%, rgba(0, 77, 38, 0.06), transparent 50%),
        #fff;
}
.cal-app__header {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
@media (min-width: 900px) {
    .cal-app__header {
        flex-direction: row;
        align-items: flex-end;
        justify-content: space-between;
    }
}
.cal-app__title {
    margin: 0.35rem 0 0.75rem;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 900;
    font-size: clamp(1.85rem, 4vw, 2.75rem);
    letter-spacing: -0.04em;
    line-height: 1.05;
    color: #004D26;
}
.cal-year-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    background: #004D26;
    color: #fff;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    box-shadow: 0 0 0 2px rgba(255, 204, 0, 0.55);
}
.cal-app__stats {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.cal-app__stats li {
    min-width: 6.5rem;
    padding: 0.85rem 1rem;
    border-radius: 1rem;
    background: #fff;
    border: 1px solid rgba(0, 77, 38, 0.1);
    box-shadow: 0 14px 30px -24px rgba(0, 51, 26, 0.45);
}
.cal-app__stat-num {
    display: block;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 900;
    font-size: 1.65rem;
    letter-spacing: -0.03em;
    color: #004D26;
    line-height: 1;
}
.cal-app__stat-label {
    display: block;
    margin-top: 0.35rem;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #5C5C5C;
}
.cal-app__toolbar {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1.75rem;
}
@media (min-width: 768px) {
    .cal-app__toolbar {
        flex-direction: row;
        align-items: center;
    }
}
.cal-search {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.7rem 1rem;
    border-radius: 0.9rem;
    border: 1px solid rgba(0, 77, 38, 0.16);
    background: #fff;
}
.cal-search i { color: #004D26; opacity: 0.7; }
.cal-search input {
    flex: 1;
    border: 0;
    outline: none;
    background: transparent;
    font-size: 0.95rem;
    color: #111;
}
.cal-app__actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.cal-btn {
    appearance: none;
    border: 1px solid rgba(0, 77, 38, 0.18);
    background: #fff;
    color: #00331A;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.65rem 1rem;
    border-radius: 0.75rem;
    cursor: pointer;
    transition: background .2s var(--ease-out), border-color .2s, transform .2s;
}
.cal-btn:hover { border-color: #004D26; transform: translateY(-1px); }
.cal-btn--ghost { background: #fff; }

.cal-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 1.15rem;
}
.cal-chip {
    appearance: none;
    border: 1px solid rgba(0, 77, 38, 0.18);
    background: #fff;
    color: #00331A;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    padding: 0.45rem 0.7rem 0.45rem 0.85rem;
    border-radius: 999px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    transition: background .25s var(--ease-out), border-color .25s, color .25s, transform .25s;
}
.cal-chip:hover { border-color: #004D26; transform: translateY(-1px); }
.cal-chip.is-active {
    background: #004D26;
    border-color: #004D26;
    color: #fff;
}
.cal-chip[data-cal-cat]:not([data-cal-cat="all"]).is-active {
    background: var(--chip, #004D26);
    border-color: var(--chip, #004D26);
    color: #fff;
}
.cal-chip__count {
    display: inline-grid;
    place-items: center;
    min-width: 1.35rem;
    height: 1.35rem;
    padding: 0 0.35rem;
    border-radius: 999px;
    background: rgba(0, 77, 38, 0.1);
    font-size: 0.68rem;
    font-weight: 800;
}
.cal-chip.is-active .cal-chip__count {
    background: rgba(255, 255, 255, 0.22);
    color: inherit;
}
.cal-chip[data-cal-cat]:not([data-cal-cat="all"]) .cal-chip__count {
    background: color-mix(in srgb, var(--chip, #004D26) 18%, white);
    color: #00331A;
}
.cal-chip[data-cal-cat]:not([data-cal-cat="all"]).is-active .cal-chip__count {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

.cal-app__monthbar {
    margin-top: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.cal-browser__month {
    margin: 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: clamp(1.15rem, 3vw, 1.5rem);
    letter-spacing: -0.02em;
    color: #004D26;
    text-align: center;
}
.cal-nav-btn {
    width: 2.75rem;
    height: 2.75rem;
    display: grid;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: rgba(0, 77, 38, 0.08);
    color: #004D26;
    cursor: pointer;
    transition: background .2s, color .2s, transform .2s;
}
.cal-nav-btn:hover {
    background: #FFCC00;
    color: #00331A;
    transform: translateY(-1px);
}
.cal-month-strip {
    display: flex;
    gap: 0.45rem;
    overflow-x: auto;
    padding: 0.85rem 0 0.25rem;
    scrollbar-width: thin;
}
.cal-month-strip button {
    flex: 0 0 auto;
    border: 0;
    background: rgba(0, 77, 38, 0.06);
    padding: 0.45rem 0.85rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #5C5C5C;
    cursor: pointer;
    transition: background .2s, color .2s, transform .2s;
}
.cal-month-strip button.is-active {
    background: #004D26;
    color: #fff;
    box-shadow: 0 0 0 2px rgba(255, 204, 0, 0.45);
}
.cal-month-strip button:hover { transform: translateY(-1px); }

.cal-app__main {
    display: grid;
    gap: 1.25rem;
    margin-top: 1.15rem;
}
@media (min-width: 960px) {
    .cal-app__main {
        grid-template-columns: minmax(0, 1.15fr) minmax(18rem, 0.85fr);
        align-items: start;
        gap: 1.5rem;
    }
}
.cal-grid-wrap {
    background: #fff;
    border: 1px solid rgba(0, 77, 38, 0.1);
    border-radius: 1.25rem;
    padding: 1rem;
    box-shadow: 0 22px 48px -36px rgba(0, 51, 26, 0.45);
}
@media (min-width: 768px) {
    .cal-grid-wrap { padding: 1.25rem 1.35rem 1.35rem; }
}
.cal-dow {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 0.35rem;
    text-align: center;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #5C5C5C;
}
.cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 0.35rem;
    margin-top: 0.5rem;
}
.cal-cell {
    aspect-ratio: 1;
    border: 0;
    border-radius: 0.85rem;
    background: #F3F6F3;
    color: #111;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.2rem;
    padding: 0.2rem;
    transition: background .25s var(--ease-out), color .25s, transform .25s, box-shadow .25s;
}
.cal-cell.is-weekend { background: rgba(0, 77, 38, 0.05); }
.cal-cell.is-muted { color: #b0b0b0; background: transparent; cursor: default; }
.cal-cell.is-muted.has-event { cursor: pointer; }
.cal-cell__num { line-height: 1; }
.cal-cell__dots {
    display: flex;
    gap: 0.15rem;
    align-items: center;
    min-height: 0.4rem;
}
.cal-cell__dots span {
    width: 0.35rem;
    height: 0.35rem;
    border-radius: 999px;
    background: var(--dot, #FFCC00);
}
.cal-cell__more {
    font-size: 0.55rem;
    font-weight: 800;
    color: #004D26;
}
.cal-cell.is-selected {
    background: #004D26;
    color: #fff;
    box-shadow: 0 10px 22px -12px rgba(0, 51, 26, 0.7);
}
.cal-cell.is-selected .cal-cell__more { color: #FFCC00; }
.cal-cell.has-event:hover { transform: translateY(-2px); }

.cal-legend {
    list-style: none;
    margin: 1rem 0 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem 0.9rem;
}
.cal-legend li {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.72rem;
    font-weight: 600;
    color: #5C5C5C;
}
.cal-legend i {
    width: 0.45rem;
    height: 0.45rem;
    border-radius: 999px;
    background: var(--dot, #004D26);
}

.cal-day-panel {
    background: #fff;
    border: 1px solid rgba(0, 77, 38, 0.1);
    border-radius: 1.25rem;
    padding: 1.15rem 1.15rem 1.25rem;
    box-shadow: 0 22px 48px -36px rgba(0, 51, 26, 0.45);
    min-height: 16rem;
    animation: calPanelIn .35s var(--ease-out);
}
@keyframes calPanelIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}
.cal-day-panel__meta {
    margin: 0 0 0.85rem;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #5C5C5C;
}
.cal-day-panel__list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 0.75rem;
}
.cal-day-card {
    display: grid;
    grid-template-columns: 3.25rem 1fr;
    gap: 0.85rem;
    padding: 0.85rem;
    border-radius: 1rem;
    border: 1px solid rgba(0, 77, 38, 0.1);
    background: #fff;
    transition: transform .25s var(--ease-out), box-shadow .25s;
}
.cal-day-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 28px -22px rgba(0, 51, 26, 0.45);
}
.cal-day-card__date {
    display: grid;
    place-content: center;
    text-align: center;
    border-radius: 0.75rem;
    background: rgba(0, 77, 38, 0.08);
    color: #004D26;
    padding: 0.35rem 0.2rem;
}
.cal-day-card__day {
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 900;
    font-size: 1.25rem;
    line-height: 1;
}
.cal-day-card__mon {
    margin-top: 0.2rem;
    font-size: 0.62rem;
    font-weight: 800;
    letter-spacing: 0.12em;
}
.cal-day-card__title {
    margin: 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: 0.98rem;
    letter-spacing: -0.015em;
    color: #00331A;
    line-height: 1.3;
}
.cal-day-card__tag {
    display: inline-flex;
    margin-top: 0.4rem;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.68rem;
    font-weight: 700;
    background: color-mix(in srgb, var(--chip, #004D26) 16%, white);
    color: #00331A;
}
.cal-day-card__range,
.cal-day-card__campus,
.cal-day-card__blurb {
    margin: 0.35rem 0 0;
    font-size: 0.82rem;
    color: #5C5C5C;
    line-height: 1.45;
}
.cal-day-card__blurb {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.cal-day-empty {
    margin: 0;
    padding: 1.5rem 0.5rem;
    text-align: center;
    color: #5C5C5C;
    font-size: 0.95rem;
}

.cal-note {
    position: relative;
    background:
        radial-gradient(ellipse 40% 50% at 0% 0%, rgba(0, 77, 38, 0.06), transparent 55%),
        #F7FAF7;
}
```

- [ ] **Step 3: Confirm CSS served**

Run:

```powershell
curl.exe -sS -m 10 "http://127.0.0.1:8080/assets/css/app.css" | Select-String -Pattern "cal-app__main|cal-day-card|cal-agenda__item|page-stage--calendar" | Select-Object -First 20
```

Expected: `cal-app__main` and `cal-day-card` present; `cal-agenda__item` absent.

- [ ] **Step 4: Commit**

```bash
git add public/assets/css/app.css
git commit -m "style: restyle activities calendar as compact Nasra browser"
```

---

### Task 4: Rewrite `activitiesCalendar()` JS module

**Files:**
- Modify: `public/assets/js/app.js` — replace the IIFE starting at `// ---------- Activities calendar ----------` through its closing `})();` before the Contact campus switcher block

**Interfaces:**
- Consumes: `#cal-data`, DOM hooks from Task 2
- Produces: interactive filter/search/month/day behaviour per spec

- [ ] **Step 1: Replace the calendar IIFE**

Replace the entire `activitiesCalendar` IIFE with:

```javascript
    // ---------- Activities calendar ----------
    (function activitiesCalendar() {
        const dataEl = document.getElementById('cal-data');
        const root = document.querySelector('[data-cal-root]');
        if (!dataEl || !root) return;

        let data;
        try { data = JSON.parse(dataEl.textContent); } catch (err) { return; }

        const events = Array.isArray(data.events) ? data.events.slice() : [];
        const categories = {};
        const categoryList = Array.isArray(data.categories) ? data.categories : [];
        categoryList.forEach(function (c) { categories[c.id] = c; });

        const monthLabel = root.querySelector('[data-cal-month-label]');
        const grid = root.querySelector('[data-cal-grid]');
        const strip = root.querySelector('[data-cal-month-strip]');
        const dayPanel = root.querySelector('[data-cal-day-panel]');
        const dayMeta = root.querySelector('[data-cal-day-meta]');
        const dayList = root.querySelector('[data-cal-day-list]');
        const legend = root.querySelector('[data-cal-legend]');
        const searchInput = root.querySelector('[data-cal-search]');

        let activeCat = 'all';
        let query = '';
        let cursor = new Date(2026, 7, 1); // Aug 2026
        let selectedKey = null;

        function pad(n) { return String(n).padStart(2, '0'); }
        function ymd(d) {
            return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
        }
        function parseYmd(s) {
            const p = String(s).split('-');
            return new Date(+p[0], +p[1] - 1, +p[2]);
        }
        function eventOnDay(ev, key) {
            const start = ev.date;
            const end = ev.endDate || ev.date;
            return start <= key && key <= end;
        }
        function matchesQuery(ev) {
            if (!query) return true;
            const cat = categories[ev.category];
            const hay = [
                ev.title || '',
                ev.blurb || '',
                ev.campus || '',
                cat ? cat.label : ''
            ].join(' ').toLowerCase();
            return hay.indexOf(query) !== -1;
        }
        function visibleEvents() {
            return events.filter(function (ev) {
                const catOk = activeCat === 'all' || ev.category === activeCat;
                return catOk && matchesQuery(ev);
            });
        }

        function buildLegend() {
            if (!legend) return;
            legend.innerHTML = '';
            categoryList.forEach(function (c) {
                const li = document.createElement('li');
                li.innerHTML = '<i aria-hidden="true"></i><span></span>';
                li.querySelector('i').style.setProperty('--dot', c.color);
                li.querySelector('i').style.background = c.color;
                li.querySelector('span').textContent = c.label;
                legend.appendChild(li);
            });
        }

        function buildStrip() {
            if (!strip) return;
            strip.innerHTML = '';
            for (let i = 0; i < 12; i++) {
                const d = new Date(2026, 7 + i, 1); // Aug 2026 .. Jul 2027
                const ym = d.getFullYear() + '-' + pad(d.getMonth() + 1);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'tab');
                btn.textContent = d.toLocaleString('en-GB', { month: 'short', year: '2-digit' });
                btn.dataset.ym = ym;
                btn.addEventListener('click', function () {
                    cursor = new Date(d.getFullYear(), d.getMonth(), 1);
                    selectedKey = null;
                    render();
                    autoSelectFirstInMonth();
                });
                strip.appendChild(btn);
            }
        }

        function updateChipCounts() {
            const base = query
                ? events.filter(matchesQuery)
                : events;
            const allBtn = root.querySelector('[data-cal-count="all"]');
            if (allBtn) allBtn.textContent = String(base.length);
            categoryList.forEach(function (c) {
                const el = root.querySelector('[data-cal-count="' + c.id + '"]');
                if (!el) return;
                const n = base.filter(function (ev) { return ev.category === c.id; }).length;
                el.textContent = String(n);
            });
        }

        function renderGrid() {
            if (!grid || !monthLabel) return;
            const y = cursor.getFullYear();
            const m = cursor.getMonth();
            monthLabel.textContent = cursor.toLocaleString('en-GB', { month: 'long', year: 'numeric' });

            if (strip) {
                const ym = y + '-' + pad(m + 1);
                strip.querySelectorAll('button').forEach(function (b) {
                    const on = b.dataset.ym === ym;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
            }

            const first = new Date(y, m, 1);
            let startDow = first.getDay();
            startDow = startDow === 0 ? 6 : startDow - 1;
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            const prevDays = new Date(y, m, 0).getDate();
            const vis = visibleEvents();

            grid.innerHTML = '';
            for (let i = 0; i < 42; i++) {
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-cell';
                let dayNum, cellDate, muted = false;

                if (i < startDow) {
                    dayNum = prevDays - startDow + i + 1;
                    cellDate = new Date(y, m - 1, dayNum);
                    muted = true;
                } else if (i >= startDow + daysInMonth) {
                    dayNum = i - startDow - daysInMonth + 1;
                    cellDate = new Date(y, m + 1, dayNum);
                    muted = true;
                } else {
                    dayNum = i - startDow + 1;
                    cellDate = new Date(y, m, dayNum);
                }

                const key = ymd(cellDate);
                const dow = cellDate.getDay();
                if (dow === 0 || dow === 6) cell.classList.add('is-weekend');
                if (muted) cell.classList.add('is-muted');

                const hits = vis.filter(function (ev) { return eventOnDay(ev, key); });
                const num = document.createElement('span');
                num.className = 'cal-cell__num';
                num.textContent = String(dayNum);
                cell.appendChild(num);

                if (hits.length) {
                    cell.classList.add('has-event');
                    const dotsWrap = document.createElement('span');
                    dotsWrap.className = 'cal-cell__dots';
                    const uniq = [];
                    hits.forEach(function (ev) {
                        if (uniq.indexOf(ev.category) === -1) uniq.push(ev.category);
                    });
                    const show = uniq.slice(0, uniq.length > 4 ? 3 : 4);
                    show.forEach(function (cid) {
                        const dot = document.createElement('span');
                        const cat = categories[cid];
                        if (cat) dot.style.setProperty('--dot', cat.color);
                        if (cat) dot.style.background = cat.color;
                        dotsWrap.appendChild(dot);
                    });
                    cell.appendChild(dotsWrap);
                    if (uniq.length > 4) {
                        const more = document.createElement('span');
                        more.className = 'cal-cell__more';
                        more.textContent = '+' + (uniq.length - 3);
                        cell.appendChild(more);
                    }
                    cell.setAttribute('aria-label', dayNum + ', ' + hits.length + ' activities');
                }

                const clickable = !muted || hits.length > 0;
                if (!clickable) {
                    cell.disabled = true;
                } else {
                    cell.addEventListener('click', function () {
                        selectedKey = key;
                        render();
                    });
                }
                if (selectedKey === key) {
                    cell.classList.add('is-selected');
                    cell.setAttribute('aria-selected', 'true');
                }
                grid.appendChild(cell);
            }
        }

        function showDay(key) {
            if (!dayPanel || !dayMeta || !dayList) return;
            const hits = visibleEvents().filter(function (ev) { return eventOnDay(ev, key); });
            const d = parseYmd(key);
            const dateLabel = d.toLocaleString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            dayMeta.textContent = hits.length
                ? (hits.length + ' activit' + (hits.length === 1 ? 'y' : 'ies') + ' · ' + dateLabel)
                : dateLabel;
            dayList.innerHTML = '';

            if (!hits.length) {
                const empty = document.createElement('p');
                empty.className = 'cal-day-empty';
                empty.textContent = 'No activities on this day.';
                dayList.appendChild(empty);
                return;
            }

            hits.forEach(function (ev) {
                const cat = categories[ev.category];
                const start = parseYmd(ev.date);
                const li = document.createElement('li');
                li.className = 'cal-day-card';
                if (cat) li.style.setProperty('--chip', cat.color);

                const dateBox = document.createElement('div');
                dateBox.className = 'cal-day-card__date';
                dateBox.innerHTML = '<div class="cal-day-card__day"></div><div class="cal-day-card__mon"></div>';
                dateBox.querySelector('.cal-day-card__day').textContent = String(start.getDate());
                dateBox.querySelector('.cal-day-card__mon').textContent = start
                    .toLocaleString('en-GB', { month: 'short' })
                    .toUpperCase();

                const body = document.createElement('div');
                const title = document.createElement('h3');
                title.className = 'cal-day-card__title';
                title.textContent = ev.title || '';
                body.appendChild(title);

                if (cat) {
                    const tag = document.createElement('span');
                    tag.className = 'cal-day-card__tag';
                    tag.textContent = cat.label;
                    body.appendChild(tag);
                }

                if (ev.endDate && ev.endDate !== ev.date) {
                    const range = document.createElement('p');
                    range.className = 'cal-day-card__range';
                    const end = parseYmd(ev.endDate);
                    range.textContent = start.getDate() + '–' + end.getDate() + ' ' +
                        start.toLocaleString('en-GB', { month: 'short' });
                    body.appendChild(range);
                }

                if (ev.campus) {
                    const campus = document.createElement('p');
                    campus.className = 'cal-day-card__campus';
                    campus.textContent = ev.campus;
                    body.appendChild(campus);
                }

                if (ev.blurb) {
                    const blurb = document.createElement('p');
                    blurb.className = 'cal-day-card__blurb';
                    blurb.textContent = ev.blurb;
                    body.appendChild(blurb);
                }

                li.appendChild(dateBox);
                li.appendChild(body);
                dayList.appendChild(li);
            });
        }

        function autoSelectFirstInMonth() {
            const y = cursor.getFullYear();
            const m = cursor.getMonth();
            const vis = visibleEvents();
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            for (let day = 1; day <= daysInMonth; day++) {
                const key = y + '-' + pad(m + 1) + '-' + pad(day);
                if (vis.some(function (ev) { return eventOnDay(ev, key); })) {
                    selectedKey = key;
                    return;
                }
            }
            selectedKey = null;
        }

        function render() {
            updateChipCounts();
            renderGrid();
            if (selectedKey) showDay(selectedKey);
            else if (dayMeta && dayList) {
                dayMeta.textContent = 'Select a day';
                dayList.innerHTML = '<p class="cal-day-empty">Choose a date on the calendar to see activities.</p>';
            }
        }

        function setActiveChip(id) {
            activeCat = id || 'all';
            root.querySelectorAll('[data-cal-cat]').forEach(function (b) {
                const on = (b.getAttribute('data-cal-cat') || 'all') === activeCat;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }

        root.querySelector('[data-cal-prev]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
            selectedKey = null;
            render();
            autoSelectFirstInMonth();
            render();
        });
        root.querySelector('[data-cal-next]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
            selectedKey = null;
            render();
            autoSelectFirstInMonth();
            render();
        });

        root.querySelectorAll('[data-cal-cat]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setActiveChip(btn.getAttribute('data-cal-cat') || 'all');
                render();
                if (selectedKey) showDay(selectedKey);
            });
        });

        root.querySelector('[data-cal-show-all]')?.addEventListener('click', function () {
            query = '';
            if (searchInput) searchInput.value = '';
            setActiveChip('all');
            render();
            if (selectedKey) showDay(selectedKey);
        });

        root.querySelector('[data-cal-clear]')?.addEventListener('click', function () {
            query = '';
            if (searchInput) searchInput.value = '';
            selectedKey = null;
            render();
        });

        searchInput?.addEventListener('input', function () {
            query = (searchInput.value || '').trim().toLowerCase();
            render();
            if (selectedKey) showDay(selectedKey);
        });

        buildLegend();
        buildStrip();
        autoSelectFirstInMonth();
        render();
    })();
```

- [ ] **Step 2: Smoke-check JS is present**

Run:

```powershell
curl.exe -sS -m 10 "http://127.0.0.1:8080/assets/js/app.js" | Select-String -Pattern "cal-day-card|autoSelectFirstInMonth|filterAgenda|data-cal-search" | Select-Object -First 15
```

Expected: `cal-day-card`, `autoSelectFirstInMonth`, `data-cal-search` present; `filterAgenda` absent.

- [ ] **Step 3: Commit**

```bash
git add public/assets/js/app.js
git commit -m "feat: rewrite activities calendar JS for search, dots, and day cards"
```

---

### Task 5: End-to-end verification

**Files:**
- Test only (no code unless fixes needed)

**Interfaces:**
- Consumes: Tasks 1–4 deliverables on `http://127.0.0.1:8080/campus-life/activities-calendar`

- [ ] **Step 1: HTML contract check**

Run:

```powershell
$html = curl.exe -sS -m 15 "http://127.0.0.1:8080/campus-life/activities-calendar"
@('data-cal-search','data-cal-month-strip','data-cal-grid','data-cal-day-list','cal-data','Green School','Activities Calendar') | ForEach-Object {
  if ($html -match [regex]::Escape($_)) { "OK $_" } else { "MISSING $_" }
}
```

Expected: every line `OK …`

- [ ] **Step 2: Browser pass**

Open `http://127.0.0.1:8080/campus-life/activities-calendar` and confirm:

1. Compact header with year pill + 3 stats (60 / 10 / months count)
2. Search filters cards/dots (try `Iqbal`)
3. Stream chip shows count; activating Sports narrows dots
4. Month pills include Aug ’26 → Jul ’27; active pill is green
5. Grid shows multi-color dots; selected day is green
6. Right panel shows day cards with date block + stream tag
7. No tall hero; no full-year agenda list
8. Mobile width (~390px): stacks without horizontal page scroll

- [ ] **Step 3: Fix any failures found in Steps 1–2, then re-run those checks**

- [ ] **Step 4: Final commit only if fixes were made**

```bash
git add -u
git commit -m "fix: polish activities calendar compact browser after QA"
```

(Skip this commit if nothing changed.)

---

## Self-review (plan vs spec)

| Spec requirement | Task |
|------------------|------|
| Compact header + year + stats | Task 2 |
| Search + Show All / Clear | Task 2 + 4 |
| 10 stream chips with counts | Task 1 + 2 + 4 |
| Fixed Aug–Jul month pills + arrows | Task 4 |
| Grid dots / weekend tint / green selected | Task 3 + 4 |
| Day cards with date block + tags | Task 3 + 4 |
| Expand sample JSON ~55–80 / 10 streams | Task 1 (60 events) |
| Nasra brand, no cream/purple/navy chrome | Task 3 |
| Drop hero + agenda list | Task 2 |
| Note + Contact CTA | Task 2 |
| `#cal-data` pattern | Task 2 |

No TBD/placeholder steps remain. Property names (`endDate`, `data-cal-*`, category ids) are consistent across tasks.
