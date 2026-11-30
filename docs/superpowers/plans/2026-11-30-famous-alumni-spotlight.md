# Famous Alumni Spotlight + Motion Polish Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a prestige Notable Nasrarians spotlight on the homepage (after Campus Life), replace the mosaic rotating logo with a one-shot accent ring crest, and keep Voices of Nasra unchanged.

**Architecture:** Data + markup live in `home.php`. Spotlight and crest styles land in `app.css`. Controllers for auto-advance and one-shot ring draw land in `app.js`, matching existing jQuery + IntersectionObserver patterns. Optional alumni JPGs under `public/assets/images/alumni/`; missing files render branded monograms (do not use `photo()` for alumni — its missing-file placeholder shows a path string).

**Tech Stack:** PHP views, Tailwind CDN utility classes, `public/assets/css/app.css`, jQuery + Lenis already on the page — no new libraries.

## Global Constraints

- Placement: Campus Life → Famous Alumni → Video
- Keep Voices of Nasra section untouched
- 8 official notable alumni with `slug`, `name`, `role`, `field`
- Photos optional at `public/assets/images/alumni/{slug}.jpg`; else monogram initials
- Mosaic: remove continuous spin; static crest + yellow ring draws ~270° once on scroll
- Motion: `cubic-bezier(.16, 1, .3, 1)` / `--ease-out`; respect `prefers-reduced-motion`
- No new JS libraries; no `/alumni` page; `docs/` is gitignored — use `git add -f` for plan/spec commits only when asked
- Spec: `docs/superpowers/specs/2026-11-30-famous-alumni-spotlight-design.md`

## File map

| File | Responsibility |
| --- | --- |
| `app/views/pages/home.php` | `$notableAlumni` data; spotlight markup; mosaic crest SVG ring markup |
| `public/assets/css/app.css` | `.alumni-spotlight*`; mosaic crest ring; remove `mosaicLogoSpin` |
| `public/assets/js/app.js` | `[data-alumni-spotlight]` controller; mosaic ring IntersectionObserver |
| `public/assets/images/alumni/` | Optional portrait JPGs (may stay empty) |

---

### Task 1: Mosaic crest — kill spin, add one-shot ring

**Files:**
- Modify: `app/views/pages/home.php` (`.ss-mosaic__logo` block ~289–291)
- Modify: `public/assets/css/app.css` (`.ss-mosaic__logo` ~493–516)
- Modify: `public/assets/js/app.js` (add crest observer near other IntersectionObserver blocks)

**Interfaces:**
- Consumes: existing `.ss-mosaic__logo` wrapper and logo.webp
- Produces: `.ss-mosaic__logo.is-drawn` class when ring animation should complete; SVG `.ss-mosaic__ring` with `stroke-dasharray`/`stroke-dashoffset`

- [ ] **Step 1: Update mosaic logo markup**

In `home.php`, replace the logo div with crest + SVG ring:

```php
                <div class="ss-mosaic__logo" aria-hidden="true" data-mosaic-crest>
                    <svg class="ss-mosaic__ring" viewBox="0 0 100 100" focusable="false">
                        <circle cx="50" cy="50" r="46" fill="none" pathLength="100" />
                    </svg>
                    <img src="<?= asset('images/branding/logo.webp') ?>" alt="" width="96" height="96" loading="lazy" decoding="async">
                </div>
```

- [ ] **Step 2: Replace spin CSS with crest + ring styles**

In `app.css`, replace the block from `/* Rotating Nasra logo...` through the reduced-motion rule for `.ss-mosaic__logo img` with:

```css
/* Static Nasra crest + one-shot accent ring in mosaic center */
.ss-mosaic__logo {
    position: absolute;
    left: 50%;
    top: 50%;
    z-index: 3;
    width: clamp(3.25rem, 18%, 5.5rem);
    height: clamp(3.25rem, 18%, 5.5rem);
    transform: translate(-50%, -50%);
    pointer-events: none;
    opacity: 0;
    transition: opacity .7s var(--ease-out);
}
.ss-mosaic__logo.is-drawn,
.js-no-crest-anim .ss-mosaic__logo {
    opacity: 1;
}
.ss-mosaic__logo img {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 50%;
}
.ss-mosaic__ring {
    position: absolute;
    inset: -10%;
    width: 120%;
    height: 120%;
    z-index: 0;
    transform: rotate(-90deg);
}
.ss-mosaic__ring circle {
    stroke: #FFCC00;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-dasharray: 72 100; /* ~270° of the pathLength=100 circle */
    stroke-dashoffset: 72;
    transition: stroke-dashoffset 1.1s var(--ease-out);
}
.ss-mosaic__logo.is-drawn .ss-mosaic__ring circle {
    stroke-dashoffset: 0;
}
@media (prefers-reduced-motion: reduce) {
    .ss-mosaic__logo {
        opacity: 1;
        transition: none;
    }
    .ss-mosaic__ring circle {
        stroke-dashoffset: 0;
        transition: none;
    }
}
```

Delete `@keyframes mosaicLogoSpin` entirely (no remaining references).

- [ ] **Step 3: Add one-shot crest observer in `app.js`**

Add after the existing reveal-on-scroll block (after `$animated` observer setup):

```javascript
    // ---------- Mosaic crest ring (one-shot) ----------
    (function mosaicCrest() {
        const crest = document.querySelector('[data-mosaic-crest]');
        if (!crest) return;

        if (reduceMotion || !('IntersectionObserver' in window)) {
            crest.classList.add('is-drawn');
            return;
        }

        const io = new IntersectionObserver(function (entries) {
            if (!entries.some(function (e) { return e.isIntersecting; })) return;
            io.disconnect();
            crest.classList.add('is-drawn');
        }, { threshold: 0.4 });
        io.observe(crest);
    })();
```

- [ ] **Step 4: Verify crest**

Run site (Docker or local PHP). Scroll to Campus Life.
Expected: logo does not spin; yellow arc draws once then holds; with OS “reduce motion” on, crest + full ring appear immediately.

- [ ] **Step 5: Commit**

```bash
git add app/views/pages/home.php public/assets/css/app.css public/assets/js/app.js
git commit -m "feat: replace mosaic logo spin with one-shot accent ring crest"
```

---

### Task 2: Alumni data + spotlight markup

**Files:**
- Modify: `app/views/pages/home.php` (insert new section after Campus Life `</section>`, before Video section)
- Create: `public/assets/images/alumni/.gitkeep` (directory exists even with no portraits)

**Interfaces:**
- Consumes: `asset()`, `e()`, `is_file`, `PUBLIC_PATH`, existing `photo()` only when file exists
- Produces: section root `[data-alumni-spotlight]`; featured slides `.alumni-spotlight__slide`; thumbs `.alumni-spotlight__thumb`; prev/next `.alumni-spotlight__prev` / `__next`; each person object shape `{ slug, name, role, field, initials, hasPhoto, photoPath }`

- [ ] **Step 1: Ensure alumni image directory**

```bash
mkdir -p public/assets/images/alumni
# PowerShell: New-Item -ItemType Directory -Force -Path public\assets\images\alumni
echo. > public/assets/images/alumni/.gitkeep
```

- [ ] **Step 2: Add data + section markup**

Insert immediately after the Campus Life section closes and before `<!-- ============ VIDEO / EXPERIENCE ============ -->`:

```php
<!-- ============ NOTABLE NASRARIANS ============ -->
<?php
$notableAlumni = [
    [
        'slug'  => 'humayun-saeed',
        'name'  => 'Humayun Saeed',
        'role'  => 'Actor, producer & co-founder — among Pakistan’s highest-grossing film careers',
        'field' => 'Film & Television',
        'initials' => 'HS',
    ],
    [
        'slug'  => 'saife-hassan',
        'name'  => 'Saife Hassan',
        'role'  => 'Pakistani actor and producer',
        'field' => 'Film & Television',
        'initials' => 'SH',
    ],
    [
        'slug'  => 'shakeel',
        'name'  => 'Shakeel (Yusuf Kamal)',
        'role'  => 'Acclaimed actor of film and television, including Uncle Urfi and Kangan Terha',
        'field' => 'Film & Television',
        'initials' => 'SK',
    ],
    [
        'slug'  => 'wasim-bari',
        'name'  => 'Wasim Bari',
        'role'  => 'Former Pakistan cricket team wicket-keeper (1967–1984)',
        'field' => 'Cricket',
        'initials' => 'WB',
    ],
    [
        'slug'  => 'arif-khan',
        'name'  => 'Arif Khan',
        'role'  => 'International table tennis champion and coach',
        'field' => 'Table Tennis',
        'initials' => 'AK',
    ],
    [
        'slug'  => 'mushir-alam',
        'name'  => 'Justice Mushir Alam',
        'role'  => 'Judge of the Supreme Court of Pakistan; former Chief Justice of Sindh High Court',
        'field' => 'Law',
        'initials' => 'MA',
    ],
    [
        'slug'  => 'junaid-razzaq',
        'name'  => 'Dr. Junaid Razzaq',
        'role'  => 'Professor and Director of Telemedicine, Johns Hopkins, USA',
        'field' => 'Medicine',
        'initials' => 'JR',
    ],
    [
        'slug'  => 'shahnaz-wazir-ali',
        'name'  => 'Shahnaz Wazir Ali (S.I.)',
        'role'  => 'President of SZABIST University; ETNS Trustee & Treasurer',
        'field' => 'Education & Leadership',
        'initials' => 'SW',
    ],
];

foreach ($notableAlumni as &$alum) {
    $alum['photoPath'] = 'alumni/' . $alum['slug'] . '.jpg';
    $alum['hasPhoto']  = is_file(PUBLIC_PATH . '/assets/images/' . $alum['photoPath']);
}
unset($alum);
?>
<section
    class="alumni-spotlight relative overflow-hidden text-white"
    aria-labelledby="alumni-spotlight-title"
    data-alumni-spotlight
    data-animate="fade-up"
>
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <p class="alumni-spotlight__watermark">NASRARIANS</p>
        <div class="alumni-spotlight__hairline"></div>
    </div>

    <div class="container relative py-20 lg:py-28">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow justify-center !text-accent">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                Notable Nasrarians
            </p>
            <h2 id="alumni-spotlight-title" class="section-title mt-4 !text-white">They Walked These Halls</h2>
            <p class="lead mt-4 text-white/75">
                From these classrooms to stages, stadiums, courtrooms and labs — Nasra graduates making their mark across the world.
            </p>
        </div>

        <div class="alumni-spotlight__stage relative mx-auto mt-12 max-w-3xl" aria-live="polite">
            <?php foreach ($notableAlumni as $i => $alum): ?>
                <article
                    class="alumni-spotlight__slide<?= $i === 0 ? ' is-active' : '' ?>"
                    data-index="<?= $i ?>"
                    <?= $i === 0 ? '' : ' aria-hidden="true"' ?>
                    role="group"
                    aria-roledescription="slide"
                    aria-label="<?= $i + 1 ?> of <?= count($notableAlumni) ?>: <?= e($alum['name']) ?>"
                >
                    <div class="alumni-spotlight__portrait">
                        <?php if ($alum['hasPhoto']): ?>
                            <?= photo($alum['photoPath'], $alum['name'], 'alumni-spotlight__img') ?>
                        <?php else: ?>
                            <div class="alumni-spotlight__monogram" aria-hidden="true">
                                <span><?= e($alum['initials']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="alumni-spotlight__meta">
                        <p class="alumni-spotlight__field"><?= e($alum['field']) ?></p>
                        <h3 class="alumni-spotlight__name"><?= e($alum['name']) ?></h3>
                        <p class="alumni-spotlight__role"><?= e($alum['role']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 flex flex-col items-center gap-6">
            <div class="alumni-spotlight__thumbs" role="tablist" aria-label="Choose alumni">
                <?php foreach ($notableAlumni as $i => $alum): ?>
                    <button
                        type="button"
                        class="alumni-spotlight__thumb<?= $i === 0 ? ' is-active' : '' ?>"
                        role="tab"
                        aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                        aria-label="<?= e($alum['name']) ?>"
                        data-index="<?= $i ?>"
                        data-animate="fade-up"
                        data-delay="<?= $i * 60 ?>"
                    >
                        <?php if ($alum['hasPhoto']): ?>
                            <?= photo($alum['photoPath'], '', 'alumni-spotlight__thumb-img') ?>
                        <?php else: ?>
                            <span class="alumni-spotlight__thumb-mono" aria-hidden="true"><?= e($alum['initials']) ?></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center gap-5">
                <button type="button" class="alumni-spotlight__prev" aria-label="Previous alumnus">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="alumni-spotlight__next" aria-label="Next alumnus">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Verify markup renders**

Load homepage, scroll past Campus Life.
Expected: deep section appears with first alumni (monogram HS if no photo), 8 thumbs, prev/next. Unstyled is OK until Task 3. View source: no `images/alumni/...` placeholder path boxes from `photo()`.

- [ ] **Step 4: Commit**

```bash
git add app/views/pages/home.php public/assets/images/alumni/.gitkeep
git commit -m "feat: add Notable Nasrarians spotlight markup on homepage"
```

---

### Task 3: Alumni spotlight CSS

**Files:**
- Modify: `public/assets/css/app.css` (add before `/* ---------- Homepage video ---------- */` or after mosaic block)

**Interfaces:**
- Consumes: classes from Task 2 markup
- Produces: visual band, featured crossfade/scale, thumb active ring, monogram look, reduced-motion overrides for spotlight

- [ ] **Step 1: Add `.alumni-spotlight` styles**

Insert in `app.css`:

```css
/* ---------- Notable Nasrarians spotlight ---------- */
.alumni-spotlight {
    background: #00331A;
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
}
.alumni-spotlight__watermark {
    position: absolute;
    left: 50%;
    top: 42%;
    transform: translate(-50%, -50%);
    margin: 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 900;
    font-size: clamp(3.5rem, 18vw, 9rem);
    letter-spacing: -0.04em;
    line-height: 1;
    color: rgba(255, 255, 255, 0.04);
    white-space: nowrap;
    user-select: none;
}
.alumni-spotlight__hairline {
    position: absolute;
    left: 50%;
    top: 0;
    width: 10rem;
    height: 1px;
    transform: translateX(-50%);
    background: linear-gradient(90deg, transparent, #FFCC00, transparent);
}
.alumni-spotlight__stage {
    min-height: 22rem;
}
@media (min-width: 768px) {
    .alumni-spotlight__stage { min-height: 26rem; }
}
.alumni-spotlight__slide {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1.5rem;
    text-align: center;
    opacity: 0;
    visibility: hidden;
    transform: scale(0.96);
    transition: opacity .7s var(--ease-out), transform .7s var(--ease-out), visibility .7s;
    pointer-events: none;
}
.alumni-spotlight__slide.is-active {
    position: relative;
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    pointer-events: auto;
}
.alumni-spotlight__portrait {
    width: clamp(10.5rem, 38vw, 16rem);
    height: clamp(10.5rem, 38vw, 16rem);
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(255, 204, 0, 0.55);
    box-shadow: 0 0 0 8px rgba(255, 204, 0, 0.08);
    background: rgba(0, 77, 38, 0.5);
}
.alumni-spotlight__img,
.alumni-spotlight__portrait img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.alumni-spotlight__monogram {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    background: linear-gradient(145deg, #0A6B3A, #004D26 60%, #00331A);
}
.alumni-spotlight__monogram span {
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: clamp(2.25rem, 8vw, 3.25rem);
    letter-spacing: 0.04em;
    color: #FFCC00;
}
.alumni-spotlight__meta {
    max-width: 36rem;
    padding-inline: 0.5rem;
}
.alumni-spotlight__field {
    margin: 0;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #FFCC00;
}
.alumni-spotlight__name {
    margin: 0.65rem 0 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: clamp(1.35rem, 3.5vw, 1.85rem);
    letter-spacing: -0.02em;
    color: #fff;
}
.alumni-spotlight__role {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.72);
}
.alumni-spotlight__meta .alumni-spotlight__name,
.alumni-spotlight__meta .alumni-spotlight__role,
.alumni-spotlight__meta .alumni-spotlight__field {
    opacity: 0;
    transform: translateY(12px);
    transition: opacity .55s var(--ease-out), transform .55s var(--ease-out);
}
.alumni-spotlight__slide.is-active .alumni-spotlight__field {
    opacity: 1;
    transform: none;
    transition-delay: .08s;
}
.alumni-spotlight__slide.is-active .alumni-spotlight__name {
    opacity: 1;
    transform: none;
    transition-delay: .14s;
}
.alumni-spotlight__slide.is-active .alumni-spotlight__role {
    opacity: 1;
    transform: none;
    transition-delay: .2s;
}
.alumni-spotlight__thumbs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.65rem;
}
.alumni-spotlight__thumb {
    width: 3rem;
    height: 3rem;
    padding: 0;
    border-radius: 50%;
    border: 2px solid transparent;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.08);
    cursor: pointer;
    transition: border-color .3s var(--ease-out), transform .3s var(--ease-out), box-shadow .3s;
}
.alumni-spotlight__thumb:hover,
.alumni-spotlight__thumb:focus-visible {
    transform: translateY(-2px);
    outline: none;
}
.alumni-spotlight__thumb.is-active {
    border-color: #FFCC00;
    box-shadow: 0 0 0 3px rgba(255, 204, 0, 0.25);
}
.alumni-spotlight__thumb-img,
.alumni-spotlight__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.alumni-spotlight__thumb-mono {
    display: grid;
    place-items: center;
    width: 100%;
    height: 100%;
    font-family: Montserrat, system-ui, sans-serif;
    font-size: 0.65rem;
    font-weight: 800;
    color: #FFCC00;
    letter-spacing: 0.04em;
}
.alumni-spotlight__prev,
.alumni-spotlight__next {
    width: 2.75rem;
    height: 2.75rem;
    display: grid;
    place-items: center;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
    cursor: pointer;
    transition: background .25s ease, color .25s ease, transform .25s ease;
}
.alumni-spotlight__prev:hover,
.alumni-spotlight__next:hover,
.alumni-spotlight__prev:focus-visible,
.alumni-spotlight__next:focus-visible {
    background: #FFCC00;
    color: #00331A;
    outline: none;
}
@media (prefers-reduced-motion: reduce) {
    .alumni-spotlight__slide {
        transition: none;
        transform: none;
    }
    .alumni-spotlight__meta .alumni-spotlight__name,
    .alumni-spotlight__meta .alumni-spotlight__role,
    .alumni-spotlight__meta .alumni-spotlight__field {
        opacity: 1;
        transform: none;
        transition: none;
    }
}
```

- [ ] **Step 2: Visual check**

Hard-refresh homepage. Featured portrait circle, yellow field tag, thumbs with active ring, green band + faint NASRARIANS watermark. No layout collapse on mobile (~375px).

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/app.css
git commit -m "style: polish Notable Nasrarians spotlight presentation"
```

---

### Task 4: Alumni spotlight JS controller

**Files:**
- Modify: `public/assets/js/app.js`

**Interfaces:**
- Consumes: `[data-alumni-spotlight]`, `.alumni-spotlight__slide`, `.alumni-spotlight__thumb`, `.alumni-spotlight__prev`, `.alumni-spotlight__next`, `reduceMotion`
- Produces: `show(index)` toggles `.is-active` / `aria-hidden` / `aria-selected`; 5s autoplay when motion allowed; swipe + keyboard

- [ ] **Step 1: Add spotlight controller**

Add in `app.js` after the testimonials slider block (before mobile drawer):

```javascript
    // ---------- Notable Nasrarians spotlight ----------
    $('[data-alumni-spotlight]').each(function () {
        const $root = $(this);
        const $slides = $root.find('.alumni-spotlight__slide');
        const $thumbs = $root.find('.alumni-spotlight__thumb');
        const count = $slides.length;
        if (count < 2) return;

        let index = 0;
        let timer = null;

        function show(next) {
            index = ((next % count) + count) % count;
            $slides.removeClass('is-active').attr('aria-hidden', 'true');
            $slides.eq(index).addClass('is-active').removeAttr('aria-hidden');
            $thumbs.removeClass('is-active').attr('aria-selected', 'false');
            $thumbs.eq(index).addClass('is-active').attr('aria-selected', 'true');
        }

        function play() {
            stop();
            if (reduceMotion) return;
            timer = setInterval(function () { show(index + 1); }, 5000);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
        }

        $root.find('.alumni-spotlight__prev').on('click', function () { show(index - 1); play(); });
        $root.find('.alumni-spotlight__next').on('click', function () { show(index + 1); play(); });
        $thumbs.each(function (n) {
            $(this).on('click', function () { show(n); play(); });
        });

        $root.on('mouseenter focusin', stop).on('mouseleave focusout', play);

        $root.on('keydown', function (e) {
            if (e.key === 'ArrowLeft') { show(index - 1); play(); }
            if (e.key === 'ArrowRight') { show(index + 1); play(); }
        });

        let startX = null;
        $root.find('.alumni-spotlight__stage')
            .on('touchstart', function (e) {
                startX = e.originalEvent.touches[0].clientX;
                stop();
            })
            .on('touchend', function (e) {
                if (startX === null) return;
                const dx = e.originalEvent.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
                startX = null;
                play();
            });

        show(0);
        play();
    });
```

- [ ] **Step 2: Verify behavior**

- Auto-advances ~5s with crossfade  
- Thumb click jumps + resets timer  
- Prev/next work; hover pauses  
- Arrow keys when focus inside section  
- Swipe on stage (mobile)  
- Reduce motion: no interval churn; manual nav still works  

- [ ] **Step 3: Commit**

```bash
git add public/assets/js/app.js
git commit -m "feat: wire Notable Nasrarians spotlight autoplay and controls"
```

---

### Task 5: End-to-end polish pass

**Files:**
- Possibly touch-up only: `app/views/pages/home.php`, `public/assets/css/app.css`, `public/assets/js/app.js` if bugs found

**Interfaces:**
- Consumes: Tasks 1–4 complete
- Produces: Spec success criteria satisfied

- [ ] **Step 1: Checklist against spec**

| Criterion | Check |
| --- | --- |
| Section after Campus Life, before Video | View source order |
| 8 names from official list | Count slides |
| Monograms when no JPG | No broken imgs / path placeholders |
| Voices of Nasra unchanged | Diff testimonials block empty |
| Mosaic no spin; ring once | Scroll Campus Life twice — ring should not re-animate |
| Reduced motion | OS setting / DevTools emulate |

- [ ] **Step 2: Fix any issues found, then commit only if files changed**

```bash
git status
# if dirty:
git add <changed files>
git commit -m "fix: polish alumni spotlight and mosaic crest edge cases"
```

- [ ] **Step 3: Optional — drop real portraits later**

When assets arrive, save as:

```
public/assets/images/alumni/humayun-saeed.jpg
public/assets/images/alumni/saife-hassan.jpg
public/assets/images/alumni/shakeel.jpg
public/assets/images/alumni/wasim-bari.jpg
public/assets/images/alumni/arif-khan.jpg
public/assets/images/alumni/mushir-alam.jpg
public/assets/images/alumni/junaid-razzaq.jpg
public/assets/images/alumni/shahnaz-wazir-ali.jpg
```

No code change required; refresh to pick them up via `hasPhoto`.

---

## Spec coverage (self-review)

| Spec requirement | Task |
| --- | --- |
| Spotlight after Campus Life | 2 |
| 8 notable alumni + fields | 2 |
| Photo or monogram | 2 (+ optional assets note in 5) |
| Featured stage + thumbs + prev/next (no dots) | 2, 3, 4 |
| Auto-advance, swipe, keyboard, pause, reduced-motion | 4, 3 |
| Deep green band, watermark, hairline | 3 |
| Mosaic spin removed + ring draw once | 1 |
| Voices untouched | 2 (no edits there), 5 checklist |
| No new libraries / no alumni page | Global + all tasks |

No intentional placeholders left in steps.
