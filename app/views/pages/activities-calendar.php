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

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/hero-banner-06.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Activities Calendar</h1>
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

<section class="cal-app" data-cal-root aria-labelledby="cal-app-title">
    <div class="container py-10 lg:py-14">
        <header class="cal-app__header" data-animate="fade-up">
            <div class="cal-app__heading">
                <h2 id="cal-app-title" class="section-title">Browse the year</h2>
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
                    placeholder="Search activities…"
                    data-placeholder-lg="Search activities, e.g. 'Sports Day' or 'Iqbal'"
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

<script type="application/json" id="cal-data"><?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>