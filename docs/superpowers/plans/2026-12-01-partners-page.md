# Partners Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship `/community/partners` with live partnerships copy, five featured collaborations, a uniform soft-studio logo grid (logos from the old site), and a partner-contact CTA.

**Architecture:** Follow the Alumni hub pattern: route entry → `app/data/partners.php` content → `app/views/pages/partners.php` markup → `.partners-*` styles in `public/assets/css/app.css`. Logos live in `public/assets/images/partners/`; the view checks `is_file` and falls back to the partner name.

**Tech Stack:** PHP views (existing Router), site CSS (`app.css`), brand tokens `#004D26` / `#00331A` / `#FFCC00`, `data-animate` motion already used site-wide.

**Spec:** `docs/superpowers/specs/2026-12-01-partners-page-design.md`

## Global Constraints

- Always write **Nasra School** in user-facing copy — never ETNS / Education Trust Nasra School.
- Logo grid = soft studio tiles (white equal cells on light green-grey), not a green wall.
- Featured collaborations = editorial list (not cards).
- No partner detail pages, CMS, or new contact form in v1.
- This repo has no automated PHP test suite — verify with `php -l` and manual browser checks.
- Do not commit unless the user explicitly asks (or the execution session is told to commit).

---

## File map

| File | Responsibility |
|------|----------------|
| `app/routes.php` | Register `/community/partners` |
| `app/data/partners.php` | Intro, featured stories, logo inventory, contact |
| `app/views/pages/partners.php` | Page sections markup |
| `public/assets/css/app.css` | `.partners-*` styles |
| `public/assets/images/partners/*` | Logo image files |

---

### Task 1: Route + data file

**Files:**
- Modify: `app/routes.php` (add one `$pages` entry near `/community/alumni`)
- Create: `app/data/partners.php`

**Interfaces:**
- Consumes: existing `$pages` / `view()` routing pattern
- Produces: `$partnersIntro`, `$featuredCollaborations`, `$partnerLogos`, `$partnersContact` for the view

- [ ] **Step 1: Add the route**

In `app/routes.php`, inside `$pages`, add after the alumni entry:

```php
'/community/partners'      => ['partners', 'Partners', 'Nasra School partnerships — collaborations, mentors and sponsors creating learning experiences for students and teachers across Karachi.'],
'/community/alumni'        => ['alumni', 'Alumni', 'Notable Nasrarians, alumni voices, and how to register your interest in the Nasra School alumni network.'],
```

(Keep alumni as-is; only insert the partners line. Order can be partners then alumni to match header nav.)

- [ ] **Step 2: Create `app/data/partners.php` with full content**

```php
<?php
/**
 * Partners page content — intro, featured collaborations, logo inventory, contact.
 * Used by /community/partners.
 */

$partnersIntro = [
    'eyebrow' => 'Partnerships',
    'title'   => 'Forging meaningful collaborations',
    'paras'   => [
        'Nasra School frequently partners with reputable organizations to offer our students and teachers exciting new learning experiences — geared towards technological advancements as well as socioeconomic, environmental and health concerns prevalent in Pakistan today.',
        'We are grateful to all the organizations which have shared their knowledge, resources and time for mentoring our student body and faculty, equipping them with the tools for success in this fast-paced 21st century.',
    ],
];

$featuredCollaborations = [
    [
        'partner' => 'The British Council',
        'label'   => 'STEM career consultation',
        'blurb'   => 'Nasra School students visited the British Council, where female sailors of the British Royal Navy held a consultation on the benefits of pursuing STEM careers.',
    ],
    [
        'partner' => 'The English Access Microscholarship Program',
        'label'   => 'The Access Program',
        'blurb'   => 'Students participated in the Access Program, which aims to provide foundational English skills to learners aged 13–20 in their home countries.',
    ],
    [
        'partner' => 'Horizon Welfare Association',
        'label'   => 'Teacher training workshop',
        'blurb'   => 'Teachers took part in an informative training workshop organized by the Horizon Welfare Association, intended to equip them with 21st-century skills.',
    ],
    [
        'partner' => 'Community Advisory Welfare Services',
        'label'   => 'Landscape & tree plantation',
        'blurb'   => 'In line with the Green Pakistan Initiative, students were invited to plant trees at the Quaid’s Mausoleum. The field trip was organized by CAW Services.',
    ],
    [
        'partner' => 'Nestlé Pakistan',
        'label'   => 'Milo promotional activity',
        'blurb'   => 'A Milo promotional activity, courtesy of Nestlé Pakistan, was organized at one of our campuses — offering sports, games and beverage distribution to students.',
    ],
];

$partnerLogos = [
    ['name' => 'PAKOASIS', 'slug' => 'pakoasis'],
    ['name' => 'I Am Karachi', 'slug' => 'i-am-karachi'],
    ['name' => 'Dow University of Health Sciences', 'slug' => 'dow-university'],
    ['name' => 'K-Electric', 'slug' => 'k-electric'],
    ['name' => 'PakLibya', 'slug' => 'paklibya'],
    ['name' => 'The Hunar Foundation', 'slug' => 'hunar-foundation'],
    ['name' => 'ICS', 'slug' => 'ics'],
    ['name' => 'FrieslandCampina', 'slug' => 'frieslandcampina'],
    ['name' => 'USAID', 'slug' => 'usaid'],
    ['name' => 'UBL', 'slug' => 'ubl'],
    ['name' => 'iEARN Pakistan', 'slug' => 'iearn-pakistan'],
    ['name' => 'Charter for Compassion', 'slug' => 'charter-for-compassion'],
    ['name' => 'COMSATS', 'slug' => 'comsats'],
    ['name' => 'ISESCO', 'slug' => 'isesco'],
    ['name' => 'DAI', 'slug' => 'dai'],
    ['name' => 'DHL', 'slug' => 'dhl'],
    ['name' => 'Acumen Fund', 'slug' => 'acumen-fund'],
    ['name' => 'Bank Alfalah', 'slug' => 'bank-alfalah'],
    ['name' => 'Roche', 'slug' => 'roche'],
    ['name' => 'Mahvash & Jahangir Siddiqui Foundation', 'slug' => 'mjs-foundation'],
    ['name' => 'Nestlé MILO', 'slug' => 'nestle-milo'],
    ['name' => 'Karachi Youth Initiative', 'slug' => 'kyi'],
    ['name' => 'National Bank of Pakistan', 'slug' => 'nbp'],
    ['name' => 'Aahung', 'slug' => 'aahung'],
    ['name' => 'Oxford University Press', 'slug' => 'oxford-university-press'],
    ['name' => 'The Asia Foundation', 'slug' => 'asia-foundation'],
    ['name' => 'SPELT', 'slug' => 'spelt'],
    ['name' => 'Exchange for Change', 'slug' => 'exchange-for-change'],
    ['name' => 'Unilever', 'slug' => 'unilever'],
    ['name' => 'Pakistan Cricket Board', 'slug' => 'pcb'],
    ['name' => 'British Council', 'slug' => 'british-council'],
    ['name' => 'Dalda', 'slug' => 'dalda'],
    ['name' => 'Faysal Bank', 'slug' => 'faysal-bank'],
    ['name' => 'The Aga Khan University', 'slug' => 'aga-khan-university'],
    ['name' => 'Telenor', 'slug' => 'telenor'],
    ['name' => 'Right To Play', 'slug' => 'right-to-play'],
    ['name' => 'Standard Chartered', 'slug' => 'standard-chartered'],
    ['name' => 'SZABIST', 'slug' => 'szabist'],
];

$partnersContact = [
    'name'  => 'Ms. Sadaf Imam',
    'role'  => 'Manager, Communications & Resource Mobilization',
    'email' => 'sadaf.imam@nasraschool.edu.pk',
    'phone' => '021-32361313-4',
];
```

- [ ] **Step 3: Lint the data file**

Run:

```powershell
php -l "e:\nasraschool\app\data\partners.php"
php -l "e:\nasraschool\app\routes.php"
```

Expected: `No syntax errors detected` for both.

- [ ] **Step 4: Commit (only if user asked)**

```bash
git add app/routes.php app/data/partners.php
git commit -m "$(cat <<'EOF'
Add partners route and page content data.

EOF
)"
```

---

### Task 2: Page view markup

**Files:**
- Create: `app/views/pages/partners.php`

**Interfaces:**
- Consumes: `$partnersIntro`, `$featuredCollaborations`, `$partnerLogos`, `$partnersContact` from `app/data/partners.php`
- Produces: renderable partners page (styles may be incomplete until Task 3)

- [ ] **Step 1: Create `app/views/pages/partners.php`**

```php
<?php
require APP_PATH . '/data/partners.php';

foreach ($partnerLogos as &$logo) {
    $candidates = [
        $logo['slug'] . '.png',
        $logo['slug'] . '.webp',
        $logo['slug'] . '.jpg',
        $logo['slug'] . '.jpeg',
        $logo['slug'] . '.svg',
    ];
    $logo['file'] = null;
    foreach ($candidates as $file) {
        if (is_file(PUBLIC_PATH . '/assets/images/partners/' . $file)) {
            $logo['file'] = $file;
            break;
        }
    }
}
unset($logo);

$mailHref = 'mailto:' . $partnersContact['email']
    . '?subject=' . rawurlencode('Partnership enquiry — Nasra School');
$telHref = 'tel:' . preg_replace('/[^\d+]/', '', str_replace('-', '', $partnersContact['phone']));
?>

<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">Community · Partners</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Meaningful collaborations</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Reputable organizations sharing knowledge, resources and time — so Nasra School students and teachers thrive in a fast-paced world.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>STEM</span>
            <span>English</span>
            <span>Environment</span>
            <span>Mentorship</span>
        </div>
        <div class="mt-8" data-animate="fade-up" data-delay="280">
            <a href="#partner-with-us" class="btn btn-accent">Partner with us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="partners-intro bg-white py-16 lg:py-20" aria-labelledby="partners-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($partnersIntro['eyebrow']) ?></p>
            <h2 id="partners-intro-title" class="section-title mt-4"><?= e($partnersIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($partnersIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="partners-featured py-16 lg:py-20" aria-labelledby="partners-featured-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Featured collaborations</p>
            <h2 id="partners-featured-title" class="section-title mt-4">Learning beyond the classroom</h2>
            <p class="lead mt-4">Recent partnerships that brought new skills, awareness and opportunity to our campuses.</p>
        </div>

        <ul class="partners-list mt-12">
            <?php foreach ($featuredCollaborations as $i => $item): ?>
                <li class="partners-list__row" data-animate="fade-up" data-delay="<?= (int) min($i * 40, 200) ?>">
                    <div class="partners-list__meta">
                        <h3 class="partners-list__partner"><?= e($item['partner']) ?></h3>
                        <p class="partners-list__label"><?= e($item['label']) ?></p>
                    </div>
                    <p class="partners-list__blurb"><?= e($item['blurb']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="partners-logos py-16 lg:py-20" aria-labelledby="partners-logos-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Our partners</p>
            <h2 id="partners-logos-title" class="section-title mt-4">Organizations we work with</h2>
            <p class="lead mt-4">A network of institutions, foundations and companies supporting Nasra School students and teachers.</p>
        </div>

        <ul class="partners-grid mt-12">
            <?php foreach ($partnerLogos as $i => $logo): ?>
                <li class="partners-grid__tile" data-animate="fade-up" data-delay="<?= (int) min($i * 20, 240) ?>">
                    <?php if ($logo['file']): ?>
                        <img
                            src="<?= e(asset('images/partners/' . $logo['file'])) ?>"
                            alt="<?= e($logo['name']) ?>"
                            class="partners-grid__img"
                            loading="lazy"
                            decoding="async"
                        >
                    <?php else: ?>
                        <span class="partners-grid__name"><?= e($logo['name']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section id="partner-with-us" class="partners-cta" aria-labelledby="partners-cta-title">
    <div class="container partners-cta__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Partner with us</p>
        <h2 id="partners-cta-title" class="section-title mt-4 !text-white">Speak, mentor, sponsor or visit</h2>
        <p class="partners-cta__lede">
            For information on partnering with Nasra School as a speaker, mentor or sponsor of our students and teachers, organizing a workplace or landmark visit, or supporting our ongoing initiatives, please contact:
        </p>
        <div class="partners-cta__person">
            <p class="partners-cta__name"><?= e($partnersContact['name']) ?></p>
            <p class="partners-cta__role"><?= e($partnersContact['role']) ?></p>
            <p class="partners-cta__detail">
                <a href="<?= e($mailHref) ?>"><?= e($partnersContact['email']) ?></a>
            </p>
            <p class="partners-cta__detail">
                Head Office:
                <a href="<?= e($telHref) ?>"><?= e($partnersContact['phone']) ?></a>
            </p>
        </div>
        <div class="partners-cta__actions">
            <a href="<?= e($mailHref) ?>" class="btn btn-accent">
                Email <?= e($partnersContact['name']) ?>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Lint the view**

Run:

```powershell
php -l "e:\nasraschool\app\views\pages\partners.php"
```

Expected: `No syntax errors detected`

- [ ] **Step 3: Smoke-check the route in the browser**

Open `/community/partners` on the local site. Expected: page loads (unstyled or partially styled sections OK); no PHP errors; hero + five stories + name tiles + CTA visible.

- [ ] **Step 4: Commit (only if user asked)**

```bash
git add app/views/pages/partners.php
git commit -m "$(cat <<'EOF'
Add partners page view with hero, stories, logos and CTA.

EOF
)"
```

---

### Task 3: Partners CSS (editorial list + soft studio grid + CTA)

**Files:**
- Modify: `public/assets/css/app.css` (append a new `/* ---------- Partners ---------- */` block after the Alumni hub styles, near `.alumni-hub-register__actions`)

**Interfaces:**
- Consumes: class names from `partners.php` (`.partners-list*`, `.partners-grid*`, `.partners-cta*`)
- Produces: finished visual treatment matching approved design

- [ ] **Step 1: Append partners styles to `app.css`**

```css
/* ---------- Partners ---------- */
.partners-featured {
    background: #fff;
}
.partners-list {
    list-style: none;
    margin: 0;
    padding: 0;
    border-top: 1px solid #d7e3db;
}
.partners-list__row {
    display: grid;
    gap: 0.75rem 1.5rem;
    padding: 1.35rem 0;
    border-bottom: 1px solid #d7e3db;
}
@media (min-width: 768px) {
    .partners-list__row {
        grid-template-columns: minmax(12rem, 16rem) 1fr;
        align-items: start;
        gap: 1.5rem 2rem;
    }
}
.partners-list__partner {
    margin: 0;
    font-family: var(--font-display, inherit);
    font-size: 1.05rem;
    font-weight: 700;
    color: #00331A;
    line-height: 1.35;
}
.partners-list__label {
    margin: 0.35rem 0 0;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0A6B3A;
}
.partners-list__blurb {
    margin: 0;
    font-size: 1rem;
    line-height: 1.7;
    color: #5C5C5C;
}

.partners-logos {
    background: #f4f7f5;
}
.partners-grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem;
}
@media (min-width: 640px) {
    .partners-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.9rem; }
}
@media (min-width: 768px) {
    .partners-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
@media (min-width: 1024px) {
    .partners-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1rem; }
}
@media (min-width: 1280px) {
    .partners-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
}
.partners-grid__tile {
    display: grid;
    place-items: center;
    min-height: 5.5rem;
    padding: 1rem 0.85rem;
    background: #fff;
    border: 1px solid #e3ebe6;
    border-radius: 12px;
    text-align: center;
}
.partners-grid__img {
    display: block;
    max-width: 100%;
    max-height: 3rem;
    width: auto;
    height: auto;
    object-fit: contain;
}
.partners-grid__name {
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.35;
    color: #00331A;
    letter-spacing: 0.01em;
}

.partners-cta {
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
    color: #fff;
    padding: clamp(3.5rem, 8vw, 5rem) 0;
    position: relative;
    overflow: hidden;
}
.partners-cta::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #FFCC00 28%, #FFCC00 72%, transparent);
}
.partners-cta__panel {
    position: relative;
    max-width: 40rem;
}
.partners-cta__lede {
    margin: 1rem 0 0;
    max-width: 34rem;
    font-size: 1.02rem;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.75);
}
.partners-cta__person {
    margin-top: 1.5rem;
}
.partners-cta__name {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
}
.partners-cta__role {
    margin: 0.25rem 0 0;
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.7);
}
.partners-cta__detail {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}
.partners-cta__detail a {
    color: #FFCC00;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.partners-cta__detail a:hover {
    color: #fff;
}
.partners-cta__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.75rem;
}
```

- [ ] **Step 2: Visual check**

Open `/community/partners`:
- Featured rows use hairline dividers and two columns on desktop
- Logo tiles are equal white cells on `#f4f7f5`
- CTA matches Alumni register band feel (green + yellow accent line)
- No ETNS wording visible

- [ ] **Step 3: Commit (only if user asked)**

```bash
git add public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Style partners editorial list, logo grid and CTA.

EOF
)"
```

---

### Task 4: Fetch and wire partner logos

**Files:**
- Create: `public/assets/images/partners/` (directory + image files)
- Optionally tweak: `app/data/partners.php` only if a slug must change to match a downloaded filename

**Interfaces:**
- Consumes: `$partnerLogos[*]['slug']` from Task 1
- Produces: image files so the view’s `is_file` loop finds logos

- [ ] **Step 1: Create the images directory**

```powershell
New-Item -ItemType Directory -Force -Path "e:\nasraschool\public\assets\images\partners"
```

- [ ] **Step 2: Discover logo URLs on the legacy site**

Inspect the old partnerships / homepage HTML for partner `<img>` sources (WordPress uploads). Prefer:

1. View page source / network on https://nasraschool.edu.pk/partnerships/ and related pages that still show the green logo wall
2. Match filenames or alt text to the `$partnerLogos` inventory
3. Download into `public/assets/images/partners/{slug}.{ext}` using the exact slugs from Task 1

Example PowerShell download pattern (replace URL and slug per logo):

```powershell
Invoke-WebRequest -Uri "https://nasraschool.edu.pk/wp-content/uploads/..../british-council.png" `
  -OutFile "e:\nasraschool\public\assets\images\partners\british-council.png"
```

If a logo cannot be found or is low quality, leave it missing — the name fallback is intentional.

- [ ] **Step 3: Normalize presentation (no Photoshop required)**

- Prefer PNG/WebP with transparency when available
- Do not crop logos to different tile sizes in assets — CSS `max-height: 3rem` + `object-fit: contain` handles uniformity
- Skip huge originals if needed by re-saving reasonably sized files (e.g. max ~600px wide)

- [ ] **Step 4: Verify fallbacks and hits**

Reload `/community/partners`:
- Logos that downloaded appear inside white tiles
- Missing logos show partner names in the same tile size
- Grid alignment stays even (no oversized Hunar-style outliers)

- [ ] **Step 5: Commit assets (only if user asked)**

```bash
git add public/assets/images/partners app/data/partners.php
git commit -m "$(cat <<'EOF'
Add partner logos with name fallback for missing assets.

EOF
)"
```

---

### Task 5: Final QA pass

**Files:**
- Touch only if QA finds copy/CSS bugs: `partners.php`, `partners` data, `app.css`

- [ ] **Step 1: Brand + content checklist**

Confirm on the live local page:
- [ ] Title reads “Meaningful collaborations”
- [ ] Zero ETNS / Education Trust Nasra School strings
- [ ] Five featured collaborations present
- [ ] Contact block shows Ms. Sadaf Imam, email, Head Office phone
- [ ] Mailto and tel links work

- [ ] **Step 2: Responsive checklist**

- [ ] Mobile: featured list stacks; logo grid ~2 columns
- [ ] Tablet: ~3–4 logo columns
- [ ] Desktop: ~5–6 logo columns; featured two-column rows
- [ ] Hero CTA scrolls to `#partner-with-us`

- [ ] **Step 3: Nav + sitemap**

- [ ] Header Community → Partners hits this page
- [ ] `/sitemap.xml` includes `/community/partners` (via `$pages`)

- [ ] **Step 4: Done criteria**

Page matches the approved spec: community-hub structure, soft studio logo tiles, editorial featured list, partner CTA.

---

## Spec coverage self-check

| Spec requirement | Task |
|------------------|------|
| Route `/community/partners` | Task 1 |
| Data file with intro / stories / logos / contact | Task 1 |
| Dark hero + intro + featured + logos + CTA | Task 2 |
| Soft studio tiles CSS | Task 3 |
| Editorial list CSS | Task 3 |
| Partner CTA band | Task 2–3 |
| Pull logos from old site + fallbacks | Task 4 |
| Nasra School branding only | Tasks 1–2, 5 |
| Responsive / a11y / sitemap | Tasks 2–3, 5 |

## Placeholder scan

No TBD / “implement later” steps. Logo download uses concrete slug mapping and an explicit fallback path when WordPress assets are missing.
