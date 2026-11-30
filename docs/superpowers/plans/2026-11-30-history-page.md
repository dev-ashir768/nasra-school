# History Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship a premium editorial `/about/history` page with full Nasra legacy content (origin, founder, timeline, brother, Kaniz, fun facts) that replaces the current 404.

**Architecture:** Register the route in `$pages`, put all copy and section markup in a single `history.php` view with small PHP data arrays, style with `.history-*` rules in `app.css`, and reuse existing `[data-animate]` reveals — no new JS libraries.

**Tech Stack:** PHP views, Tailwind CDN utilities, `public/assets/css/app.css`, existing Lenis + IntersectionObserver stack.

## Global Constraints

- Prefer “Nasra School” naming; keep Trust Act / 1950 registration facts where needed
- Full content: origin + founder + timeline + Zafrullah + Kaniz + fun facts
- Founder photo via `photo('home/founder.jpg')`; monograms for others — never `photo()` missing-file path boxes
- Brand: `#004D26` / `#FFCC00` / Montserrat / Source Sans 3; no purple, no card spam
- Reuse `data-animate`; honor `prefers-reduced-motion`
- No CMS, no timeline modal, no new animation libraries
- Spec: `docs/superpowers/specs/2026-11-30-history-page-design.md`
- `docs/` is gitignored — use `git add -f` only when committing plan/spec docs

## File map

| File | Responsibility |
| --- | --- |
| `app/routes.php` | Register `/about/history` in `$pages` |
| `app/views/pages/history.php` | Full page markup + `$timeline` / `$legacyFigures` / `$funFacts` |
| `public/assets/css/app.css` | `.history-*` timeline, monogram, facts, founder frame |

---

### Task 1: Register `/about/history` route

**Files:**
- Modify: `app/routes.php`

**Interfaces:**
- Consumes: existing `$pages` → `view()` loop and sitemap builder
- Produces: path `/about/history` → view `history`, title `History`, meta description string

- [ ] **Step 1: Add the page entry**

In `app/routes.php`, inside `$pages`, after the `/about` entry, add:

```php
    '/about/history' => ['history', 'History', 'From two rooms in 1949 to five campuses across Karachi — the story of Nasra School, founder Nasra Wazir Ali (S.I.), and a legacy of affordable excellence.'],
```

- [ ] **Step 2: Verify route wiring (expect missing view until Task 2)**

Run from repo root (PowerShell):

```powershell
php -r "require 'app/bootstrap.php';" 2>&1
# Or start server briefly after Task 2. For now:
Select-String -Path app/routes.php -Pattern "about/history"
```

Expected: one match for `/about/history` in `$pages`.

- [ ] **Step 3: Commit**

```bash
git add app/routes.php
git commit -m "feat: register About History route and SEO meta"
```

---

### Task 2: Build `history.php` markup and content

**Files:**
- Create: `app/views/pages/history.php`

**Interfaces:**
- Consumes: `e()`, `photo()`, `base_url()`, `asset()`, layout via `view()`
- Produces: sections with classes `history-hero`, `history-origin`, `history-founder`, `history-timeline`, `history-legacy`, `history-facts`, `history-cta`; timeline items `.history-timeline__item`; monogram `.history-mono`

- [ ] **Step 1: Create the view**

Create `app/views/pages/history.php` with this content (verbatim structure; keep copy as written):

```php
<?php
$timeline = [
    ['1949–1955', 'Beginnings on Bunder Road', 'Nasra School starts in Nasra Wazir Ali’s own home — 1A MES, Bungalow No. 2, Bunder Road, Karachi — teaching neighbourhood children alongside her daughter Shahnaz.'],
    ['1955–1957', 'Empress Market years', 'The school shifts to a small rental property behind Empress Market (the current locale of BMB School) while a permanent home is sought.'],
    ['1957', 'First permanent campus', 'The main campus is established at 55 Depot Lines, Saddar — the first lasting home of Nasra School.'],
    ['1963', 'Secondary school building', 'A Secondary School building is constructed to serve a growing student population.'],
    ['1980', 'Pre-Primary expansion', 'A new building for the Pre-Primary section is added to the Saddar campus.'],
    ['1981', 'Malir Campus', 'The Malir Campus opens as the second campus of Nasra School.'],
    ['1992', 'Korangi & Super Highway', 'The Korangi Campus is built under the supervision of Kaniz Wajid Khan. The Super Highway Campus opens as the fourth campus.'],
    ['2007', 'North Karachi Campus', 'The North Karachi Campus is established as the fifth campus of Nasra School.'],
];

$legacyFigures = [
    [
        'initials' => 'ZK',
        'name'     => 'Zafrullah Khan Malik',
        'years'    => '1919–1992',
        'eyebrow'  => 'WWII veteran · Muslim League activist',
        'copy'     => 'Born in Gorali near Gujrat on the River Chenab, Zafrullah Khan Malik — older brother of Nasra Wazir Ali — earned a BA from Government College, Lahore, and an LLB from Law College, Lahore (1941). He served as an Army officer in the Second World War, then worked as a Muslim League activist and student leader of the Muslim Students Federation in the struggle for Pakistan under Quaid-e-Azam.',
    ],
    [
        'initials' => 'KW',
        'name'     => 'Kaniz Wajid Khan',
        'years'    => '1920–2021',
        'eyebrow'  => 'Pioneer social worker · Former Nasra School trustee',
        'copy'     => 'Born in Kotwara, North India, Kaniz Sakina Wajid Khan overcame early orphanhood and later became a leading social worker — including service as Chief Welfare Officer in government. A former Nasra School trustee, she supervised construction of the Korangi Campus in 1992, extending the school’s reach into new communities.',
    ],
];

$funFacts = [
    ['1949 → 1965', 'From Froebel to Nasra', 'The school began as Froebel School, inspired by Friedrich Froebel’s kindergarten vision. It was officially renamed Nasra School in 1965.'],
    ['1957', 'The Neem Tree', 'The beloved neem in the Saddar courtyard dates to the campus acquisition year. Planted by Malik Wazir Ali, it still shades Nasrarians — a living marker of the school’s history.'],
    ['2012', 'Sitara-e-Imtiaz', 'Nasra Wazir Ali received the Sitara-e-Imtiaz on 23 March 2012 from President Asif Ali Zardari, recognising lifelong service to education.'],
    ['2015', 'A legacy continued', 'Shahnaz Wazir Ali, daughter of the founder, received the Sitara-e-Imtiaz for contributions to social and educational sectors in Pakistan.'],
];
?>

<!-- Hero -->
<section class="history-hero border-b border-muted/10 bg-surface-soft">
    <div class="container py-14 lg:py-20" data-animate="fade-up">
        <p class="eyebrow">About · History</p>
        <h1 class="section-title mt-4">Our History</h1>
        <p class="lead mt-4 max-w-2xl">
            From two rooms in a Karachi bungalow in 1949 to five purpose-built campuses — a story of courage, compassion, and education as a right.
        </p>
    </div>
</section>

<!-- Origin -->
<section class="history-origin bg-white py-16 lg:py-24">
    <div class="container max-w-3xl" data-animate="fade-up">
        <p class="eyebrow">Origins</p>
        <h2 class="section-title mt-4">Two rooms. One mission.</h2>
        <p class="body-text mt-6">
            Established in 1949 and registered in 1950 under the Trust Act of 1882, Nasra School began in a mere two rooms of Nasra Wazir Ali’s home. Born in the post-partition era from the need for neighbourhood schooling, it has grown into five large campuses — each carrying out the founder’s mission: affordable, high-quality English-medium education for children of underserved communities, bridging education and gender gaps across Pakistan.
        </p>
    </div>
</section>

<!-- Founder -->
<section class="history-founder overflow-hidden bg-surface-soft py-16 lg:py-24" aria-labelledby="founder-history-title">
    <div class="container grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="history-founder__photo lg:col-span-5" data-animate="fade-right">
            <div class="history-founder__frame">
                <?= photo('home/founder.jpg', 'Nasra Wazir Ali (S.I.), founder of Nasra School', 'h-full w-full object-[50%_28%] grayscale') ?>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow">Late founder</p>
            <h2 id="founder-history-title" class="section-title mt-4">Nasra Wazir Ali (S.I.)</h2>
            <p class="mt-2 text-sm font-medium text-muted">Pioneer educationalist · Humanitarian · Sitara-e-Imtiaz · 1922–2015</p>
            <p class="mt-3 font-script text-2xl text-primary/70 md:text-3xl">A child’s thinking, a nation’s hope</p>
            <div class="mt-6 space-y-4 body-text max-w-xl">
                <p>
                    Born on 28 May 1922, Nasra was the youngest daughter of Malik Maula Buksh of Goorali, Gujrat. She attended the village school her father built — often the only girl among thirty — then Lady McLagan High School in Lahore as a boarder, and graduated with Honours in English Literature from Lahore College for Women.
                </p>
                <p>
                    Marriage to Malik Wazir Ali of the Indian Civil Service brought years of travel and a widened sense of purpose. In February 1949, in a government bungalow on Bunder Road, she began teaching neighbourhood children with her daughter Shahnaz. Gratitude from families deepened the calling; rooms became classrooms; the family shifted into the garage. The following year Nasra School was registered as a not-for-profit to serve children of lower-income households.
                </p>
                <p>
                    After a ban on teaching from the home and a short stay near Empress Market (1955–57), the school found its first permanent campus at 55 Depot Lines, Saddar in 1957. Over the next decades thousands of students filled its halls, matric pathways grew, and teachers were formed in her shadow — concern, compassion, and an unyielding resolve to offer hope to the overlooked.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="history-timeline-section bg-white py-16 lg:py-24" aria-labelledby="timeline-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Growth</p>
            <h2 id="timeline-title" class="section-title mt-4">Campus timeline</h2>
            <p class="lead mt-4">Milestones from a living room classroom to five campuses across Karachi.</p>
        </div>

        <ol class="history-timeline mt-14 lg:mt-16">
            <?php foreach ($timeline as $i => [$year, $title, $copy]): ?>
                <li class="history-timeline__item" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                    <span class="history-timeline__marker" aria-hidden="true"></span>
                    <div class="history-timeline__body">
                        <p class="history-timeline__year"><?= e($year) ?></p>
                        <h3 class="history-timeline__title"><?= e($title) ?></h3>
                        <p class="history-timeline__copy"><?= e($copy) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Legacy figures -->
<section class="history-legacy bg-surface-soft py-16 lg:py-24" aria-labelledby="legacy-figures-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">People of the legacy</p>
            <h2 id="legacy-figures-title" class="section-title mt-4">Those who stood beside the work</h2>
        </div>

        <div class="mt-14 space-y-12 lg:space-y-16">
            <?php foreach ($legacyFigures as $i => $fig): ?>
                <article class="history-legacy__row<?= $i % 2 === 1 ? ' history-legacy__row--flip' : '' ?>" data-animate="fade-up" data-delay="<?= $i * 80 ?>">
                    <div class="history-legacy__mono" aria-hidden="true">
                        <span><?= e($fig['initials']) ?></span>
                    </div>
                    <div class="history-legacy__copy">
                        <p class="eyebrow"><?= e($fig['eyebrow']) ?></p>
                        <h3 class="title-sm mt-3"><?= e($fig['name']) ?></h3>
                        <p class="mt-1 text-sm font-medium text-muted"><?= e($fig['years']) ?></p>
                        <p class="body-text mt-4 max-w-xl"><?= e($fig['copy']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Fun facts -->
<section class="history-facts bg-white py-16 lg:py-24" aria-labelledby="facts-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Nasra notes</p>
            <h2 id="facts-title" class="section-title mt-4">History, in brief</h2>
        </div>

        <ul class="history-facts__grid mt-12">
            <?php foreach ($funFacts as $i => [$label, $title, $copy]): ?>
                <li class="history-facts__item" data-animate="fade-up" data-delay="<?= $i * 60 ?>">
                    <p class="history-facts__label"><?= e($label) ?></p>
                    <h3 class="history-facts__title"><?= e($title) ?></h3>
                    <p class="history-facts__copy"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- CTA -->
<section class="history-cta relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Continue the story</h2>
            <p class="mt-3 max-w-lg text-white/75">Explore our guiding principles, or return to About Us for mission, vision and values.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('about/guiding-principles') ?>" class="btn btn-accent">Guiding Principles <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Syntax check**

```powershell
php -l app/views/pages/history.php
```

Expected: `No syntax errors detected`

- [ ] **Step 3: Smoke the page**

```powershell
php -S 127.0.0.1:8765 -t public
# In another shell / browser: http://127.0.0.1:8765/about/history
# Stop the server when done
```

Expected: page renders (unstyled timeline OK until Task 3); founder image or branded photo helper; monograms for legacy figures; no 404.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/history.php
git commit -m "feat: add Nasra School History page content and structure"
```

---

### Task 3: History page CSS (premium editorial)

**Files:**
- Modify: `public/assets/css/app.css` (append a clear `/* ---------- History page ---------- */` block near other page sections)

**Interfaces:**
- Consumes: classes from Task 2
- Produces: readable timeline rail on mobile + desktop; monogram circles; fact grid; founder frame

- [ ] **Step 1: Add styles**

Append to `app.css`:

```css
/* ---------- History page ---------- */
.history-founder__frame {
    overflow: hidden;
    border-radius: 1.25rem;
    aspect-ratio: 4 / 5;
    background: #dfe4df;
    max-width: 28rem;
    margin-inline: auto;
}
@media (min-width: 1024px) {
    .history-founder__frame { margin-inline: 0; max-width: none; }
}
.history-founder__frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.history-timeline {
    list-style: none;
    margin: 0;
    padding: 0;
    position: relative;
    max-width: 42rem;
    margin-inline: auto;
}
.history-timeline::before {
    content: '';
    position: absolute;
    left: 0.55rem;
    top: 0.35rem;
    bottom: 0.35rem;
    width: 2px;
    background: linear-gradient(180deg, #FFCC00, rgba(0, 77, 38, 0.25));
}
@media (min-width: 768px) {
    .history-timeline::before { left: 0.7rem; }
}
.history-timeline__item {
    position: relative;
    display: grid;
    grid-template-columns: 1.5rem 1fr;
    gap: 1rem 1.25rem;
    padding-bottom: 2rem;
}
.history-timeline__item:last-child { padding-bottom: 0; }
.history-timeline__marker {
    width: 0.85rem;
    height: 0.85rem;
    margin-top: 0.35rem;
    border-radius: 999px;
    background: #FFCC00;
    box-shadow: 0 0 0 4px rgba(255, 204, 0, 0.2);
    z-index: 1;
}
.history-timeline__year {
    margin: 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #004D26;
}
.history-timeline__title {
    margin: 0.35rem 0 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #00331A;
}
.history-timeline__copy {
    margin: 0.5rem 0 0;
    color: #5C5C5C;
    line-height: 1.7;
    font-size: 0.98rem;
}

.history-legacy__row {
    display: grid;
    gap: 1.5rem;
    align-items: center;
}
@media (min-width: 768px) {
    .history-legacy__row {
        grid-template-columns: 7rem 1fr;
        gap: 2rem;
    }
    .history-legacy__row--flip {
        grid-template-columns: 1fr 7rem;
    }
    .history-legacy__row--flip .history-legacy__mono { order: 2; }
    .history-legacy__row--flip .history-legacy__copy { order: 1; text-align: right; }
    .history-legacy__row--flip .history-legacy__copy .body-text { margin-left: auto; }
    .history-legacy__row--flip .eyebrow { justify-content: flex-end; }
}
.history-legacy__mono {
    width: 6.5rem;
    height: 6.5rem;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: linear-gradient(145deg, #0A6B3A, #004D26 55%, #00331A);
    border: 3px solid rgba(255, 204, 0, 0.55);
    box-shadow: 0 0 0 6px rgba(255, 204, 0, 0.08);
}
.history-legacy__mono span {
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: 1.5rem;
    letter-spacing: 0.04em;
    color: #FFCC00;
}

.history-facts__grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 0;
    border-top: 1px solid rgba(0, 0, 0, 0.08);
}
@media (min-width: 768px) {
    .history-facts__grid {
        grid-template-columns: 1fr 1fr;
    }
}
.history-facts__item {
    padding: 1.75rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
}
@media (min-width: 768px) {
    .history-facts__item:nth-child(odd) { padding-right: 1.75rem; border-right: 1px solid rgba(0, 0, 0, 0.08); }
    .history-facts__item:nth-child(even) { padding-left: 1.75rem; }
}
.history-facts__label {
    margin: 0;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #004D26;
}
.history-facts__title {
    margin: 0.5rem 0 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: 1.125rem;
    color: #00331A;
}
.history-facts__copy {
    margin: 0.65rem 0 0;
    color: #5C5C5C;
    line-height: 1.7;
    font-size: 0.95rem;
}

@media (prefers-reduced-motion: reduce) {
    .history-timeline__marker { box-shadow: none; }
}
```

- [ ] **Step 2: Visual check**

Hard-refresh `/about/history` at ~375px and desktop.
Expected: yellow year dots on green/yellow rail; founder frame; monograms; 2×2 facts with rules; CTA buttons readable on dark band.

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/app.css
git commit -m "style: premium editorial styles for History page"
```

---

### Task 4: End-to-end verification

**Files:**
- Touch only if bugs found: `history.php`, `app.css`, `routes.php`

**Interfaces:**
- Consumes: Tasks 1–3 complete
- Produces: Spec success criteria satisfied

- [ ] **Step 1: Checklist**

| Criterion | Check |
| --- | --- |
| `/about/history` 200, not 404 | Browser or `curl -I` |
| Nav About → History works | Click header |
| About page “Read Our History” works | Click CTA |
| 8 timeline entries | Count `<li class="history-timeline__item">` |
| Founder photo (or intentional photo helper, not path box if file exists) | Visual |
| Legacy monograms ZK / KW | Visual |
| No “ETNS” in page body (except if accidentally left — prefer Nasra School) | Grep history.php |
| Sitemap includes `/about/history` | Open `/sitemap.xml` |
| Reduced motion: no broken layout | DevTools emulate |

```powershell
Select-String -Path app/views/pages/history.php -Pattern "ETNS|Education Trust"
curl.exe -s -o NUL -w "%{http_code}" http://127.0.0.1:8765/about/history
```

- [ ] **Step 2: Fix only real issues; commit if needed**

```bash
git add <files>
git commit -m "fix: polish History page edge cases"
```

- [ ] **Step 3: Done when checklist is green and working tree clean for these files**

---

## Spec coverage (self-review)

| Spec requirement | Task |
| --- | --- |
| Route + SEO | 1 |
| Hero, origin, founder, timeline, figures, facts, CTA | 2 |
| Editorial CSS / timeline / monogram / facts | 3 |
| Nasra School naming | 2 (+ grep in 4) |
| Monograms, no path placeholders for missing people photos | 2 |
| `data-animate` / reduced motion | 2, 3 |
| Success criteria verification | 4 |

No intentional TBD placeholders in steps.
