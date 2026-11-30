# UI Consistency Shared Page Shell Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Unify all inner pages on `about-hero` + `about-cta`, normalize script slogan sizes, and remove oversized CTA button overrides so every page feels the same.

**Architecture:** Reuse existing CSS in `public/assets/css/app.css` (`.about-hero*`, `.about-cta*`) and shared Tailwind component classes in `app/views/partials/styles.php` (`.btn`, `.section-title`, `.body-text`). Replace `page-stage` / ad-hoc ink CTA markup in PHP views only. Leave unused `.page-stage*` CSS in place for a later cleanup. Home carousel stays; only the bottom CTA band is converted.

**Tech Stack:** PHP views, Tailwind CDN utilities (`styles.php`), `public/assets/css/app.css`

## Global Constraints

- Spec: `docs/superpowers/specs/2026-12-01-ui-consistency-design.md`
- Inner pages use only `about-hero about-hero--dark` + `about-cta` (no watermarks, no jump-pill heroes)
- CTA buttons: plain `btn btn-accent` / `btn btn-outline` — no `!px-*`, `!py-*`, or `text-base` on CTAs
- Content script slogans: `font-script text-2xl` + `text-accent` or `text-primary/70` (drop `md:text-3xl` / `md:text-4xl` on content)
- Home carousel script may keep `text-xl sm:text-2xl`
- Do not delete `.page-stage*` CSS in this plan
- Header/nav compact Admissions buttons (`!px-4 !py-2.5 !text-xs`) are out of scope
- `docs/` is gitignored — use `git add -f` only when committing plan/spec docs
- Prefer PowerShell verification commands from repo root `e:\nasraschool`

## File map

| File | Responsibility |
| --- | --- |
| `app/views/pages/home.php` | Bottom CTA → `about-cta`; normalize non-carousel script sizes; remove CTA padding overrides |
| `app/views/pages/about.php` | Plain header → `about-hero`; add `about-cta` |
| `app/views/pages/history.php` | `page-stage` → `about-hero`; CTA → `about-cta`; script size |
| `app/views/pages/sports.php` | `page-stage` → `about-hero`; CTA → `about-cta`; script sizes |
| `app/views/pages/careers.php` | `page-stage` → `about-hero`; CTA → `about-cta`; drop submit `!px-8` |
| `app/views/pages/activities-calendar.php` | Add `about-hero`; simplify in-app H1; CTA → `about-cta` |
| `app/views/pages/faculty.php` | Align script size (`md:text-3xl` → fixed `text-2xl`) |
| `app/views/pages/facilities.php` | Align script size |
| `app/views/pages/board-of-trustees.php` | No hero change (already aligned); spot-check CTA only if needed |
| `app/views/pages/contact.php` | Already `about-hero`; no bottom band required (form is the action) |

**Canonical CTA markup** (copy this pattern everywhere):

```php
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">TITLE</h2>
            <p class="mt-3 max-w-lg text-white/75">SUPPORTING SENTENCE</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

**Canonical hero markup:**

```php
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">KICKER</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">TITLE</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            LEDE
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>CHIP</span>
        </div>
    </div>
</section>
```

---

### Task 1: Normalize script sizes on already-aligned About subpages

**Files:**
- Modify: `app/views/pages/faculty.php`
- Modify: `app/views/pages/facilities.php`

**Interfaces:**
- Consumes: existing `about-hero` / `about-cta`
- Produces: content script lines at exactly `font-script text-2xl text-primary/70`

- [ ] **Step 1: Faculty script**

In `app/views/pages/faculty.php`, replace:

```php
<p class="mt-4 font-script text-2xl text-primary/70 md:text-3xl">Extraordinary faculty create extraordinary students</p>
```

with:

```php
<p class="mt-4 font-script text-2xl text-primary/70">Extraordinary faculty create extraordinary students</p>
```

- [ ] **Step 2: Facilities script**

In `app/views/pages/facilities.php`, replace:

```php
<p class="mt-4 font-script text-2xl text-primary/70 md:text-3xl">Where minds and bodies flourish</p>
```

with:

```php
<p class="mt-4 font-script text-2xl text-primary/70">Where minds and bodies flourish</p>
```

- [ ] **Step 3: Verify**

```powershell
Select-String -Path app/views/pages/faculty.php,app/views/pages/facilities.php -Pattern "md:text-3xl"
```

Expected: no matches.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/faculty.php app/views/pages/facilities.php
git commit -m "style: lock Faculty and Facilities script slogans to text-2xl"
```

---

### Task 2: Home bottom CTA + content script sizes

**Files:**
- Modify: `app/views/pages/home.php`

**Interfaces:**
- Consumes: canonical `about-cta` markup
- Produces: home closing band matching Faculty/History; carousel script unchanged

- [ ] **Step 1: Replace bottom ink CTA**

Replace the block starting at `<!-- ============ CTA ============ -->` (the `section class="relative bg-ink text-white"` with “Join the Nasra Family”) with:

```php
<!-- ============ CTA ============ -->
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Join the Nasra Family</h2>
            <p class="mt-3 max-w-lg text-white/75">Affordable, high-quality education for underserved communities bridging education and gender gaps since 1949.</p>
            <p class="mt-3 font-script text-2xl text-accent">Rooted in Values, Ready for the Future</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions') ?>" class="btn btn-accent">View Admissions <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Normalize non-carousel home scripts**

Replace these three lines (leave the hero carousel `text-xl sm:text-2xl` line alone):

```php
<p class="mt-6 max-w-xl font-script text-3xl leading-none text-accent md:text-4xl">
```

→

```php
<p class="mt-6 max-w-xl font-script text-2xl leading-none text-accent">
```

```php
<p class="mt-5 text-center font-script text-xl text-primary/60 lg:text-left">Life beyond the classroom</p>
```

→

```php
<p class="mt-5 text-center font-script text-2xl text-primary/70 lg:text-left">Life beyond the classroom</p>
```

```php
<p class="mt-3 font-script text-2xl text-primary/70 md:text-3xl">Where skill meets character</p>
```

→

```php
<p class="mt-3 font-script text-2xl text-primary/70">Where skill meets character</p>
```

- [ ] **Step 3: Verify CTA overrides gone**

```powershell
Select-String -Path app/views/pages/home.php -Pattern "!px-8|!py-4 text-base|page-stage"
```

Expected: no matches.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/home.php
git commit -m "style: unify home closing CTA and content script sizes"
```

---

### Task 3: About page shell

**Files:**
- Modify: `app/views/pages/about.php`

**Interfaces:**
- Consumes: canonical hero + CTA
- Produces: About matches Faculty shell rhythm

- [ ] **Step 1: Replace the top header section**

Replace lines 1–9 (the `border-b` soft header) with:

```php
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">About Us</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Nasra School</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Established in 1949 by the visionary Nasra Wazir Ali (S.I.), Nasra School believes in education as a fundamental right and necessity relentlessly working to bridge the education gap for seven decades.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Since 1949</span>
            <span>Five campuses</span>
            <span>Karachi</span>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Append bottom CTA after Values section**

After the closing `</section>` of the Values block (end of file), add:

```php

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Continue exploring</h2>
            <p class="mt-3 max-w-lg text-white/75">Read our history or talk to a campus — we are happy to help families find the right fit.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about/history') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Our History</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Verify**

```powershell
Select-String -Path app/views/pages/about.php -Pattern "about-hero|about-cta"
```

Expected: both classes present.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/about.php
git commit -m "style: move About onto shared about-hero and about-cta shell"
```

---

### Task 4: History page shell

**Files:**
- Modify: `app/views/pages/history.php`

**Interfaces:**
- Consumes: canonical hero + CTA
- Produces: no `page-stage` / jump nav; body sections unchanged

- [ ] **Step 1: Replace hero**

Replace the `<!-- Hero -->` `page-stage` section with:

```php
<!-- Hero -->
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">About · History</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Our History</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From two rooms in a Karachi bungalow to five purpose-built campuses courage, compassion, and education as a right.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Est. 1949</span>
            <span>Five campuses</span>
            <span>Sitara-e-Imtiaz</span>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Fix founder script size**

Replace:

```php
<p class="mt-3 font-script text-2xl text-primary/70 md:text-3xl">A child’s thinking, a nation’s hope</p>
```

with:

```php
<p class="mt-3 font-script text-2xl text-primary/70">A child’s thinking, a nation’s hope</p>
```

- [ ] **Step 3: Replace bottom CTA**

Replace the `history-cta` / ink section at the bottom with:

```php
<!-- CTA -->
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Continue the story</h2>
            <p class="mt-3 max-w-lg text-white/75">Return to About Us for our mission, vision and values or get in touch to learn more about the school.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Verify**

```powershell
Select-String -Path app/views/pages/history.php -Pattern "page-stage|page-stage__jump|md:text-3xl"
```

Expected: no matches.

- [ ] **Step 5: Commit**

```bash
git add app/views/pages/history.php
git commit -m "style: migrate History page to about-hero and about-cta"
```

---

### Task 5: Sports page shell

**Files:**
- Modify: `app/views/pages/sports.php`

**Interfaces:**
- Consumes: canonical hero + CTA
- Produces: tournaments / hall-of-fame deep links moved into hero meta area as optional secondary actions below lede (not jump pills)

- [ ] **Step 1: Replace hero**

Replace the `page-stage` hero with:

```php
<!-- Hero -->
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life · Sports</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Sports at Nasra</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From house matches to city-wide tournaments cricket, table tennis and girls’ throwball that build resilience, teamwork and joy.
        </p>
        <p class="mt-4 font-script text-2xl text-accent" data-animate="fade-up" data-delay="180">Skill, character, and Play for Peace</p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Cricket</span>
            <span>Table Tennis</span>
            <span>Throw Ball</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="260">
            <a href="#tournaments" class="btn btn-accent">Our tournaments <i class="fa-solid fa-arrow-down"></i></a>
            <a href="#hall-of-fame" class="btn btn-outline !border-white/35 !text-white hover:!bg-white hover:!text-primary">Hall of Fame</a>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Replace bottom CTA**

Replace the ink CTA section with:

```php
<!-- CTA -->
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">See what’s on this year</h2>
            <p class="mt-3 max-w-lg text-white/75">Check the activities calendar for sports days, tournaments and fixtures across campuses.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('campus-life/activities-calendar') ?>" class="btn btn-accent">Activities Calendar <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Verify**

```powershell
Select-String -Path app/views/pages/sports.php -Pattern "page-stage|md:text-4xl|md:text-3xl"
```

Expected: no matches.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/sports.php
git commit -m "style: migrate Sports page to about-hero and about-cta"
```

---

### Task 6: Careers page shell

**Files:**
- Modify: `app/views/pages/careers.php`

**Interfaces:**
- Consumes: canonical hero + CTA
- Produces: no jump pills; form submit uses base `.btn` padding

- [ ] **Step 1: Replace hero**

Replace the `page-stage` hero with:

```php
<!-- Hero -->
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">Careers</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Join the Nasra family</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            We’re always looking for qualified, dedicated people who share our mission — quality education with heart.
        </p>
        <p class="mt-4 font-script text-2xl text-accent" data-animate="fade-up" data-delay="180">Teach. Lead. Belong.</p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Online application</span>
            <span>Employment form</span>
            <span>HR follow-up</span>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Normalize submit button**

Replace:

```php
<button type="submit" class="btn btn-primary !px-8">Submit application</button>
```

with:

```php
<button type="submit" class="btn btn-primary">Submit application</button>
```

- [ ] **Step 3: Replace bottom CTA**

Replace the ink CTA with:

```php
<!-- CTA -->
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about hiring?</h2>
            <p class="mt-3 max-w-lg text-white/75">Reach HR at careers@nasraschool.edu.pk or call the head office.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Verify**

```powershell
Select-String -Path app/views/pages/careers.php -Pattern "page-stage|!px-8|md:text-4xl"
```

Expected: no matches.

- [ ] **Step 5: Commit**

```bash
git add app/views/pages/careers.php
git commit -m "style: migrate Careers page to about-hero and about-cta"
```

---

### Task 7: Activities Calendar shell

**Files:**
- Modify: `app/views/pages/activities-calendar.php`

**Interfaces:**
- Consumes: canonical hero + CTA; keeps `cal-app` interactive body
- Produces: page H1 lives in `about-hero`; calendar tool no longer duplicates a giant page title

- [ ] **Step 1: Insert about-hero above `cal-app`**

Immediately before `<section class="cal-app" ...>`, insert:

```php
<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Activities Calendar</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Academic-year activities across Nasra campuses — sports, celebrations, and key dates at a glance.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span><?= e($yearLabel) ?></span>
            <span><?= count($events) ?> events</span>
            <span>Five campuses</span>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Simplify `cal-app__header` heading**

Replace the heading block inside `cal-app__header`:

```php
            <div class="cal-app__heading">
                <p class="eyebrow">Campus Life</p>
                <h1 id="cal-app-title" class="cal-app__title">Activities Calendar</h1>
                <span class="cal-year-pill"><?= e($yearLabel) ?></span>
            </div>
```

with:

```php
            <div class="cal-app__heading">
                <h2 id="cal-app-title" class="section-title">Browse the year</h2>
                <span class="cal-year-pill"><?= e($yearLabel) ?></span>
            </div>
```

Keep the stats `<ul class="cal-app__stats">` as-is. `id="cal-app-title"` stays for `aria-labelledby` on the grid.

- [ ] **Step 3: Replace bottom ink CTA**

Replace the final ink section with:

```php
<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about dates?</h2>
            <p class="mt-3 max-w-lg text-white/75">Campus offices can confirm timings, venues and any last-minute changes.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Verify**

```powershell
Select-String -Path app/views/pages/activities-calendar.php -Pattern "about-hero|about-cta|page-stage"
```

Expected: `about-hero` and `about-cta` present; no `page-stage`.

- [ ] **Step 5: Commit**

```bash
git add app/views/pages/activities-calendar.php
git commit -m "style: add about-hero and about-cta to Activities Calendar"
```

---

### Task 8: Site-wide verification

**Files:**
- Verify only (no edits unless a prior task left a miss)

**Interfaces:**
- Consumes: all page migrations above
- Produces: confirmation checklist for handoff

- [ ] **Step 1: No page-stage left in views**

```powershell
Select-String -Path app/views/pages/*.php -Pattern "page-stage"
```

Expected: no matches.

- [ ] **Step 2: No oversized CTA overrides in page views**

```powershell
Select-String -Path app/views/pages/*.php -Pattern "btn-accent !px-|btn-primary !px-8|!py-4 text-base"
```

Expected: no matches.

- [ ] **Step 3: Content scripts not oversized**

```powershell
Select-String -Path app/views/pages/*.php -Pattern "font-script text-3xl|font-script text-4xl|md:text-4xl"
```

Expected: no matches in page views (carousel may still use `text-xl sm:text-2xl` only).

- [ ] **Step 4: Spot-check in browser**

Open and compare on mobile width (~390px) and desktop:

1. `/` — bottom CTA button same size as Faculty
2. `/about` — dark hero + bottom CTA
3. `/about/history` — dark hero, no jump pills
4. `/campus-life/sports` — dark hero + about-cta
5. `/careers` — dark hero + about-cta
6. `/campus-life/activities-calendar` — about-hero above calendar tool

Expected: same hero rhythm and button scale across pages.

- [ ] **Step 5: Final commit only if Step 1–3 forced tiny fixes**

If verification required fixes, commit those files with:

```bash
git commit -m "fix: finish UI consistency shell verification gaps"
```

If clean, skip commit.

---

## Spec coverage self-review

| Spec requirement | Task |
| --- | --- |
| Inner pages on `about-hero` + `about-cta` | 3–7 |
| Home carousel kept; bottom CTA unified | 2 |
| No CTA `!px` / `!py` / `text-base` overrides | 2, 6, 8 |
| Script slogans `text-2xl` in content | 1, 2, 4, 5, 6, 8 |
| Drop jump pills / watermarks | 4, 5, 6 |
| Leave `page-stage` CSS | (no CSS delete task) |
| Faculty/Facilities/Board/Contact already largely aligned | 1 + Board/Contact unchanged |
| Verification checklist | 8 |

## Placeholder scan

No TBD / “similar to Task N” / empty test steps. Verification uses PowerShell `Select-String` plus manual browser checks (no PHPUnit UI suite in this repo).
