# Admission Schedule Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship `/admissions/schedule` with a full-bleed photo hero, overview, Jan→Apr dot-milestone timeline (horizontal desktop / vertical mobile), test/interview notes, forms callout, Malir AKU-EB affiliation, and CTA.

**Architecture:** Same admissions hub pattern as Admission Process: route → `app/data/admission-schedule.php` → `app/views/pages/admission-schedule.php` → `.adm-sched-*` CSS. Reuse `fac-hero-media` for the hero; build a dedicated milestone track distinct from the numbered process rail.

**Tech Stack:** PHP views (Router), `app.css`, brand tokens `#004D26` / `#00331A` / `#FFCC00`, `photo()`, `data-animate`, contact config.

**Spec:** `docs/superpowers/specs/2026-12-01-admission-schedule-design.md`

## Global Constraints

- Always write **Nasra School** — never ETNS / Education Trust Nasra School.
- Timeline = **dot milestones** on a hairline (horizontal desktop, vertical mobile) — not numbered beads, not dark tiles, not a WordPress-style data table as the main UI.
- No online form, fee amounts, or PDF calendar.
- Verify with `php -l` + manual/browser checks (no PHPUnit suite).
- Do not commit unless the user explicitly asks.

---

## File map

| File | Responsibility |
|------|----------------|
| `app/routes.php` | Register `/admissions/schedule` |
| `app/data/admission-schedule.php` | All copy structures |
| `app/views/pages/admission-schedule.php` | Page markup |
| `public/assets/css/app.css` | `.adm-sched-*` styles |
| `public/assets/images/admissions/admission-schedule-hero.jpg` | Hero photo |

---

### Task 1: Route + data file

**Files:**
- Modify: `app/routes.php`
- Create: `app/data/admission-schedule.php`

**Interfaces:**
- Produces: `$schedOverview`, `$schedStages`, `$schedTest`, `$schedForms`, `$schedAffiliation`, `$schedAchievements`

- [ ] **Step 1: Add route**

In `$pages` (near admission-process):

```php
'/admissions/schedule' => ['admission-schedule', 'Admission Schedule', 'Nasra School admission schedule — January to April timeline for forms, entry tests, accepted candidates and fee deadlines.'],
```

- [ ] **Step 2: Create `app/data/admission-schedule.php`**

```php
<?php
/**
 * Admission Schedule page content.
 * Used by /admissions/schedule.
 */

$schedOverview = [
    'eyebrow' => 'Overview',
    'title'   => 'A structured start to the year',
    'paras'   => [
        'Admissions at Nasra School are open for Pre-Primary, Primary, and Secondary levels. The admission process begins at the start of the academic year and follows a structured schedule to ensure a smooth and transparent path for all applicants.',
        'Parents interested in admission to advanced Primary and Secondary classes are encouraged to contact the relevant campus for further information.',
    ],
];

$schedStages = [
    [
        'label'    => 'Application form distribution',
        'short'    => 'Forms',
        'timeline' => 'Mid-January to first week of March',
    ],
    [
        'label'    => 'Deadline for form submission',
        'short'    => 'Deadline',
        'timeline' => 'Mid-March',
    ],
    [
        'label'    => 'Entry test & interview',
        'short'    => 'Test',
        'timeline' => 'End of March',
    ],
    [
        'label'    => 'Announcement of accepted candidates',
        'short'    => 'Accepted',
        'timeline' => 'Second week of April',
    ],
    [
        'label'    => 'Fee payment deadline',
        'short'    => 'Fees',
        'timeline' => 'By mid-April',
    ],
];

$schedTest = [
    'eyebrow' => 'Assessment',
    'title'   => 'Entry test & interview',
    'lede'    => 'Applicants are required to appear for an Admission Entry Test conducted by the school.',
    'bullets' => [
        'Tests and interviews are generally scheduled within two weeks after submission of the admission form.',
        'Parents will be informed of the specific test and interview dates by the respective campus.',
        'The list of accepted candidates will be displayed at the campus accounts office. Admission fee challans will be issued on the same date.',
    ],
];

$schedForms = [
    'title'   => 'Application forms',
    'paras'   => [
        'Application forms are available from the Headmistress’s Office at each campus. A non-refundable application fee is applicable upon submission of the completed form.',
        'Parents who download the online application form must submit the completed form to the respective campus along with the required fee.',
    ],
];

$schedAffiliation = [
    'eyebrow' => 'Academic affiliation',
    'title'   => 'Malir Campus & AKU-EB',
    'paras'   => [
        'Nasra School Malir Campus is affiliated with the Aga Khan University Examination Board (AKU-EB).',
        'AKU-EB offers Secondary School Certificate (SSC) and Higher Secondary School Certificate (HSSC) programmes accredited by the Higher Education Commission of Pakistan (HEC). The curriculum follows the National Curriculum of Pakistan, and examinations adhere to the national scheme of studies.',
    ],
];

$schedAchievements = [
    'Malir Campus became affiliated with AKU-EB in 2006.',
    'In 2010, the campus was upgraded to a Higher Secondary School under AKU-EB.',
    'Hundreds of students have successfully completed SSC and HSSC with commendable academic results.',
];

$schedPride = 'Nasra School takes pride in preparing students to excel and compete confidently at national and international levels.';
```

- [ ] **Step 3: Lint**

```powershell
php -l "e:\nasraschool\app\data\admission-schedule.php"
php -l "e:\nasraschool\app\routes.php"
```

- [ ] **Step 4: Commit (only if user asked)**

---

### Task 2: Hero image + page view

**Files:**
- Create: `public/assets/images/admissions/admission-schedule-hero.jpg`
- Create: `app/views/pages/admission-schedule.php`

**Interfaces:**
- Consumes: all `$sched*` from Task 1

- [ ] **Step 1: Download hero**

```powershell
New-Item -ItemType Directory -Force -Path "e:\nasraschool\public\assets\images\admissions" | Out-Null
Invoke-WebRequest -Uri "https://nasraschool.edu.pk/wp-content/uploads/2026/03/HUS00102-scaled.jpg" `
  -OutFile "e:\nasraschool\public\assets\images\admissions\admission-schedule-hero.jpg"
```

If download fails, stop and report — do not invent a placeholder binary.

- [ ] **Step 2: Create view `app/views/pages/admission-schedule.php`**

```php
<?php
require APP_PATH . '/data/admission-schedule.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Admission schedule enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/admission-schedule-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Schedule</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Admission Schedule</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            A clear January-to-April cycle for Pre-Primary, Primary and Secondary — so families know when forms open, tests happen and seats are confirmed.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Pre-Primary–Secondary</span>
            <span>Jan–Apr</span>
            <span>Campus-based</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#timeline" class="btn btn-accent">View timeline <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>

<section class="adm-sched-overview bg-white py-16 lg:py-20" aria-labelledby="sched-overview-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedOverview['eyebrow']) ?></p>
            <h2 id="sched-overview-title" class="section-title mt-4"><?= e($schedOverview['title']) ?></h2>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($schedOverview['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="timeline" class="adm-sched-timeline py-16 lg:py-20" aria-labelledby="sched-timeline-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Admission process timeline</p>
            <h2 id="sched-timeline-title" class="section-title mt-4">January through April</h2>
            <p class="lead mt-4">Five milestones from form distribution to the fee payment deadline.</p>
        </div>

        <ol class="adm-sched-track mt-12" data-animate="fade-up" data-delay="80">
            <?php foreach ($schedStages as $i => $stage): ?>
                <li class="adm-sched-track__item">
                    <span class="adm-sched-track__dot<?= $i === 0 ? ' is-accent' : '' ?>" aria-hidden="true"></span>
                    <h3 class="adm-sched-track__label">
                        <span class="adm-sched-track__short"><?= e($stage['short']) ?></span>
                        <span class="adm-sched-track__full"><?= e($stage['label']) ?></span>
                    </h3>
                    <p class="adm-sched-track__when"><?= e($stage['timeline']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="adm-sched-test bg-white py-16 lg:py-20" aria-labelledby="sched-test-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedTest['eyebrow']) ?></p>
            <h2 id="sched-test-title" class="section-title mt-4"><?= e($schedTest['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <p class="body-text"><?= e($schedTest['lede']) ?></p>
            <ul class="adm-sched-bullets mt-6">
                <?php foreach ($schedTest['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="adm-sched-forms py-16 lg:py-20" aria-labelledby="sched-forms-title">
    <div class="container">
        <div class="adm-sched-forms__panel" data-animate="fade-up">
            <h2 id="sched-forms-title" class="adm-sched-forms__title"><?= e($schedForms['title']) ?></h2>
            <?php foreach ($schedForms['paras'] as $para): ?>
                <p class="adm-sched-forms__copy"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="adm-sched-affil bg-white py-16 lg:py-20" aria-labelledby="sched-affil-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedAffiliation['eyebrow']) ?></p>
            <h2 id="sched-affil-title" class="section-title mt-4"><?= e($schedAffiliation['title']) ?></h2>
            <div class="space-y-4 mt-6">
                <?php foreach ($schedAffiliation['paras'] as $para): ?>
                    <p class="body-text"><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <div class="adm-sched-affil__panel">
                <h3 class="adm-sched-affil__panel-title">Achievements</h3>
                <ul class="adm-sched-affil__list">
                    <?php foreach ($schedAchievements as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="adm-sched-affil__pride"><?= e($schedPride) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="adm-sched-cta" aria-labelledby="sched-cta-title">
    <div class="container adm-sched-cta__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Next step</p>
        <h2 id="sched-cta-title" class="section-title mt-4 !text-white">Ready to begin?</h2>
        <p class="adm-sched-cta__lede">
            Review the admission process, or contact Nasra School Head Office for campus-specific dates and form guidance.
        </p>
        <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
            <p class="adm-sched-cta__detail">
                <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                    <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                <?php endif; ?>
                <?php if ($contactEmail !== ''): ?>
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                    <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <div class="adm-sched-cta__actions">
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-accent">
                Admission Process <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Lint + smoke**

```powershell
php -l "e:\nasraschool\app\views\pages\admission-schedule.php"
```

Open `/admissions/schedule` — expect HTTP 200 (styles may be partial until Task 3).

- [ ] **Step 4: Commit (only if user asked)**

---

### Task 3: Schedule CSS (dot milestones)

**Files:**
- Modify: `public/assets/css/app.css` (append after Admission Process block)

- [ ] **Step 1: Append styles**

```css
/* ---------- Admission Schedule ---------- */
.adm-sched-timeline {
    background: #f4f7f5;
    scroll-margin-top: 1.5rem;
}
.adm-sched-track {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 1.5rem;
    position: relative;
}
@media (min-width: 900px) {
    .adm-sched-track {
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.75rem;
        padding-top: 0.35rem;
    }
    .adm-sched-track::before {
        content: "";
        position: absolute;
        left: 6%;
        right: 6%;
        top: 0.95rem;
        height: 2px;
        background: #d7e3db;
    }
}
.adm-sched-track__item {
    position: relative;
    padding-left: 2rem;
}
@media (min-width: 900px) {
    .adm-sched-track__item {
        padding-left: 0;
        text-align: center;
    }
}
.adm-sched-track__item:not(:last-child)::before {
    content: "";
    position: absolute;
    left: 0.55rem;
    top: 1.35rem;
    bottom: -1.5rem;
    width: 2px;
    background: #d7e3db;
}
@media (min-width: 900px) {
    .adm-sched-track__item:not(:last-child)::before {
        display: none;
    }
}
.adm-sched-track__dot {
    position: absolute;
    left: 0;
    top: 0.2rem;
    width: 1.15rem;
    height: 1.15rem;
    border-radius: 999px;
    background: #004D26;
    z-index: 1;
}
@media (min-width: 900px) {
    .adm-sched-track__dot {
        position: relative;
        left: auto;
        top: auto;
        margin: 0 auto 0.85rem;
    }
}
.adm-sched-track__dot.is-accent {
    box-shadow: 0 0 0 3px #FFCC00;
}
.adm-sched-track__label {
    margin: 0;
    font-size: 0.98rem;
    font-weight: 700;
    color: #00331A;
    line-height: 1.35;
}
.adm-sched-track__short {
    display: none;
}
@media (min-width: 900px) {
    .adm-sched-track__short {
        display: block;
    }
    .adm-sched-track__full {
        display: none;
    }
}
.adm-sched-track__when {
    margin: 0.35rem 0 0;
    font-size: 0.9rem;
    line-height: 1.5;
    color: #5C5C5C;
}

.adm-sched-bullets {
    margin: 0;
    padding-left: 1.1rem;
    color: #5C5C5C;
    font-size: 1rem;
    line-height: 1.7;
}
.adm-sched-bullets li + li {
    margin-top: 0.45rem;
}

.adm-sched-forms {
    background: #f4f7f5;
}
.adm-sched-forms__panel {
    max-width: 46rem;
    margin-inline: auto;
    background: #fff;
    border: 1px solid #e3ebe6;
    border-left: 3px solid #FFCC00;
    border-radius: 14px;
    padding: 1.5rem 1.35rem;
}
.adm-sched-forms__title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #00331A;
}
.adm-sched-forms__copy {
    margin: 0.75rem 0 0;
    font-size: 1rem;
    line-height: 1.7;
    color: #5C5C5C;
}

.adm-sched-affil__panel {
    background: #f4f7f5;
    border: 1px solid #e3ebe6;
    border-radius: 14px;
    padding: 1.5rem 1.35rem;
}
.adm-sched-affil__panel-title {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    color: #00331A;
}
.adm-sched-affil__list {
    list-style: none;
    margin: 1rem 0 0;
    padding: 0;
    display: grid;
    gap: 0.65rem;
}
.adm-sched-affil__list li {
    padding: 0.75rem 0.85rem;
    background: #fff;
    border: 1px solid #e3ebe6;
    border-radius: 10px;
    font-size: 0.95rem;
    line-height: 1.55;
    color: #00331A;
    font-weight: 600;
}
.adm-sched-affil__pride {
    margin: 1.1rem 0 0;
    font-size: 0.95rem;
    line-height: 1.65;
    color: #5C5C5C;
}

.adm-sched-cta {
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
    color: #fff;
    padding: clamp(3.5rem, 8vw, 5rem) 0;
    position: relative;
    overflow: hidden;
}
.adm-sched-cta::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #FFCC00 28%, #FFCC00 72%, transparent);
}
.adm-sched-cta__panel {
    position: relative;
    max-width: 40rem;
}
.adm-sched-cta__lede {
    margin: 1rem 0 0;
    max-width: 34rem;
    font-size: 1.02rem;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.75);
}
.adm-sched-cta__detail {
    margin: 1.15rem 0 0;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}
.adm-sched-cta__detail a {
    color: #FFCC00;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.adm-sched-cta__detail a:hover {
    color: #fff;
}
.adm-sched-cta__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.75rem;
}
```

- [ ] **Step 2: Visual check** — horizontal 5-dot track on desktop; vertical stack on mobile; forms yellow-left panel; CTA green band.

- [ ] **Step 3: Commit (only if user asked)**

---

### Task 4: Final QA

- [ ] H1 “Admission Schedule”; overview; 5 milestones; test bullets; forms note; AKU-EB + 3 achievements; pride line
- [ ] Zero ETNS in page data/view
- [ ] Hero loads; `#timeline` works with scroll-margin
- [ ] Nav Schedule link + sitemap entry
- [ ] Links to Contact + Admission Process
- [ ] Desktop horizontal / mobile vertical timeline

---

## Spec coverage

| Spec item | Task |
|-----------|------|
| Route | 1 |
| Data | 1 |
| Hero + view sections | 2 |
| Dot milestone CSS | 3 |
| QA / branding / nav | 4 |
