# Admission Process Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship `/admissions/admission-process` as a parent-facing hub with a full-bleed photo hero, vision pillars, vertical process rail, policy/payments, transfer notes, and an admissions CTA.

**Architecture:** Follow Facilities + Partners patterns: route entry → `app/data/admission-process.php` → `app/views/pages/admission-process.php` → `.adm-*` styles in `app.css`. Reuse `fac-hero-media` for the photo hero; build a dedicated vertical process rail for the three application stages.

**Tech Stack:** PHP views (existing Router), site CSS (`app.css`), brand tokens `#004D26` / `#00331A` / `#FFCC00`, `photo()`, `data-animate`, contact config helpers.

**Spec:** `docs/superpowers/specs/2026-12-01-admission-process-design.md`

## Global Constraints

- Always write **Nasra School** in user-facing copy — never ETNS / Education Trust Nasra School.
- Full-bleed photo hero (not inset card); process UI = vertical numbered rail (not stacked cards / not dark horizontal strip).
- No online application form, payment gateway, or fabricated fee amounts — list payment categories only.
- No automated PHP test suite — verify with `php -l` and manual/browser checks.
- Do not commit unless the user explicitly asks.

---

## File map

| File | Responsibility |
|------|----------------|
| `app/routes.php` | Register `/admissions/admission-process` |
| `app/data/admission-process.php` | Vision, pillars, steps, policy, payments, transfer |
| `app/views/pages/admission-process.php` | Page markup |
| `public/assets/css/app.css` | `.adm-*` styles |
| `public/assets/images/admissions/admission-process-hero.jpg` | Hero photo |

---

### Task 1: Route + data file

**Files:**
- Modify: `app/routes.php`
- Create: `app/data/admission-process.php`

**Interfaces:**
- Consumes: existing `$pages` / `view()` pattern
- Produces: `$admVision`, `$admPillars`, `$admSteps`, `$admPolicy`, `$admPayments`, `$admTransferNotes`, `$admNotes`

- [ ] **Step 1: Add the route**

In `app/routes.php` `$pages`, add (near other public pages; after campus-life or before careers is fine):

```php
'/admissions/admission-process' => ['admission-process', 'Admission Process', 'Nasra School admission process — documents, tests, interviews, fees to confirm a seat, and transfer guidance for parents.'],
```

- [ ] **Step 2: Create `app/data/admission-process.php`**

```php
<?php
/**
 * Admission Process page content.
 * Used by /admissions/admission-process.
 */

$admVision = [
    'eyebrow' => 'Why Nasra School',
    'title'   => 'Every parent has a dream',
    'paras'   => [
        'Every parent hopes their child receives the best possible education and grows into a successful individual.',
        'At Nasra School, we turn these aspirations into achievements. From Nursery to Class XII, we nurture students from diverse backgrounds through a balanced blend of conventional and innovative teaching approaches.',
        'By identifying and refining each student’s natural abilities, we encourage academic excellence and responsible contribution to society.',
    ],
];

$admPillars = [
    'Intellectual development',
    'Creative expression',
    'Character building',
    'Physical and athletic growth',
];

$admSteps = [
    [
        'title' => 'Submission of required documents',
        'lede'  => 'Parents must present the applicant’s NADRA Birth Certificate or B-Form to the Headmistress of the relevant section for verification.',
        'bullets' => [
            'After approval, parents receive an Application Slip.',
            'The Accounts Office issues the Admission Application Form after payment of the application fee.',
            'Parents are given a date to submit the completed form.',
            'For admissions to Primary and Secondary classes, a Transfer Certificate from the previous school is required.',
        ],
    ],
    [
        'title' => 'Oral and written test',
        'lede'  => 'After submitting the application form, parents receive a test slip indicating the date and time of the student’s oral and written assessment.',
        'bullets' => [],
    ],
    [
        'title' => 'Parent / guardian interview',
        'lede'  => 'Students who successfully pass the admission test are shortlisted for the final stage of the process.',
        'bullets' => [
            'Parents or guardians may be invited for an interview.',
            'The Accounts Department issues fee vouchers for admission confirmation.',
            'Admission is confirmed only after the fee voucher is paid within the specified deadline.',
        ],
    ],
];

$admPolicy = [
    'eyebrow' => 'Admission policy',
    'title'   => 'The cycle begins in January',
    'bullets' => [
        'Admission tests and interviews are conducted within two weeks after submission of the application form.',
        'Results of the admission test are announced approximately one week after interviews.',
        'Admission is confirmed only after successful completion of the assessment process.',
    ],
];

$admPayments = [
    'Admission Fee',
    'Annual Fee',
    'Two Months’ Tuition Fee',
    'Refundable Security Deposit',
];

$admNotes = [
    'Admission package fees are non-refundable once paid.',
    'In case of a transfer between campuses, a transfer fee is applicable.',
];

$admTransfer = [
    'eyebrow' => 'Transfer & withdrawal',
    'title'   => 'Leaving or moving campuses',
    'bullets' => [
        'A written notice must be submitted to the school administration.',
        'After clearance of all dues, a Transfer Certificate (TC) will be issued within approximately one week.',
        'A processing fee is charged for issuing the Transfer Certificate.',
        'Students who fail repeatedly in the same class or receive multiple disciplinary warnings may also be issued a Transfer Certificate in accordance with school policy.',
    ],
];
```

- [ ] **Step 3: Lint**

```powershell
php -l "e:\nasraschool\app\data\admission-process.php"
php -l "e:\nasraschool\app\routes.php"
```

Expected: `No syntax errors detected` for both.

- [ ] **Step 4: Commit (only if user asked)**

---

### Task 2: Hero image + page view markup

**Files:**
- Create: `public/assets/images/admissions/` (dir)
- Create: `public/assets/images/admissions/admission-process-hero.jpg` (downloaded)
- Create: `app/views/pages/admission-process.php`

**Interfaces:**
- Consumes: all `$adm*` arrays from Task 1; `photo()`, `config('contact.*')`, `base_url()`, `e()`
- Produces: renderable page (CSS may be incomplete until Task 3)

- [ ] **Step 1: Download hero image**

```powershell
New-Item -ItemType Directory -Force -Path "e:\nasraschool\public\assets\images\admissions" | Out-Null
Invoke-WebRequest -Uri "https://nasraschool.edu.pk/wp-content/uploads/2026/03/HUS09779-scaled.jpg" `
  -OutFile "e:\nasraschool\public\assets\images\admissions\admission-process-hero.jpg"
```

If download fails, stop and report; do not invent a placeholder binary.

- [ ] **Step 2: Create `app/views/pages/admission-process.php`**

```php
<?php
require APP_PATH . '/data/admission-process.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Admission enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/admission-process-hero.jpg', '', 'h-full w-full') ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Process</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Every parent has a dream</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From Nursery to Class XII, Nasra School turns aspiration into achievement through balanced teaching and a clear path to joining our campuses.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Nursery–XII</span>
            <span>January cycle</span>
            <span>Test + interview</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#process" class="btn btn-accent">Start the process <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>

<section class="adm-vision bg-white py-16 lg:py-20" aria-labelledby="adm-vision-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($admVision['eyebrow']) ?></p>
            <h2 id="adm-vision-title" class="section-title mt-4"><?= e($admVision['title']) ?></h2>
        </div>
        <div class="lg:col-span-7 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($admVision['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
            <ul class="adm-pillars mt-8">
                <?php foreach ($admPillars as $pillar): ?>
                    <li class="adm-pillars__item"><?= e($pillar) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section id="process" class="adm-process py-16 lg:py-20" aria-labelledby="adm-process-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Application procedure</p>
            <h2 id="adm-process-title" class="section-title mt-4">Three clear stages</h2>
            <p class="lead mt-4">Documents, assessment, then interview and confirmation — so families always know the next step.</p>
        </div>

        <ol class="adm-rail mt-12">
            <?php foreach ($admSteps as $i => $step): ?>
                <li class="adm-rail__step" data-animate="fade-up" data-delay="<?= (int) min($i * 80, 240) ?>">
                    <div class="adm-rail__marker" aria-hidden="true"><?= (int) ($i + 1) ?></div>
                    <div class="adm-rail__body">
                        <h3 class="adm-rail__title"><?= e($step['title']) ?></h3>
                        <p class="adm-rail__lede"><?= e($step['lede']) ?></p>
                        <?php if (!empty($step['bullets'])): ?>
                            <ul class="adm-rail__list">
                                <?php foreach ($step['bullets'] as $bullet): ?>
                                    <li><?= e($bullet) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="adm-policy py-16 lg:py-20" aria-labelledby="adm-policy-title">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($admPolicy['eyebrow']) ?></p>
            <h2 id="adm-policy-title" class="section-title mt-4"><?= e($admPolicy['title']) ?></h2>
            <ul class="adm-policy__bullets mt-6">
                <?php foreach ($admPolicy['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <div class="adm-policy__panel">
                <h3 class="adm-policy__panel-title">To secure a seat after an offer</h3>
                <p class="adm-policy__panel-lede">Once a student is offered admission, parents must submit the required payments. These typically include:</p>
                <ul class="adm-payments">
                    <?php foreach ($admPayments as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <ul class="adm-notes">
                    <?php foreach ($admNotes as $note): ?>
                        <li><?= e($note) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="adm-transfer bg-white py-16 lg:py-20" aria-labelledby="adm-transfer-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($admTransfer['eyebrow']) ?></p>
            <h2 id="adm-transfer-title" class="section-title mt-4"><?= e($admTransfer['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <ul class="adm-transfer__list">
                <?php foreach ($admTransfer['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="adm-cta" aria-labelledby="adm-cta-title">
    <div class="container adm-cta__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Ready to apply</p>
        <h2 id="adm-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
        <p class="adm-cta__lede">
            Questions about documents, test dates, or confirming a seat? Reach Nasra School Head Office and we will guide you to the right campus section.
        </p>
        <?php if ($contactPhone !== '' || $contactEmail !== ''): ?>
            <p class="adm-cta__detail">
                <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                    <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                <?php endif; ?>
                <?php if ($contactEmail !== ''): ?>
                    <?php if ($contactPhone !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                    <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <div class="adm-cta__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">
                Contact Us <i class="fa-solid fa-arrow-right"></i>
            </a>
            <?php if ($contactEmail !== ''): ?>
                <a href="<?= e($mailHref) ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Email Admissions</a>
            <?php endif; ?>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Lint + smoke**

```powershell
php -l "e:\nasraschool\app\views\pages\admission-process.php"
```

Open `/admissions/admission-process` — expect HTTP 200 with all sections (styles may be partial).

- [ ] **Step 4: Commit (only if user asked)**

---

### Task 3: Admission Process CSS

**Files:**
- Modify: `public/assets/css/app.css` (append after Partners block or near end of page-section styles)

**Interfaces:**
- Consumes: `.adm-pillars*`, `.adm-process`, `.adm-rail*`, `.adm-policy*`, `.adm-payments`, `.adm-notes`, `.adm-transfer*`, `.adm-cta*`

- [ ] **Step 1: Append styles**

```css
/* ---------- Admission Process ---------- */
.adm-pillars {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
}
.adm-pillars__item {
    padding: 0.45rem 0.8rem;
    border: 1px solid #d7e3db;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: #00331A;
    background: #f4f7f5;
}

.adm-process {
    background: #fff;
}
.adm-rail {
    list-style: none;
    margin: 0;
    padding: 0;
    max-width: 46rem;
    margin-inline: auto;
}
.adm-rail__step {
    position: relative;
    display: grid;
    grid-template-columns: 2.5rem 1fr;
    gap: 1rem 1.25rem;
    padding-bottom: 2rem;
}
.adm-rail__step:last-child {
    padding-bottom: 0;
}
.adm-rail__step:not(:last-child)::before {
    content: "";
    position: absolute;
    left: 1.15rem;
    top: 2.5rem;
    bottom: 0;
    width: 2px;
    background: #d7e3db;
}
.adm-rail__marker {
    width: 2.35rem;
    height: 2.35rem;
    border-radius: 999px;
    background: #004D26;
    color: #FFCC00;
    font-weight: 800;
    font-size: 0.95rem;
    display: grid;
    place-items: center;
    position: relative;
    z-index: 1;
}
.adm-rail__title {
    margin: 0.15rem 0 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #00331A;
    line-height: 1.35;
}
.adm-rail__lede {
    margin: 0.55rem 0 0;
    font-size: 1rem;
    line-height: 1.7;
    color: #5C5C5C;
}
.adm-rail__list {
    margin: 0.85rem 0 0;
    padding-left: 1.1rem;
    color: #5C5C5C;
    font-size: 0.98rem;
    line-height: 1.65;
}
.adm-rail__list li + li {
    margin-top: 0.35rem;
}

.adm-policy {
    background: #f4f7f5;
}
.adm-policy__bullets {
    margin: 0;
    padding-left: 1.1rem;
    color: #5C5C5C;
    font-size: 1rem;
    line-height: 1.7;
}
.adm-policy__bullets li + li {
    margin-top: 0.45rem;
}
.adm-policy__panel {
    background: #fff;
    border: 1px solid #e3ebe6;
    border-radius: 14px;
    padding: 1.5rem 1.35rem;
}
.adm-policy__panel-title {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    color: #00331A;
}
.adm-policy__panel-lede {
    margin: 0.55rem 0 0;
    font-size: 0.98rem;
    line-height: 1.65;
    color: #5C5C5C;
}
.adm-payments {
    list-style: none;
    margin: 1.15rem 0 0;
    padding: 0;
    display: grid;
    gap: 0.55rem;
}
.adm-payments li {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.7rem 0.85rem;
    border: 1px solid #e3ebe6;
    border-radius: 10px;
    font-weight: 600;
    color: #00331A;
    font-size: 0.95rem;
}
.adm-payments li::before {
    content: "";
    width: 0.55rem;
    height: 0.55rem;
    border-radius: 999px;
    background: #004D26;
    flex-shrink: 0;
}
.adm-notes {
    list-style: none;
    margin: 1.1rem 0 0;
    padding: 0.85rem 1rem;
    border-left: 3px solid #FFCC00;
    background: #fffdf3;
    color: #5C5C5C;
    font-size: 0.92rem;
    line-height: 1.6;
}
.adm-notes li + li {
    margin-top: 0.4rem;
}

.adm-transfer__list {
    margin: 0;
    padding-left: 1.1rem;
    color: #5C5C5C;
    font-size: 1rem;
    line-height: 1.7;
}
.adm-transfer__list li + li {
    margin-top: 0.55rem;
}

.adm-cta {
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
    color: #fff;
    padding: clamp(3.5rem, 8vw, 5rem) 0;
    position: relative;
    overflow: hidden;
}
.adm-cta::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #FFCC00 28%, #FFCC00 72%, transparent);
}
.adm-cta__panel {
    position: relative;
    max-width: 40rem;
}
.adm-cta__lede {
    margin: 1rem 0 0;
    max-width: 34rem;
    font-size: 1.02rem;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.75);
}
.adm-cta__detail {
    margin: 1.15rem 0 0;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}
.adm-cta__detail a {
    color: #FFCC00;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.adm-cta__detail a:hover {
    color: #fff;
}
.adm-cta__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.75rem;
}
```

- [ ] **Step 2: Visual check**

Confirm vertical rail line + markers, soft policy panel, yellow caution notes, green CTA. No ETNS copy.

- [ ] **Step 3: Commit (only if user asked)**

---

### Task 4: Final QA

**Files:** touch only if bugs found in view/CSS/data.

- [ ] **Step 1: Brand + content checklist**

- [ ] H1 “Every parent has a dream”
- [ ] Four pillars present
- [ ] Three process stages with documents bullets
- [ ] January cycle + four payment categories + two notes
- [ ] Transfer/withdrawal bullets
- [ ] Zero ETNS strings in page data/view
- [ ] Hero image loads

- [ ] **Step 2: Responsive + nav**

- [ ] Mobile rail readable; pillars wrap
- [ ] Header Admissions → Admission Process hits page
- [ ] `/sitemap.xml` includes `/admissions/admission-process`
- [ ] `#process` anchor from hero works

- [ ] **Step 3: Done** when success criteria in the spec are met.

---

## Spec coverage self-check

| Spec requirement | Task |
|------------------|------|
| Route | Task 1 |
| Data content | Task 1 |
| Hero image + photo hero markup | Task 2 |
| Vision + pillars + rail + policy + transfer + CTA | Task 2 |
| Vertical rail + policy + CTA CSS | Task 3 |
| Branding / responsive / sitemap QA | Task 4 |

## Placeholder scan

No TBD steps. Hero download has an explicit failure path. Fee amounts are intentionally omitted (categories only).
