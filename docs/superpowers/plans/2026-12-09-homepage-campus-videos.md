# Homepage Campus Videos Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the single homepage YouTube player with one player and campus pill tabs (Malir, Korangi, Saddar, North Karachi).

**Architecture:** Campus YouTube IDs live in `config.php`. `home.php` filters valid campuses and renders the existing player plus a tablist of pills. `app.js` keeps lazy YouTube embeds; tabs update the active ID before play and swap the iframe while playing. Brand-green pill styles go in `app.css`.

**Tech Stack:** PHP views + `config()`, jQuery in `public/assets/js/app.js`, site CSS in `public/assets/css/app.css`, YouTube nocookie embeds.

**Spec:** `docs/superpowers/specs/2026-12-09-homepage-campus-videos-design.md`

## Global Constraints

- User-facing brand name is always **Nasra School** (never ETNS).
- Default campus is **Malir** (first in config list).
- No YouTube iframe until play (or campus switch while already playing).
- Local MP4 override removed for this section — YouTube campuses only.
- No start-time offsets; play from the beginning.
- Shared poster + caption only (no per-campus media).
- No automated frontend test suite in this repo — verify manually in the browser after each task.

---

## File map

| File | Responsibility |
|------|----------------|
| `app/config/config.php` | `video.poster` + `video.campuses[]` with `name` / `youtube_id` |
| `app/views/pages/home.php` | Filter campuses; render section or skip; player + pill tablist |
| `public/assets/css/app.css` | `.video-campus-tabs` / `.video-campus-tab` pill styles |
| `public/assets/js/app.js` | Tab selection + play / swap embed |

---

### Task 1: Config — campus video list

**Files:**
- Modify: `app/config/config.php` (replace the `video` key around lines 56–61)

**Interfaces:**
- Consumes: none
- Produces: `config('video')` shape:
  - `poster`: string path under assets images
  - `campuses`: list of `['name' => string, 'youtube_id' => string]`

- [ ] **Step 1: Replace the `video` config block**

Replace:

```php
    // Homepage video local file wins if present, else YouTube
    'video' => [
        'youtube_id' => '3G0XLEaSd2o', // from nasraschool.edu.pk
        'local'      => 'videos/campus.mp4',
        'poster'     => 'home/hero-banner.jpg',
    ],
```

With:

```php
    // Homepage campus videos (YouTube); first entry is the default
    'video' => [
        'poster'   => 'home/hero-banner.jpg',
        'campuses' => [
            ['name' => 'Malir', 'youtube_id' => '3G0XLEaSd2o'],
            ['name' => 'Korangi', 'youtube_id' => '9TaZqh2KUR0'],
            ['name' => 'Saddar', 'youtube_id' => 'W4bmDweDJaU'],
            ['name' => 'North Karachi', 'youtube_id' => 'GUWVagFGqnk'],
        ],
    ],
```

- [ ] **Step 2: Sanity-check config loads**

Run (from project root, adjust PHP path if needed):

```bash
php -r "require 'app/config/config.php'; \$c = is_array(\$config ?? null) ? \$config : include 'app/config/config.php';"
```

If the project exposes `config()` via bootstrap, prefer:

```bash
php -r "require 'app/bootstrap.php'; \$v = config('video'); echo count(\$v['campuses']);"
```

Expected: `4` (or equivalent confirmation that four campuses exist). If bootstrap path differs, open `config.php` and visually confirm the block matches Step 1.

- [ ] **Step 3: Commit**

```bash
git add app/config/config.php
git commit -m "feat: configure homepage campus YouTube videos"
```

---

### Task 2: Homepage markup — player + campus pills

**Files:**
- Modify: `app/views/pages/home.php` (video section ~lines 423–463)

**Interfaces:**
- Consumes: `config('video')` with `poster` and `campuses[]` (`name`, `youtube_id`)
- Produces: DOM contract for JS:
  - Root: `[data-video-player]` with `data-youtube` set to the first campus ID
  - Tabs container: `[data-video-campus-tabs]` with `role="tablist"`
  - Each tab: `button.video-campus-tab` with `role="tab"`, `data-youtube`, `data-campus-name`, `aria-selected`
  - Play control: `.video-player__play` with initial `aria-label` including Malir

- [ ] **Step 1: Replace the video section PHP + markup**

Replace the entire block from `<!-- ============ VIDEO / EXPERIENCE ============ -->` through the closing `</section>` of that section with:

```php
<!-- ============ VIDEO / EXPERIENCE ============ -->
<?php
$videoCfg     = config('video') ?: [];
$videoPoster  = $videoCfg['poster'] ?? 'home/hero-banner.jpg';
$videoCampuses = [];
foreach (($videoCfg['campuses'] ?? []) as $campus) {
    $name = trim((string) ($campus['name'] ?? ''));
    $yt   = trim((string) ($campus['youtube_id'] ?? ''));
    if ($name !== '' && $yt !== '') {
        $videoCampuses[] = ['name' => $name, 'youtube_id' => $yt];
    }
}
$defaultCampus = $videoCampuses[0] ?? null;
?>
<?php if ($defaultCampus): ?>
<section class="video-section relative overflow-hidden py-20 lg:py-28" aria-labelledby="video-title">
    <div class="container relative">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Experience Nasra</p>
            <h2 id="video-title" class="section-title mt-4">Life at Nasra School</h2>
            <p class="lead mt-4">A glimpse of our campuses, classrooms and community where values and ambition grow together.</p>
        </div>

        <div
            class="video-player relative mx-auto mt-12 max-w-5xl overflow-hidden rounded-2xl bg-ink"
            data-video-player
            data-youtube="<?= e($defaultCampus['youtube_id']) ?>"
            data-animate="fade-up"
            data-delay="100"
        >
            <div class="video-player__media aspect-video">
                <?= photo($videoPoster, 'Students and campus life at Nasra School', 'video-player__poster h-full w-full') ?>
                <div class="video-player__scrim" aria-hidden="true"></div>
            </div>

            <button
                type="button"
                class="video-player__play"
                aria-label="Play <?= e($defaultCampus['name']) ?> campus video"
            >
                <span class="video-player__play-ring" aria-hidden="true"></span>
                <i class="fa-solid fa-play" aria-hidden="true"></i>
            </button>

            <p class="video-player__caption font-script">Rooted in Values, Ready for the Future</p>
        </div>

        <div
            class="video-campus-tabs"
            role="tablist"
            aria-label="Nasra School campuses"
            data-video-campus-tabs
            data-animate="fade-up"
            data-delay="150"
        >
            <?php foreach ($videoCampuses as $i => $campus): ?>
                <button
                    type="button"
                    class="video-campus-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                    data-youtube="<?= e($campus['youtube_id']) ?>"
                    data-campus-name="<?= e($campus['name']) ?>"
                >
                    <?= e($campus['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
```

- [ ] **Step 2: Verify markup in browser**

Open the homepage. Expected:
- Video section still appears with poster + play button
- Four pills under the player: Malir, Korangi, Saddar, North Karachi
- Malir looks selected (once CSS lands in Task 3; until then `is-active` / `aria-selected="true"` is enough)
- View source / DevTools: `data-youtube` on player is `3G0XLEaSd2o`
- No references to `data-video-src` or local MP4 in this section

- [ ] **Step 3: Commit**

```bash
git add app/views/pages/home.php
git commit -m "feat: render campus pills under homepage video player"
```

---

### Task 3: Pill tab styles

**Files:**
- Modify: `public/assets/css/app.css` (after homepage video block ~line 1908, before the next section)

**Interfaces:**
- Consumes: classes `video-campus-tabs`, `video-campus-tab`, `is-active` from Task 2
- Produces: brand-green active pill, outline inactive pills, wrap on small screens

- [ ] **Step 1: Add campus tab CSS**

Insert immediately after the `@keyframes videoPulse { ... }` block (after the homepage video styles):

```css
.video-campus-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.5rem 0.6rem;
    margin: 1.25rem auto 0;
    max-width: 40rem;
}
.video-campus-tab {
    min-height: 2.5rem;
    padding: 0.45rem 1rem;
    border: 1px solid rgba(0, 77, 38, 0.22);
    border-radius: 999px;
    background: #fff;
    color: #00331A;
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.2;
    cursor: pointer;
    transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s ease;
}
.video-campus-tab:hover {
    border-color: #004D26;
    transform: translateY(-1px);
}
.video-campus-tab:focus-visible {
    outline: 2px solid #FFCC00;
    outline-offset: 2px;
}
.video-campus-tab.is-active,
.video-campus-tab[aria-selected="true"] {
    background: #004D26;
    border-color: #004D26;
    color: #fff;
}
@media (min-width: 768px) {
    .video-campus-tabs { margin-top: 1.5rem; gap: 0.6rem 0.75rem; }
    .video-campus-tab { padding: 0.55rem 1.15rem; font-size: 0.95rem; }
}
```

- [ ] **Step 2: Verify styles**

Hard-refresh homepage. Expected:
- Malir pill filled green (`#004D26`) with white text
- Other pills white with green border text
- Pills centered under player; wrap cleanly on a narrow viewport

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/app.css
git commit -m "style: add campus pill tabs for homepage video"
```

---

### Task 4: JS — tab switch + embed swap

**Files:**
- Modify: `public/assets/js/app.js` (homepage video player block ~lines 783–823)

**Interfaces:**
- Consumes: DOM from Task 2 (`[data-video-player]`, `[data-video-campus-tabs]`, `.video-campus-tab`, `.video-player__play`, `.video-player__media`)
- Produces: behavior
  - Tab click updates `data-youtube` on player, active classes / `aria-selected`, play `aria-label`
  - Before play: no iframe
  - On play: nocookie embed for current `data-youtube`
  - While playing: destroy iframe, embed new ID with autoplay, keep `is-playing`

- [ ] **Step 1: Replace the homepage video player jQuery block**

Replace the entire `// ---------- Homepage video player ----------` IIFE/each block (from that comment through the closing `});` of `$('[data-video-player]').each(...)`) with:

```javascript
    // ---------- Homepage video player ----------
    $('[data-video-player]').each(function () {
        const $root = $(this);
        const $btn = $root.find('.video-player__play');
        const $tabs = $root.closest('.container').find('[data-video-campus-tabs]');
        let started = false;

        function youtubeId() {
            return String($root.data('youtube') || '').trim();
        }

        function setActiveTab($tab) {
            if (!$tab || !$tab.length) return;
            const id = String($tab.data('youtube') || '').trim();
            const name = String($tab.data('campus-name') || '').trim();
            if (!id) return;

            $root.attr('data-youtube', id).data('youtube', id);
            $tabs.find('.video-campus-tab').removeClass('is-active').attr('aria-selected', 'false');
            $tab.addClass('is-active').attr('aria-selected', 'true');
            if (name) {
                $btn.attr('aria-label', 'Play ' + name + ' campus video');
            }
        }

        function embedYoutube(id) {
            if (!id) return false;
            const $media = $root.find('.video-player__media');
            $media.find('.video-player__embed, .video-player__video').remove();
            const embed = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id)
                + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
            $media.append(
                $('<iframe class="video-player__embed" title="Nasra School video" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture">')
                    .attr('src', embed)
            );
            $root.addClass('is-playing');
            started = true;
            return true;
        }

        function start() {
            const id = youtubeId();
            if (!id) return;
            embedYoutube(id);
        }

        $tabs.on('click', '.video-campus-tab', function () {
            const $tab = $(this);
            setActiveTab($tab);
            if (started) {
                embedYoutube(youtubeId());
            }
        });

        $btn.on('click', start);
        $root.on('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                start();
            }
        });
    });
```

Note: local MP4 (`data-video-src`) path is intentionally removed for this player.

- [ ] **Step 2: Manual behavior checklist**

Hard-refresh homepage and verify:

1. Load: no iframe in `.video-player__media`; Malir pill active.
2. Click Korangi (before play): Korangi active; still no iframe; play label mentions Korangi.
3. Press play: iframe loads Korangi video with autoplay.
4. Click Saddar while playing: iframe replaced; Saddar video plays; Saddar pill active.
5. Click Malir / North Karachi: same swap behavior.
6. Keyboard: focus a tab (Tab key), activate with Enter/Space if browser allows button activation; play button still works.

- [ ] **Step 3: Commit**

```bash
git add public/assets/js/app.js
git commit -m "feat: switch homepage YouTube embed by campus tab"
```

---

### Task 5: End-to-end pass + gitignore for plans (if needed)

**Files:**
- Modify only if still missing: `.gitignore` entries for `docs/superpowers/plans/`
- No feature code unless a regression was found

- [ ] **Step 1: Confirm `.gitignore` allows plans**

Ensure these lines exist (add if missing):

```gitignore
!docs/superpowers/plans/
!docs/superpowers/plans/**
```

- [ ] **Step 2: Full homepage pass**

- Desktop + mobile width: four pills usable, player aspect ratio intact
- All four YouTube IDs play
- Instagram section below still works
- No console errors from the video block

- [ ] **Step 3: Commit plan tracking / gitignore only if changed**

```bash
git add .gitignore docs/superpowers/plans/2026-12-09-homepage-campus-videos.md
git commit -m "docs: add homepage campus videos implementation plan"
```

If the plan was already committed earlier, skip or commit only `.gitignore`.

---

## Spec coverage checklist

| Spec requirement | Task |
|------------------|------|
| Config campuses list + poster | Task 1 |
| Hide section if no valid campuses | Task 2 (`if ($defaultCampus)`) |
| One player + pill tabs, Malir default | Tasks 2–3 |
| Lazy embed on play | Task 4 |
| Swap embed while playing | Task 4 |
| A11y tablist / aria-selected / play label | Tasks 2, 4 |
| Brand green pills | Task 3 |
| Drop local MP4 for this section | Tasks 1, 2, 4 |
| No start offsets / shared caption | Tasks 1–2 (omitted by design) |
