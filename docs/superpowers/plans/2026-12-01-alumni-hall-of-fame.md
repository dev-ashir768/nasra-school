# Alumni Hall of Fame + Hub Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Upgrade the homepage Notable Nasrarians spotlight into a Hall of Fame (horizontal rail, progress tick, Register CTA) and ship a full `/community/alumni` hub with message, notables, testimonials, and a coming-soon register block.

**Architecture:** Extract shared alumni + testimonial data into `app/data/alumni.php`. Enhance existing `.alumni-spotlight` markup/CSS/JS on home. Add `alumni.php` hub using the canonical `about-hero` / `about-cta` shell, with hub-specific section classes in `app.css`. No registration form backend in this plan.

**Tech Stack:** PHP views, Tailwind CDN utilities, `public/assets/css/app.css`, jQuery already in `app.js` — no new libraries.

## Global Constraints

- Spec: `docs/superpowers/specs/2026-12-01-alumni-hall-of-fame-design.md`
- Home CTA → `base_url('community/alumni')`; hub register block id `#register`
- Register block: coming soon + `mailto:` via `config('contact.email')` with subject `Alumni registration interest` (fallback link to `contact` if email empty)
- Face rail: single-row horizontal scroll — **no** `flex-wrap`
- Autoplay ~5s; pause on hover/focus/manual; honor existing `reduceMotion` flag in `app.js`
- Hub hero uses `about-hero about-hero--dark` (not `page-stage`) to match UI consistency shell
- Do not change WhatsApp FAB, Voices of Nasra carousel behavior on home (only data source), or add a real registration form
- `docs/` is gitignored — use `git add -f` only when committing plan/spec docs
- Prefer PowerShell verification from repo root `e:\nasraschool`

## File map

| File | Responsibility |
| --- | --- |
| `app/data/alumni.php` | Shared `$notableAlumni`, `$alumniTestimonials`, `$alumniMessage` |
| `app/views/pages/home.php` | Require data; Hall of Fame markup (rail, progress, CTA) |
| `public/assets/css/app.css` | Rail / progress / CTA + hub section styles |
| `public/assets/js/app.js` | Progress bar sync + keep pause/autoplay |
| `app/routes.php` | Register `/community/alumni` |
| `app/views/pages/alumni.php` | Hub page (new) |
| `app/views/partials/header.php` | Already links to `/community/alumni` — verify only |

---

### Task 1: Shared alumni data include

**Files:**
- Create: `app/data/alumni.php`
- Modify: `app/views/pages/home.php` (top data + notable section arrays)

**Interfaces:**
- Produces: `require APP_PATH . '/data/alumni.php'` returns/defines:
  - `$notableAlumni` — list of assoc arrays with keys `slug`, `name`, `role`, `field`, `initials`
  - `$alumniTestimonials` — list of `[name, role, quote]`
  - `$alumniMessage` — assoc with `eyebrow`, `title`, `body` (HTML-safe plain text paragraphs as array of strings)

- [ ] **Step 1: Create `app/data/alumni.php`**

```php
<?php
/**
 * Shared Notable Nasrarians + alumni testimonials + trustee message.
 * Used by home spotlight and /community/alumni hub.
 */

$notableAlumni = [
    [
        'slug'     => 'humayun-saeed',
        'name'     => 'Humayun Saeed',
        'role'     => 'Actor, producer & co-founder among Pakistan’s highest-grossing film careers',
        'field'    => 'Film & Television',
        'initials' => 'HS',
    ],
    [
        'slug'     => 'saife-hassan',
        'name'     => 'Saife Hassan',
        'role'     => 'Pakistani actor and producer',
        'field'    => 'Film & Television',
        'initials' => 'SH',
    ],
    [
        'slug'     => 'shakeel',
        'name'     => 'Shakeel (Yusuf Kamal)',
        'role'     => 'Acclaimed actor of film and television, including Uncle Urfi and Kangan Terha',
        'field'    => 'Film & Television',
        'initials' => 'SK',
    ],
    [
        'slug'     => 'wasim-bari',
        'name'     => 'Wasim Bari',
        'role'     => 'Former Pakistan cricket team wicket-keeper (1967–1984)',
        'field'    => 'Cricket',
        'initials' => 'WB',
    ],
    [
        'slug'     => 'arif-khan',
        'name'     => 'Arif Khan',
        'role'     => 'International table tennis champion and coach',
        'field'    => 'Table Tennis',
        'initials' => 'AK',
    ],
    [
        'slug'     => 'mushir-alam',
        'name'     => 'Justice Mushir Alam',
        'role'     => 'Judge of the Supreme Court of Pakistan; former Chief Justice of Sindh High Court',
        'field'    => 'Law',
        'initials' => 'MA',
    ],
    [
        'slug'     => 'junaid-razzaq',
        'name'     => 'Dr. Junaid Razzaq',
        'role'     => 'Professor and Director of Telemedicine, Johns Hopkins, USA',
        'field'    => 'Medicine',
        'initials' => 'JR',
    ],
    [
        'slug'     => 'shahnaz-wazir-ali',
        'name'     => 'Shahnaz Wazir Ali (S.I.)',
        'role'     => 'President of SZABIST University; ETNS Trustee & Treasurer',
        'field'    => 'Education & Leadership',
        'initials' => 'SW',
    ],
];

$alumniTestimonials = [
    ['Falak Naz', 'PhD Student, Mass Communications, Karachi University', 'My teachers were my mentors they taught me how to be an ambassador of peace, light, and knowledge. They worked on me so I could become a symbol of change, a symbol of enlightenment.'],
    ['Mohammad Sameer Kayani', 'Senior Actuarial Consultant · National Position Holder, SSC & HSSC', 'Nasra School provided me with a solid foundation which helped me in every phase of my life later on. The hard work that my teachers put into my development was unparalleled.'],
    ['Urooba Adil', 'Fashion Design Student, Asian Institute of Fashion Design', 'Nasra School gave me the confidence and trust that I have in myself today. Our amazing teachers loved their students like their own children, moulding them into better people.'],
    ['M. Hozefa Haider', 'Computer Science Student, Habib University', 'One of the best things that Nasra School instilled in me is selflessness and the realization that respecting others begets respect in turn. I feel immensely proud to represent this institution.'],
    ['Alina Rizwan', 'Journalism Student, SZABIST University', 'A school is expected to provide mere education, but I applaud my alma mater, Nasra School, for aiding me along a journey of becoming a better human being an education which only ends with life.'],
];

$alumniMessage = [
    'eyebrow' => 'Special message for ETNS alumni',
    'title'   => 'From Shahnaz Wazir Ali (S.I.)',
    'role'    => 'ETNS Trustee & Treasurer · President of SZABIST University · Daughter of founder Nasra Wazir Ali (S.I.)',
    'paras'   => [
        'To every Nasrarian near and far — you remain part of a family that began in two rooms in 1949 and now spans five campuses across Karachi.',
        'Whether you left our halls last year or decades ago, we invite you to reconnect, share your journey, and help the next generation walk with the same courage and compassion.',
        'Register your interest below. Online alumni registration is coming soon; until then, write to us and let us know where life has taken you.',
    ],
];
```

- [ ] **Step 2: Wire `home.php` to the shared file**

Near the top of `home.php`, after any existing arrays you keep for hero/differences/stages:

1. Remove the inline `$testimonials = [...]` block.
2. Remove the inline `$notableAlumni = [...]` block inside the Notable section (keep the `foreach` that adds `photoPath` / `hasPhoto`).
3. Add once before first use (e.g. just before testimonials section OR at top after `$stages`):

```php
require APP_PATH . '/data/alumni.php';
$testimonials = $alumniTestimonials;
```

In the Notable Nasrarians section, ensure `$notableAlumni` comes from the require (already in scope). Keep:

```php
foreach ($notableAlumni as &$alum) {
    $alum['photoPath'] = 'alumni/' . $alum['slug'] . '.jpg';
    $alum['hasPhoto']  = is_file(PUBLIC_PATH . '/assets/images/' . $alum['photoPath']);
}
unset($alum);
```

- [ ] **Step 3: Sanity-check PHP parse**

Run:

```powershell
php -l app/data/alumni.php; php -l app/views/pages/home.php
```

Expected: `No syntax errors detected` for both.

- [ ] **Step 4: Commit**

```powershell
git add app/data/alumni.php app/views/pages/home.php
git commit -m "refactor: extract shared alumni data for home and hub"
```

---

### Task 2: Home Hall of Fame markup (rail + progress + CTA)

**Files:**
- Modify: `app/views/pages/home.php` (Notable Nasrarians section controls block)

**Interfaces:**
- Consumes: `$notableAlumni` with `hasPhoto` / `photoPath`
- Produces: DOM hooks `.alumni-spotlight__rail`, `.alumni-spotlight__progress`, `.alumni-spotlight__progress-bar`, `.alumni-spotlight__cta`

- [ ] **Step 1: Replace thumbs + arrows block**

Find the block starting at `<div class="mt-10 flex flex-col items-center gap-6">` that wraps `.alumni-spotlight__thumbs` and prev/next. Replace the whole wrapper with:

```php
        <div class="mt-10 flex flex-col items-center gap-5">
            <div class="alumni-spotlight__rail" aria-label="Choose alumni" data-alumni-rail>
                <?php foreach ($notableAlumni as $i => $alum): ?>
                    <button
                        type="button"
                        class="alumni-spotlight__thumb<?= $i === 0 ? ' is-active' : '' ?>"
                        aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                        aria-label="<?= e($alum['name']) ?>"
                        data-index="<?= $i ?>"
                    >
                        <?php if ($alum['hasPhoto']): ?>
                            <?= photo($alum['photoPath'], '', 'alumni-spotlight__thumb-img') ?>
                        <?php else: ?>
                            <span class="alumni-spotlight__thumb-mono" aria-hidden="true"><?= e($alum['initials']) ?></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="alumni-spotlight__progress" aria-hidden="true">
                <span class="alumni-spotlight__progress-bar" data-alumni-progress></span>
            </div>

            <div class="flex items-center gap-5">
                <button type="button" class="alumni-spotlight__prev" aria-label="Previous alumnus">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="alumni-spotlight__next" aria-label="Next alumnus">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>

            <a href="<?= base_url('community/alumni') ?>" class="alumni-spotlight__cta">
                <span class="alumni-spotlight__cta-label">Register as Alumni</span>
                <span class="alumni-spotlight__cta-sub">Join the Nasrarian network</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
```

Notes:
- Remove `data-animate` / `data-delay` from thumbs (they fought hover transform before; rail scroll is enough).
- Keep `[data-alumni-spotlight]` on the section.

- [ ] **Step 2: Verify markup locally**

Open home in browser (or `php -l` again). Confirm section still renders first alumnus and CTA href is `/community/alumni` (404 OK until Task 4).

- [ ] **Step 3: Commit**

```powershell
git add app/views/pages/home.php
git commit -m "feat: add Hall of Fame rail, progress, and alumni CTA on home"
```

---

### Task 3: Hall of Fame CSS

**Files:**
- Modify: `public/assets/css/app.css` (`.alumni-spotlight*` block ~553–788)

**Interfaces:**
- Consumes: markup from Task 2
- Produces: non-wrapping rail, progress animation hook, gold CTA bar

- [ ] **Step 1: Replace thumbs flex-wrap rules with rail + progress + CTA**

After `.alumni-spotlight__role` active transition rules, replace `.alumni-spotlight__thumbs { ... }` through the thumb hover/animate overrides with:

```css
.alumni-spotlight__rail {
    display: flex;
    flex-wrap: nowrap;
    justify-content: flex-start;
    gap: 0.65rem;
    max-width: min(100%, 36rem);
    overflow-x: auto;
    overflow-y: hidden;
    padding: 0.35rem 0.25rem 0.65rem;
    scroll-snap-type: x proximity;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
}
.alumni-spotlight__rail::-webkit-scrollbar { height: 4px; }
.alumni-spotlight__rail::-webkit-scrollbar-thumb {
    background: rgba(255, 204, 0, 0.45);
    border-radius: 999px;
}
.alumni-spotlight__thumb {
    display: grid;
    place-items: center;
    flex: none;
    width: 3rem;
    height: 3rem;
    padding: 0;
    border-radius: 50%;
    border: 2px solid transparent;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.08);
    cursor: pointer;
    scroll-snap-align: center;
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
.alumni-spotlight__thumb:focus-visible:not(.is-active) {
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.55);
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
.alumni-spotlight__progress {
    width: min(100%, 12rem);
    height: 3px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    overflow: hidden;
}
.alumni-spotlight__progress-bar {
    display: block;
    height: 100%;
    width: 0%;
    background: #FFCC00;
    transform-origin: left center;
}
.alumni-spotlight__cta {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.15rem;
    width: min(100%, 22rem);
    margin-top: 0.25rem;
    padding: 0.95rem 1.15rem;
    border-radius: 0.85rem;
    background: rgba(255, 204, 0, 0.12);
    border: 1px solid rgba(255, 204, 0, 0.5);
    color: #FFCC00;
    text-decoration: none;
    position: relative;
    transition: background .25s ease, transform .25s ease, border-color .25s ease;
}
.alumni-spotlight__cta:hover,
.alumni-spotlight__cta:focus-visible {
    background: rgba(255, 204, 0, 0.2);
    border-color: #FFCC00;
    transform: translateY(-1px);
    outline: none;
}
.alumni-spotlight__cta-label {
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: 0.95rem;
    letter-spacing: -0.01em;
}
.alumni-spotlight__cta-sub {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.65);
    font-weight: 500;
}
.alumni-spotlight__cta > .fa-arrow-right {
    position: absolute;
    right: 1.1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.85rem;
}
```

Keep existing `.alumni-spotlight__prev/next` rules. In the `@media (prefers-reduced-motion: reduce)` block for this section, add:

```css
    .alumni-spotlight__progress-bar {
        transition: none !important;
        animation: none !important;
    }
```

Delete obsolete `.alumni-spotlight__thumbs` and the `.js [data-animate].alumni-spotlight__thumb*` override block if still present after the swap.

- [ ] **Step 2: Visual check**

Hard-refresh home. Rail should scroll horizontally on a narrow viewport; CTA gold bar under arrows.

- [ ] **Step 3: Commit**

```powershell
git add public/assets/css/app.css
git commit -m "style: Hall of Fame rail, progress tick, and register CTA"
```

---

### Task 4: Spotlight JS — progress bar + scroll active thumb into view

**Files:**
- Modify: `public/assets/js/app.js` (`[data-alumni-spotlight]` block ~277–343)

**Interfaces:**
- Consumes: `[data-alumni-progress]`, `[data-alumni-rail]`, existing `reduceMotion`
- Produces: progress width animation reset on each `show()`; active thumb scrolled into rail view

- [ ] **Step 1: Extend the spotlight controller**

Replace the spotlight `each` body internals so `show` / `play` / `stop` include progress. Full replacement for the block inside `$('[data-alumni-spotlight]').each(function () { ... });`:

```javascript
    $('[data-alumni-spotlight]').each(function () {
        const $root = $(this);
        const $slides = $root.find('.alumni-spotlight__slide');
        const $thumbs = $root.find('.alumni-spotlight__thumb');
        const $rail = $root.find('[data-alumni-rail]');
        const $progress = $root.find('[data-alumni-progress]');
        const count = $slides.length;
        if (count < 2) return;

        let index = 0;
        let timer = null;
        const INTERVAL = 5000;

        function setProgress(running) {
            if (!$progress.length) return;
            $progress.css('transition', 'none');
            $progress.css('width', '0%');
            if (!running || reduceMotion) return;
            // Force reflow so the width transition restarts
            void $progress[0].offsetWidth;
            $progress.css('transition', 'width ' + INTERVAL + 'ms linear');
            $progress.css('width', '100%');
        }

        function show(next) {
            index = ((next % count) + count) % count;
            $slides.removeClass('is-active').attr('aria-hidden', 'true');
            $slides.eq(index).addClass('is-active').removeAttr('aria-hidden');
            $thumbs.removeClass('is-active').attr('aria-pressed', 'false');
            const $active = $thumbs.eq(index).addClass('is-active').attr('aria-pressed', 'true');
            if ($rail.length && $active.length && $active[0].scrollIntoView) {
                $active[0].scrollIntoView({ inline: 'center', block: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
            }
        }

        function play() {
            stop();
            if (reduceMotion) {
                setProgress(false);
                return;
            }
            setProgress(true);
            timer = setInterval(function () {
                show(index + 1);
                setProgress(true);
            }, INTERVAL);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
            setProgress(false);
        }

        $root.find('.alumni-spotlight__prev').on('click', function () { show(index - 1); play(); });
        $root.find('.alumni-spotlight__next').on('click', function () { show(index + 1); play(); });
        $thumbs.each(function (n) {
            $(this).on('click', function () { show(n); play(); });
        });

        $root.on('mouseenter focusin', stop).on('mouseleave focusout', play);

        $root.on('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); show(index - 1); play(); }
            if (e.key === 'ArrowRight') { e.preventDefault(); show(index + 1); play(); }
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
            })
            .on('touchcancel', function () {
                startX = null;
                play();
            });

        show(0);
        play();
    });
```

- [ ] **Step 2: Manual verify**

- Progress fills over ~5s then slide advances  
- Hover pauses and clears progress  
- Reduced-motion OS setting: no autoplay / no progress fill  
- Active thumb stays visible in the rail

- [ ] **Step 3: Commit**

```powershell
git add public/assets/js/app.js
git commit -m "feat: sync alumni spotlight progress bar with autoplay"
```

---

### Task 5: Route + alumni hub page

**Files:**
- Modify: `app/routes.php`
- Create: `app/views/pages/alumni.php`

**Interfaces:**
- Consumes: `app/data/alumni.php` (`$notableAlumni`, `$alumniTestimonials`, `$alumniMessage`)
- Produces: `/community/alumni` 200 + sitemap entry via `$pages`

- [ ] **Step 1: Add route**

In `app/routes.php` `$pages` array, add (near other community-ish paths; after careers is fine):

```php
    '/community/alumni'        => ['alumni', 'Alumni', 'Notable Nasrarians, alumni voices, and how to register your interest in the Nasra School alumni network.'],
```

- [ ] **Step 2: Create `app/views/pages/alumni.php`**

```php
<?php
require APP_PATH . '/data/alumni.php';

foreach ($notableAlumni as &$alum) {
    $alum['photoPath'] = 'alumni/' . $alum['slug'] . '.jpg';
    $alum['hasPhoto']  = is_file(PUBLIC_PATH . '/assets/images/' . $alum['photoPath']);
}
unset($alum);

$contactEmail = trim((string) (config('contact.email') ?? ''));
$registerHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Alumni registration interest')
    : base_url('contact');
$registerIsMail = $contactEmail !== '';
?>

<section class="about-hero about-hero--dark">
    <div class="about-hero__mesh" aria-hidden="true"></div>
    <div class="container about-hero__inner">
        <p class="about-hero__kicker" data-animate="fade-up">Alumni</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Once a Nasrarian, always</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From these classrooms to stages, stadiums, courtrooms and labs — reconnect with your alma mater and the network that grew with you.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Since 1949</span>
            <span>500,000+ graduates</span>
            <span>Five campuses</span>
        </div>
        <div class="mt-8" data-animate="fade-up" data-delay="280">
            <a href="#register" class="btn btn-accent">Register as Alumni <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="alumni-hub-message bg-white py-16 lg:py-20" aria-labelledby="alumni-message-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($alumniMessage['eyebrow']) ?></p>
            <h2 id="alumni-message-title" class="section-title mt-4"><?= e($alumniMessage['title']) ?></h2>
            <p class="mt-3 text-sm text-muted"><?= e($alumniMessage['role']) ?></p>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($alumniMessage['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="alumni-hub-notables py-16 lg:py-20" aria-labelledby="alumni-notables-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Notable Nasrarians</p>
            <h2 id="alumni-notables-title" class="section-title mt-4">They walked these halls</h2>
            <p class="lead mt-4">A handful of graduates making their mark across the world.</p>
        </div>

        <ul class="alumni-hub-grid mt-12">
            <?php foreach ($notableAlumni as $i => $alum): ?>
                <li class="alumni-hub-card" data-animate="fade-up" data-delay="<?= (int) ($i * 40) ?>">
                    <div class="alumni-hub-card__portrait">
                        <?php if ($alum['hasPhoto']): ?>
                            <?= photo($alum['photoPath'], $alum['name'], 'alumni-hub-card__img') ?>
                        <?php else: ?>
                            <span class="alumni-hub-card__mono" aria-hidden="true"><?= e($alum['initials']) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="alumni-hub-card__field"><?= e($alum['field']) ?></p>
                    <h3 class="alumni-hub-card__name"><?= e($alum['name']) ?></h3>
                    <p class="alumni-hub-card__role"><?= e($alum['role']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="alumni-hub-voices bg-white py-16 lg:py-20" aria-labelledby="alumni-voices-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">What alumni say</p>
            <h2 id="alumni-voices-title" class="section-title mt-4">Voices of Nasra</h2>
        </div>
        <ul class="alumni-hub-quotes mt-12">
            <?php foreach ($alumniTestimonials as $i => [$name, $role, $quote]): ?>
                <li class="alumni-hub-quote" data-animate="fade-up" data-delay="<?= (int) ($i * 50) ?>">
                    <blockquote><?= e($quote) ?></blockquote>
                    <footer>
                        <span class="alumni-hub-quote__name"><?= e($name) ?></span>
                        <span class="alumni-hub-quote__role"><?= e($role) ?></span>
                    </footer>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="alumni-hub-events py-12 lg:py-14" aria-labelledby="alumni-events-title">
    <div class="container max-w-3xl text-center" data-animate="fade-up">
        <p class="eyebrow justify-center">Events</p>
        <h2 id="alumni-events-title" class="section-title mt-4">Reunions &amp; network moments</h2>
        <p class="lead mt-4">Alumni gatherings and network events will be listed here as they are announced.</p>
    </div>
</section>

<section id="register" class="alumni-hub-register" aria-labelledby="alumni-register-title">
    <div class="container alumni-hub-register__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Join the network</p>
            <h2 id="alumni-register-title" class="section-title mt-4 !text-white">Register as Alumni</h2>
            <p class="mt-4 max-w-xl text-white/75">
                Online registration is coming soon. Meanwhile, email us to reconnect — tell us your name, campus, and graduating year.
            </p>
            <p class="alumni-hub-register__chip mt-4">Coming soon</p>
        </div>
        <div class="alumni-hub-register__actions">
            <a href="<?= e($registerHref) ?>" class="btn btn-accent"<?= $registerIsMail ? '' : '' ?>>
                <?= $registerIsMail ? 'Email alumni desk' : 'Contact Us' ?>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <?php if ($registerIsMail): ?>
                <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact page</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Still exploring Nasra?</h2>
            <p class="mt-3 max-w-lg text-white/75">Learn our story or get in touch with a campus.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Verify route**

```powershell
php -l app/views/pages/alumni.php; php -l app/routes.php
Select-String -Path app/views/partials/header.php -Pattern "community/alumni"
```

Expected: no syntax errors; header already contains `/community/alumni`.

Hit `/community/alumni` in the local server — expect 200 (styles for grid may look plain until Task 6).

- [ ] **Step 4: Commit**

```powershell
git add app/routes.php app/views/pages/alumni.php
git commit -m "feat: add alumni hub page at /community/alumni"
```

---

### Task 6: Alumni hub CSS

**Files:**
- Modify: `public/assets/css/app.css` (append after alumni-spotlight block or near other page sections)

**Interfaces:**
- Consumes: classes from `alumni.php`
- Produces: readable grid, quotes, register band

- [ ] **Step 1: Append hub styles**

```css
/* ---------- Alumni hub (/community/alumni) ---------- */
.alumni-hub-notables {
    background: linear-gradient(180deg, #F7F9F6 0%, #FFFFFF 100%);
}
.alumni-hub-grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem 1rem;
}
@media (min-width: 768px) {
    .alumni-hub-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.75rem 1.25rem; }
}
@media (min-width: 1024px) {
    .alumni-hub-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
.alumni-hub-card {
    text-align: center;
}
.alumni-hub-card__portrait {
    width: 5.5rem;
    height: 5.5rem;
    margin: 0 auto;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid rgba(0, 77, 38, 0.2);
    background: #00331A;
}
@media (min-width: 768px) {
    .alumni-hub-card__portrait { width: 6.5rem; height: 6.5rem; }
}
.alumni-hub-card__img,
.alumni-hub-card__portrait img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.alumni-hub-card__mono {
    display: grid;
    place-items: center;
    width: 100%;
    height: 100%;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    color: #FFCC00;
    letter-spacing: 0.04em;
}
.alumni-hub-card__field {
    margin: 0.75rem 0 0;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #004D26;
}
.alumni-hub-card__name {
    margin: 0.35rem 0 0;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 800;
    font-size: 0.95rem;
    color: #00331A;
}
.alumni-hub-card__role {
    margin: 0.35rem 0 0;
    font-size: 0.8rem;
    line-height: 1.45;
    color: #5C5C5C;
}
.alumni-hub-quotes {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 1rem;
}
@media (min-width: 768px) {
    .alumni-hub-quotes { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
}
.alumni-hub-quote {
    padding: 1.25rem 1.35rem;
    border-left: 3px solid #FFCC00;
    background: #F7F9F6;
}
.alumni-hub-quote blockquote {
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.55;
    color: #1a1a1a;
}
.alumni-hub-quote__name {
    display: block;
    margin-top: 0.85rem;
    font-family: Montserrat, system-ui, sans-serif;
    font-weight: 700;
    font-size: 0.9rem;
    color: #004D26;
}
.alumni-hub-quote__role {
    display: block;
    margin-top: 0.2rem;
    font-size: 0.8rem;
    color: #5C5C5C;
}
.alumni-hub-events {
    background: #fff;
}
.alumni-hub-register {
    background: linear-gradient(165deg, #004D26 0%, #00331A 55%, #002616 100%);
    color: #fff;
    padding: 3.5rem 0;
}
.alumni-hub-register__inner {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
@media (min-width: 768px) {
    .alumni-hub-register__inner {
        flex-direction: row;
        align-items: flex-end;
        justify-content: space-between;
        gap: 2rem;
    }
}
.alumni-hub-register__chip {
    display: inline-block;
    margin: 0;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    border: 1px solid rgba(255, 204, 0, 0.55);
    color: #FFCC00;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.alumni-hub-register__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
```

- [ ] **Step 2: Visual pass on hub**

Check mobile + desktop: hero CTA jumps to `#register`; mailto opens with subject; notables grid 2→3→4 cols.

- [ ] **Step 3: Commit**

```powershell
git add public/assets/css/app.css
git commit -m "style: alumni hub grid, quotes, and register band"
```

---

### Task 7: Acceptance sweep

**Files:**
- Verify only (no required code changes unless bugs found)

- [ ] **Step 1: Route + sitemap checks**

```powershell
Select-String -Path app/routes.php -Pattern "community/alumni"
Select-String -Path app/views/pages/home.php -Pattern "alumni-spotlight__cta|community/alumni"
Select-String -Path public/assets/js/app.js -Pattern "data-alumni-progress"
```

Expected: all match.

- [ ] **Step 2: Browser checklist**

1. Home: rail does not wrap into 2 rows; scrolls horizontally  
2. Home: progress + autoplay; pause on hover  
3. Home CTA → alumni hub  
4. Hub hero **Register** → `#register`  
5. Register primary → `mailto:info@nasraschool.edu.pk?subject=Alumni%20registration%20interest`  
6. Nav **Alumni** works  
7. `/sitemap.xml` includes `/community/alumni`  
8. Keyboard: thumbs, arrows, CTA focusable  

- [ ] **Step 3: Commit any fixes** (only if needed), then stop

```powershell
git status
```

---

## Spec coverage (self-review)

| Spec item | Task |
| --- | --- |
| Shared alumni data include | Task 1 |
| Home auto-rotate + pause + reduced motion | Task 4 (existing + progress) |
| Horizontal face rail | Tasks 2–3 |
| Progress tick | Tasks 2–4 |
| CTA under rail → hub | Task 2 |
| `/community/alumni` route + page | Task 5 |
| Hub stack: message, notables, voices, events teaser, register | Task 5 |
| Coming soon + mailto | Task 5 |
| Hub styles / about-hero shell | Tasks 5–6 |
| Acceptance | Task 7 |
| Out of scope (form, FAB, login) | Not tasked |
