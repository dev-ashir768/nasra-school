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

$catMap = [];
foreach ($categories as $c) {
    $catMap[$c['id']] = $c;
}

usort($events, static fn($a, $b) => strcmp($a['date'] ?? '', $b['date'] ?? ''));

$monthBuckets = [];
foreach ($events as $ev) {
    $key = substr((string) ($ev['date'] ?? ''), 0, 7);
    if ($key === '' || $key === false) continue;
    $monthBuckets[$key][] = $ev;
}
ksort($monthBuckets);

$stats = [
    ['count' => (string) count($events), 'label' => 'Activities'],
    ['count' => (string) count($categories), 'label' => 'Categories'],
    ['count' => (string) count($monthBuckets), 'label' => 'Active months'],
];

$payload = [
    'academicYear' => $yearLabel,
    'note'         => $note,
    'categories'   => $categories,
    'events'       => $events,
];
?>

<!-- Hero -->
<section class="page-stage page-stage--calendar">
    <div class="page-stage__glow" aria-hidden="true"></div>
    <p class="page-stage__watermark" aria-hidden="true">2026</p>
    <div class="container relative py-16 sm:py-20 lg:py-28" data-animate="fade-up">
        <p class="eyebrow !text-accent">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
            Campus Life · Calendar
        </p>
        <h1 class="page-stage__title mt-5">Activities Calendar</h1>
        <p class="mt-4 font-display text-2xl font-black tracking-tight text-accent sm:text-3xl"><?= e($yearLabel) ?></p>
        <p class="page-stage__lead mt-5 max-w-xl">
            Assemblies, sports, arts, community days and holidays — filter by category or browse month by month.
        </p>
        <nav class="page-stage__jump mt-10" aria-label="On this page">
            <a href="#cal-glance-title">At a glance</a>
            <a href="#cal-browser-title">Month view</a>
            <a href="#cal-agenda-title">Full list</a>
        </nav>
    </div>
</section>

<!-- At a glance -->
<section class="cal-glance bg-white py-12 lg:py-16" aria-labelledby="cal-glance-title">
    <div class="container">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between" data-animate="fade-up">
            <div>
                <p class="eyebrow">At a glance</p>
                <h2 id="cal-glance-title" class="section-title mt-3">The year in numbers</h2>
            </div>
            <ul class="cal-glance__stats" aria-label="Calendar statistics">
                <?php foreach ($stats as $s): ?>
                    <li>
                        <span class="stat-number text-primary"><?= e($s['count']) ?></span>
                        <span class="mt-1 block text-xs font-semibold uppercase tracking-[0.14em] text-muted"><?= e($s['label']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="cal-filters mt-10" data-animate="fade-up" data-delay="80" data-cal-filters>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-muted">Filter by category</p>
            <div class="mt-3 flex flex-wrap gap-2" role="group" aria-label="Event categories">
                <button type="button" class="cal-chip is-active" data-cal-cat="all" aria-pressed="true">All</button>
                <?php foreach ($categories as $cat): ?>
                    <button
                        type="button"
                        class="cal-chip"
                        data-cal-cat="<?= e($cat['id']) ?>"
                        aria-pressed="false"
                        style="--chip: <?= e($cat['color']) ?>"
                    ><?= e($cat['label']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Interactive month browser -->
<section class="cal-browser bg-surface-soft py-14 lg:py-20" aria-labelledby="cal-browser-title" data-cal-root>
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Browse</p>
            <h2 id="cal-browser-title" class="section-title mt-4">Month by month</h2>
            <p class="lead mt-4">Select a month to see what’s coming. Use arrows or jump from the month strip.</p>
        </div>

        <div class="cal-browser__shell mt-12" data-animate="fade-up" data-delay="60">
            <div class="cal-browser__toolbar">
                <button type="button" class="cal-nav-btn" data-cal-prev aria-label="Previous month">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <h3 class="cal-browser__month" data-cal-month-label>August 2026</h3>
                <button type="button" class="cal-nav-btn" data-cal-next aria-label="Next month">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>

            <div class="cal-month-strip" data-cal-month-strip role="tablist" aria-label="Months">
                <!-- filled by JS -->
            </div>

            <div class="cal-grid-wrap">
                <div class="cal-dow" aria-hidden="true">
                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
                <div class="cal-grid" data-cal-grid role="grid" aria-labelledby="cal-browser-title"></div>
            </div>

            <div class="cal-day-panel" data-cal-day-panel hidden>
                <p class="cal-day-panel__date" data-cal-day-date></p>
                <ul class="cal-day-panel__list" data-cal-day-list></ul>
            </div>
        </div>
    </div>
</section>

<!-- Agenda list -->
<section class="cal-agenda bg-white py-14 lg:py-20" aria-labelledby="cal-agenda-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Agenda</p>
            <h2 id="cal-agenda-title" class="section-title mt-4">Full year list</h2>
            <p class="lead mt-4">A chronological view of every listed activity — filtered by the chips above.</p>
        </div>

        <div class="cal-agenda__list mt-12" data-cal-agenda data-animate="fade-up" data-delay="80">
            <?php foreach ($monthBuckets as $ym => $monthEvents): ?>
                <?php
                $dt = DateTime::createFromFormat('Y-m-d', $ym . '-01');
                $monthHeading = $dt ? $dt->format('F Y') : $ym;
                ?>
                <section class="cal-agenda__month" data-cal-agenda-month="<?= e($ym) ?>">
                    <h3 class="cal-agenda__month-title"><?= e($monthHeading) ?></h3>
                    <ul class="cal-agenda__items">
                        <?php foreach ($monthEvents as $ev): ?>
                            <?php
                            $cat = $catMap[$ev['category'] ?? ''] ?? null;
                            $start = $ev['date'] ?? '';
                            $end = $ev['endDate'] ?? null;
                            $startFmt = $start ? date('j M', strtotime($start)) : '';
                            $endFmt = $end ? date('j M', strtotime($end)) : '';
                            $range = $endFmt ? ($startFmt . ' – ' . $endFmt) : $startFmt;
                            ?>
                            <li
                                class="cal-agenda__item"
                                data-cal-cat="<?= e($ev['category'] ?? '') ?>"
                                data-cal-date="<?= e($start) ?>"
                            >
                                <div class="cal-agenda__when">
                                    <span class="cal-agenda__range"><?= e($range) ?></span>
                                    <?php if ($cat): ?>
                                        <span class="cal-agenda__tag" style="--chip: <?= e($cat['color']) ?>"><?= e($cat['label']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="cal-agenda__body">
                                    <h4 class="cal-agenda__title"><?= e($ev['title'] ?? '') ?></h4>
                                    <?php if (!empty($ev['campus'])): ?>
                                        <p class="cal-agenda__campus"><?= e($ev['campus']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($ev['blurb'])): ?>
                                        <p class="cal-agenda__blurb"><?= e($ev['blurb']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>

        <p class="cal-empty mt-10 hidden text-center text-muted" data-cal-empty>No activities in this category.</p>
    </div>
</section>

<!-- Note + CTA -->
<section class="cal-note bg-surface-soft py-12 lg:py-16">
    <div class="container max-w-3xl" data-animate="fade-up">
        <p class="eyebrow">Please note</p>
        <p class="body-text mt-4"><?= e($note) ?></p>
        <p class="mt-3 text-sm text-muted">This calendar uses sample data for layout preview and will be replaced with the official 2026–27 schedule.</p>
    </div>
</section>

<section class="relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about dates?</h2>
            <p class="mt-3 max-w-lg text-white/75">Campus offices can confirm timings, venues and any last-minute changes.</p>
        </div>
        <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<script type="application/json" id="cal-data"><?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
