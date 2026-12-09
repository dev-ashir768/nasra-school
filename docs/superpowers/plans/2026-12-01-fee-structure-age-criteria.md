# Fee Structure + Age Criteria Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship `/admissions/fee-structure` and `/admissions/age-criteria` with shared photo hero, soft studio fee/age boards, and cross-linked admissions CTAs.

**Architecture:** Two routes/views/data files; one shared hero asset; shared `.adm-fee-*` / `.adm-age-*` CSS after Admission Schedule styles. Mirror Admission Process/Schedule patterns (`fac-hero-media`, green CTA).

**Tech Stack:** PHP views, `app.css`, brand tokens, `photo()`, `config('contact.*')`.

**Spec:** `docs/superpowers/specs/2026-12-01-fee-structure-age-criteria-design.md`

## Global Constraints

- **Nasra School** only — never ETNS / Education Trust Nasra School.
- Soft studio boards — not dense WordPress tables as primary UI, not SaaS card grids.
- Amounts exact as live AY 2026–2027 figures in the spec.
- No online payment / fee calculator / PDF.
- `php -l` + manual checks; no PHPUnit.
- Do not commit unless the user asks.

---

## File map

| File | Role |
|------|------|
| `app/routes.php` | Both routes |
| `app/data/fee-structure.php` | Fee content |
| `app/data/age-criteria.php` | Age content |
| `app/views/pages/fee-structure.php` | Fee page |
| `app/views/pages/age-criteria.php` | Age page |
| `public/assets/css/app.css` | Styles |
| `public/assets/images/admissions/fee-age-hero.jpg` | Shared hero |

---

### Task 1: Routes + data files

**Files:**
- Modify: `app/routes.php`
- Create: `app/data/fee-structure.php`, `app/data/age-criteria.php`

- [ ] **Step 1: Routes** (near other admissions routes)

```php
'/admissions/fee-structure' => ['fee-structure', 'Fee Structure', 'Nasra School fee structure for Academic Year 2026–2027 — monthly tuition, admission charges and annual fees.'],
'/admissions/age-criteria'  => ['age-criteria', 'Age Criteria', 'Nasra School age criteria for Nursery, Class 1 and Class 6 admissions — eligibility at the time of admission.'],
```

- [ ] **Step 2: `app/data/fee-structure.php`**

```php
<?php
/**
 * Fee Structure page — Academic Year 2026–2027.
 * Used by /admissions/fee-structure.
 */

$feeIntro = [
    'eyebrow' => 'Academic Year 2026–2027',
    'title'   => 'Affordable quality education',
    'paras'   => [
        'Nasra School maintains an affordable fee structure to make quality education accessible to students from diverse backgrounds.',
    ],
];

$feeTuition = [
    'label'  => 'Standard monthly tuition',
    'amount' => '5,800',
    'note'   => 'May vary slightly by campus and grade.',
];

$feeAdmissionCharges = [
    ['label' => 'Admission Fee', 'amount' => '10,000'],
    ['label' => 'Security Deposit (Refundable)', 'amount' => '5,000'],
    ['label' => 'Application Form', 'amount' => '500'],
    ['label' => 'Transfer Certificate', 'amount' => '1,000'],
];

$feeAdmissionNote = 'Higher Secondary admission fee and security deposit may differ.';

$feeAnnual = [
    ['level' => 'Pre-Primary', 'amount' => '12,000'],
    ['level' => 'Primary / Secondary', 'amount' => '5,200'],
    ['level' => 'Higher Secondary', 'amount' => '15,000'],
];
```

- [ ] **Step 3: `app/data/age-criteria.php`**

```php
<?php
/**
 * Age Criteria page.
 * Used by /admissions/age-criteria.
 */

$ageIntro = [
    'eyebrow' => 'Eligibility',
    'title'   => 'Age criteria for entry',
    'paras'   => [
        'Students must meet the age eligibility criteria at the time of admission.',
    ],
];

$ageBands = [
    [
        'level' => 'Pre-Primary',
        'class' => 'Nursery',
        'age'   => '2.5 – 3.5 years',
    ],
    [
        'level' => 'Primary',
        'class' => 'Class 1',
        'age'   => '5.5 – 6.5 years',
    ],
    [
        'level' => 'Secondary',
        'class' => 'Class 6',
        'age'   => '10.5 – 11.5 years',
    ],
];
```

- [ ] **Step 4: Lint both data files + routes**

```powershell
php -l "e:\nasraschool\app\data\fee-structure.php"
php -l "e:\nasraschool\app\data\age-criteria.php"
php -l "e:\nasraschool\app\routes.php"
```

- [ ] **Step 5: Commit only if user asked**

---

### Task 2: Shared hero + both views

**Files:**
- Create: `public/assets/images/admissions/fee-age-hero.jpg`
- Create: `app/views/pages/fee-structure.php`, `app/views/pages/age-criteria.php`

- [ ] **Step 1: Download hero**

```powershell
New-Item -ItemType Directory -Force -Path "e:\nasraschool\public\assets\images\admissions" | Out-Null
Invoke-WebRequest -Uri "https://nasraschool.edu.pk/wp-content/uploads/2026/03/HUS09197-1-scaled.jpg" `
  -OutFile "e:\nasraschool\public\assets\images\admissions\fee-age-hero.jpg"
```

Stop if download fails — no fake binary.

- [ ] **Step 2: `app/views/pages/fee-structure.php`**

```php
<?php
require APP_PATH . '/data/fee-structure.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Fee structure enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/fee-age-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Fees</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Fee Structure</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Academic Year 2026–2027 — transparent tuition, admission and annual charges designed to keep quality education within reach.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>AY 2026–27</span>
            <span>PKR</span>
            <span>All campuses</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#tuition" class="btn btn-accent">View tuition <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('admissions/age-criteria') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Age Criteria</a>
        </div>
    </div>
</section>

<section class="adm-fee-intro bg-white py-16 lg:py-20" aria-labelledby="fee-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($feeIntro['eyebrow']) ?></p>
            <h2 id="fee-intro-title" class="section-title mt-4"><?= e($feeIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <?php foreach ($feeIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="tuition" class="adm-fee-tuition py-16 lg:py-20" aria-labelledby="fee-tuition-title">
    <div class="container">
        <div class="adm-fee-spotlight" data-animate="fade-up">
            <p class="adm-fee-spotlight__label"><?= e($feeTuition['label']) ?></p>
            <p class="adm-fee-spotlight__amount"><span class="adm-fee-spotlight__currency">Rs.</span> <?= e($feeTuition['amount']) ?></p>
            <p class="adm-fee-spotlight__period">per month</p>
            <p class="adm-fee-spotlight__note"><?= e($feeTuition['note']) ?></p>
        </div>
        <h2 id="fee-tuition-title" class="sr-only">Standard monthly tuition</h2>
    </div>
</section>

<section class="adm-fee-boards bg-white py-16 lg:py-20" aria-labelledby="fee-admission-title">
    <div class="container grid gap-10 lg:grid-cols-2">
        <div data-animate="fade-up">
            <p class="eyebrow">One-time &amp; admin</p>
            <h2 id="fee-admission-title" class="section-title mt-4">Admission charges</h2>
            <ul class="adm-fee-rows mt-8">
                <?php foreach ($feeAdmissionCharges as $row): ?>
                    <li class="adm-fee-rows__item">
                        <span class="adm-fee-rows__label"><?= e($row['label']) ?></span>
                        <span class="adm-fee-rows__amount">Rs. <?= e($row['amount']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="adm-fee-note mt-6"><?= e($feeAdmissionNote) ?></p>
        </div>
        <div data-animate="fade-up" data-delay="80">
            <p class="eyebrow">Yearly</p>
            <h2 id="fee-annual-title" class="section-title mt-4">Annual charges</h2>
            <ul class="adm-fee-rows mt-8" aria-labelledby="fee-annual-title">
                <?php foreach ($feeAnnual as $row): ?>
                    <li class="adm-fee-rows__item">
                        <span class="adm-fee-rows__label"><?= e($row['level']) ?></span>
                        <span class="adm-fee-rows__amount">Rs. <?= e($row['amount']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="adm-fee-cta" aria-labelledby="fee-cta-title">
    <div class="container adm-fee-cta__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Questions about fees</p>
        <h2 id="fee-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
        <p class="adm-fee-cta__lede">Confirm campus-specific details, or check age eligibility before you apply.</p>
        <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
            <p class="adm-fee-cta__detail">
                <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                    <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                <?php endif; ?>
                <?php if ($contactEmail !== ''): ?>
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                    <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <div class="adm-fee-cta__actions">
            <a href="<?= base_url('admissions/age-criteria') ?>" class="btn btn-accent">Age Criteria <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: `app/views/pages/age-criteria.php`**

```php
<?php
require APP_PATH . '/data/age-criteria.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Age criteria enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/fee-age-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Age</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Age Criteria</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Clear entry ages for Nursery, Class 1 and Class 6 — checked at the time of admission.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Nursery</span>
            <span>Class 1</span>
            <span>Class 6</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#ages" class="btn btn-accent">View age bands <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Fee Structure</a>
        </div>
    </div>
</section>

<section class="adm-age-intro bg-white py-16 lg:py-20" aria-labelledby="age-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($ageIntro['eyebrow']) ?></p>
            <h2 id="age-intro-title" class="section-title mt-4"><?= e($ageIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <?php foreach ($ageIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="ages" class="adm-age-bands py-16 lg:py-20" aria-labelledby="age-bands-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Entry points</p>
            <h2 id="age-bands-title" class="section-title mt-4">Age requirements</h2>
        </div>
        <ul class="adm-age-grid mt-12">
            <?php foreach ($ageBands as $i => $band): ?>
                <li class="adm-age-card" data-animate="fade-up" data-delay="<?= (int) min($i * 80, 240) ?>">
                    <p class="adm-age-card__level"><?= e($band['level']) ?></p>
                    <h3 class="adm-age-card__class"><?= e($band['class']) ?></h3>
                    <p class="adm-age-card__age"><?= e($band['age']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="adm-age-note mt-10" data-animate="fade-up">Students must meet the age eligibility criteria at the time of admission.</p>
    </div>
</section>

<section class="adm-age-cta" aria-labelledby="age-cta-title">
    <div class="container adm-age-cta__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Next step</p>
        <h2 id="age-cta-title" class="section-title mt-4 !text-white">Plan your application</h2>
        <p class="adm-age-cta__lede">Review fees for AY 2026–27, or contact Nasra School for campus guidance.</p>
        <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
            <p class="adm-age-cta__detail">
                <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                    <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                <?php endif; ?>
                <?php if ($contactEmail !== ''): ?>
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                    <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <div class="adm-age-cta__actions">
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-accent">Fee Structure <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
```

If project has no `.sr-only` utility, add the visually-hidden rules in Task 3 CSS (or use an existing site class). Prefer existing Tailwind `sr-only` if available.

- [ ] **Step 4: Lint + smoke both URLs**

```powershell
php -l "e:\nasraschool\app\views\pages\fee-structure.php"
php -l "e:\nasraschool\app\views\pages\age-criteria.php"
```

- [ ] **Step 5: Commit only if user asked**

---

### Task 3: Shared CSS

**Files:** Modify `public/assets/css/app.css` (append after Admission Schedule)

- [ ] **Step 1: Append**

```css
/* ---------- Fee Structure + Age Criteria ---------- */
.adm-fee-tuition,
.adm-age-bands {
    background: #f4f7f5;
}
#tuition,
#ages {
    scroll-margin-top: 9rem;
}

.adm-fee-spotlight {
    max-width: 32rem;
    margin-inline: auto;
    text-align: center;
    background: #fff;
    border: 1px solid #e3ebe6;
    border-radius: 16px;
    padding: 2rem 1.5rem;
}
.adm-fee-spotlight__label {
    margin: 0;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0A6B3A;
}
.adm-fee-spotlight__amount {
    margin: 0.75rem 0 0;
    font-size: clamp(2.5rem, 6vw, 3.5rem);
    font-weight: 800;
    color: #00331A;
    line-height: 1;
    font-variant-numeric: tabular-nums;
}
.adm-fee-spotlight__currency {
    font-size: 0.45em;
    font-weight: 700;
    margin-right: 0.15em;
    vertical-align: super;
}
.adm-fee-spotlight__period {
    margin: 0.5rem 0 0;
    font-size: 1rem;
    color: #5C5C5C;
}
.adm-fee-spotlight__note {
    margin: 1rem 0 0;
    font-size: 0.92rem;
    color: #5C5C5C;
    line-height: 1.55;
}

.adm-fee-rows {
    list-style: none;
    margin: 0;
    padding: 0;
    border: 1px solid #e3ebe6;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
}
.adm-fee-rows__item {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    align-items: baseline;
    padding: 0.95rem 1.1rem;
    border-bottom: 1px solid #e3ebe6;
}
.adm-fee-rows__item:last-child {
    border-bottom: 0;
}
.adm-fee-rows__label {
    font-weight: 600;
    color: #00331A;
    font-size: 0.98rem;
}
.adm-fee-rows__amount {
    font-weight: 700;
    color: #004D26;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.adm-fee-note {
    margin: 0;
    padding: 0.85rem 1rem;
    border-left: 3px solid #FFCC00;
    background: #fffdf3;
    color: #5C5C5C;
    font-size: 0.92rem;
    line-height: 1.6;
}

.adm-age-grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 1rem;
}
@media (min-width: 768px) {
    .adm-age-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.25rem;
    }
}
.adm-age-card {
    background: #fff;
    border: 1px solid #e3ebe6;
    border-radius: 14px;
    padding: 1.5rem 1.25rem;
    text-align: center;
}
.adm-age-card__level {
    margin: 0;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0A6B3A;
}
.adm-age-card__class {
    margin: 0.55rem 0 0;
    font-size: 1.35rem;
    font-weight: 700;
    color: #00331A;
}
.adm-age-card__age {
    margin: 0.75rem 0 0;
    font-size: 1.05rem;
    font-weight: 600;
    color: #004D26;
}
.adm-age-note {
    margin: 0 auto;
    max-width: 40rem;
    text-align: center;
    padding: 0.85rem 1rem;
    border-left: 3px solid #FFCC00;
    background: #fffdf3;
    color: #5C5C5C;
    font-size: 0.95rem;
    line-height: 1.6;
}

.adm-fee-cta,
.adm-age-cta {
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
    color: #fff;
    padding: clamp(3.5rem, 8vw, 5rem) 0;
    position: relative;
    overflow: hidden;
}
.adm-fee-cta::before,
.adm-age-cta::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #FFCC00 28%, #FFCC00 72%, transparent);
}
.adm-fee-cta__panel,
.adm-age-cta__panel {
    position: relative;
    max-width: 42rem;
}
.adm-fee-cta__lede,
.adm-age-cta__lede {
    margin: 1rem 0 0;
    max-width: 34rem;
    font-size: 1.02rem;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.75);
}
.adm-fee-cta__detail,
.adm-age-cta__detail {
    margin: 1.15rem 0 0;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}
.adm-fee-cta__detail a,
.adm-age-cta__detail a {
    color: #FFCC00;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.adm-fee-cta__detail a:hover,
.adm-age-cta__detail a:hover {
    color: #fff;
}
.adm-fee-cta__actions,
.adm-age-cta__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.75rem;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
```

Only add `.sr-only` if not already defined in the project.

- [ ] **Step 2: Visual check both pages**
- [ ] **Step 3: Commit only if user asked**

---

### Task 4: Final QA

- [ ] Fee page: H1, Rs. 5,800, four admission charges, three annual, HSSC note, no ETNS  
- [ ] Age page: three bands with exact ages, eligibility note  
- [ ] Shared hero loads on both  
- [ ] Nav + sitemap for both routes  
- [ ] Cross-links + Contact + Admission Process  
- [ ] `#tuition` / `#ages` clear sticky header (`scroll-margin-top: 9rem`)  
- [ ] Mobile stacks boards/bands cleanly  

---

## Spec coverage

| Spec | Task |
|------|------|
| Routes + data | 1 |
| Hero + both views | 2 |
| Soft board CSS | 3 |
| QA | 4 |
