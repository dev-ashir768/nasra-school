<?php
/**
 * Shared academic stage page shell — editorial layout.
 *
 * @var array $stage Stage config from app/data/academic-stages.php
 */

$allStages = require APP_PATH . '/data/academic-stages.php';
$siblings  = [];
foreach ($allStages as $key => $s) {
    if ($key === $stage['slug']) {
        continue;
    }
    $siblings[] = [
        $s['label'],
        'academics/' . $s['slug'],
        $s['meta'][0] . ' · ' . ($s['meta'][1] ?? ''),
    ];
}

$levels      = $stage['levels'];
$learning    = $stage['learning'];
$experiences = $stage['experiences'];
$admit       = $stage['admit'];
$cta         = $stage['cta'];
$subjects    = $stage['subjects'] ?? null;
$feature     = $stage['feature'] ?? null;
$gallery     = $stage['gallery'] ?? [];
$idPrefix    = preg_replace('/[^a-z0-9]+/', '-', strtolower($stage['slug']));
?>

<section class="acad-hero">
    <div class="acad-hero__media" aria-hidden="true">
        <?= photo($stage['hero_image'], '', 'h-full w-full') ?>
    </div>
    <div class="acad-hero__scrim" aria-hidden="true"></div>
    <p class="acad-hero__watermark" aria-hidden="true"><?= e(strtoupper($stage['label'])) ?></p>
    <div class="container acad-hero__content">
        <p class="acad-hero__kicker" data-animate="fade-up"><?= e($stage['kicker']) ?></p>
        <h1 class="acad-hero__title" data-animate="fade-up" data-delay="80"><?= e($stage['title']) ?></h1>
        <p class="acad-hero__script font-script" data-animate="fade-up" data-delay="140"><?= e($learning['script']) ?></p>
        <p class="acad-hero__lede" data-animate="fade-up" data-delay="180"><?= e($stage['lede']) ?></p>
        <p class="acad-hero__meta" data-animate="fade-up" data-delay="240">
            <?= e(implode('  ·  ', $stage['meta'])) ?>
        </p>
        <div class="acad-hero__actions" data-animate="fade-up" data-delay="280">
            <a href="#<?= e($idPrefix) ?>-learning" class="btn btn-accent">How we teach <i class="fa-solid fa-arrow-down"></i></a>
            <a href="#<?= e($idPrefix) ?>-admit" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admissions</a>
        </div>
    </div>
</section>

<?php if ($subjects): ?>
<section class="acad-subjects" aria-labelledby="<?= e($idPrefix) ?>-subjects-title">
    <div class="container acad-subjects__inner">
        <div data-animate="fade-up">
            <p class="eyebrow"><?= e($subjects['eyebrow']) ?></p>
            <h2 id="<?= e($idPrefix) ?>-subjects-title" class="section-title mt-4"><?= e($subjects['title']) ?></h2>
        </div>
        <ol class="acad-subjects__rail" data-animate="fade-up" data-delay="80">
            <?php foreach ($subjects['items'] as $i => $subject): ?>
                <li>
                    <span class="acad-subjects__num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="acad-subjects__name"><?= e($subject) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<section class="acad-levels" aria-labelledby="<?= e($idPrefix) ?>-levels-title">
    <div class="container">
        <div class="acad-levels__head" data-animate="fade-up">
            <div>
                <p class="eyebrow"><?= e($levels['eyebrow']) ?></p>
                <h2 id="<?= e($idPrefix) ?>-levels-title" class="section-title mt-4"><?= e($levels['title']) ?></h2>
            </div>
            <p class="acad-levels__lead"><?= e($levels['lead']) ?></p>
        </div>

        <ol class="acad-levels__list">
            <?php foreach ($levels['items'] as $i => $level): ?>
                <li class="acad-level" data-animate="fade-up" data-delay="<?= (int) ($i * 70) ?>">
                    <span class="acad-level__index" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="acad-level__body">
                        <p class="acad-level__ages"><?= e($level['ages']) ?></p>
                        <h3 class="acad-level__label"><?= e($level['label']) ?></h3>
                        <p class="acad-level__copy"><?= e($level['copy']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="acad-learning" id="<?= e($idPrefix) ?>-learning" aria-labelledby="<?= e($idPrefix) ?>-learning-title">
    <div class="container">
        <?php if ($feature): ?>
            <article class="acad-feature">
                <div class="acad-feature__media" data-animate="fade-right">
                    <span class="acad-feature__accent" aria-hidden="true"></span>
                    <div class="acad-feature__frame">
                        <?= photo($feature[0], $feature[1], 'h-full w-full') ?>
                    </div>
                </div>
                <div class="acad-feature__copy" data-animate="fade-up">
                    <p class="eyebrow"><?= e($learning['eyebrow']) ?></p>
                    <h2 id="<?= e($idPrefix) ?>-learning-title" class="section-title mt-4"><?= e($learning['title']) ?></h2>
                    <p class="mt-4 font-script text-2xl text-primary/70"><?= e($learning['script']) ?></p>
                    <?php foreach ($learning['paras'] as $pi => $para): ?>
                        <p class="body-text <?= $pi === 0 ? 'mt-6' : 'mt-4' ?>"><?= e($para) ?></p>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php else: ?>
            <div class="max-w-2xl" data-animate="fade-up">
                <p class="eyebrow"><?= e($learning['eyebrow']) ?></p>
                <h2 id="<?= e($idPrefix) ?>-learning-title" class="section-title mt-4"><?= e($learning['title']) ?></h2>
                <p class="mt-4 font-script text-2xl text-primary/70"><?= e($learning['script']) ?></p>
                <?php foreach ($learning['paras'] as $pi => $para): ?>
                    <p class="body-text <?= $pi === 0 ? 'mt-6' : 'mt-4' ?>"><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <ul class="acad-points<?= $feature ? ' acad-points--below' : '' ?>">
            <?php foreach ($learning['items'] as $i => [$icon, $title, $copy]): ?>
                <li class="acad-points__item" data-animate="fade-up" data-delay="<?= min($i * 40, 200) ?>">
                    <span class="acad-points__num" aria-hidden="true"></span>
                    <div>
                        <h3 class="acad-points__title"><?= e($title) ?></h3>
                        <p class="acad-points__copy"><?= e($copy) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="acad-stories" aria-labelledby="<?= e($idPrefix) ?>-exp-title">
    <div class="container">
        <div class="acad-stories__head" data-animate="fade-up">
            <p class="eyebrow"><?= e($experiences['eyebrow']) ?></p>
            <h2 id="<?= e($idPrefix) ?>-exp-title" class="section-title mt-4"><?= e($experiences['title']) ?></h2>
            <p class="lead mt-4 max-w-2xl"><?= e($experiences['lead']) ?></p>
        </div>

        <div class="acad-stories__list">
            <?php foreach ($experiences['items'] as $i => $exp): ?>
                <?php $hasMedia = !empty($exp['image']); ?>
                <article class="acad-story<?= $hasMedia ? ' acad-story--media' : '' ?><?= ($hasMedia && $i % 2 === 1) ? ' acad-story--flip' : '' ?>" data-animate="fade-up" data-delay="<?= (int) ($i * 60) ?>">
                    <?php if ($hasMedia): ?>
                        <div class="acad-story__media">
                            <?= photo($exp['image'], $exp['alt'] ?? $exp['title'], 'h-full w-full') ?>
                        </div>
                    <?php else: ?>
                        <div class="acad-story__rule" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="acad-story__body">
                        <p class="acad-story__eyebrow"><?= e($exp['eyebrow']) ?></p>
                        <h3 class="acad-story__title"><?= e($exp['title']) ?></h3>
                        <p class="acad-story__copy"><?= e($exp['copy']) ?></p>
                        <p class="acad-story__tag"><?= e($exp['tag']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($gallery): ?>
<section class="acad-gallery" aria-label="<?= e($stage['label']) ?> in pictures">
    <div class="container">
        <div class="acad-gallery__head" data-animate="fade-up">
            <p class="eyebrow">In pictures</p>
            <h2 class="section-title mt-3"><?= e($stage['label']) ?> life at Nasra</h2>
        </div>
        <div class="acad-gallery__mosaic" data-animate="fade-up" data-delay="80">
            <?php foreach ($gallery as $gi => [$gSrc, $gAlt]): ?>
                <figure class="acad-gallery__item<?= $gi === 0 ? ' acad-gallery__item--lead' : '' ?>">
                    <?= photo($gSrc, $gAlt, 'h-full w-full') ?>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="acad-admit" id="<?= e($idPrefix) ?>-admit" aria-labelledby="<?= e($idPrefix) ?>-admit-title">
    <div class="container acad-admit__inner" data-animate="fade-up">
        <div class="acad-admit__copy">
            <p class="eyebrow !text-accent">Admissions</p>
            <h2 id="<?= e($idPrefix) ?>-admit-title" class="section-title mt-4 !text-white"><?= e($admit['title']) ?></h2>
            <p class="mt-5 max-w-xl text-white/75"><?= e($admit['copy']) ?></p>
        </div>
        <div class="acad-admit__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Enquire now <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact a campus</a>
        </div>
    </div>
</section>

<section class="acad-siblings" aria-labelledby="<?= e($idPrefix) ?>-next-title">
    <div class="container">
        <div class="acad-siblings__head" data-animate="fade-up">
            <p class="eyebrow">Continue the journey</p>
            <h2 id="<?= e($idPrefix) ?>-next-title" class="section-title mt-3">Other academic stages</h2>
        </div>
        <nav class="acad-siblings__nav" aria-label="Academic stages">
            <?php foreach ($siblings as $i => [$label, $path, $blurb]): ?>
                <a href="<?= base_url($path) ?>" class="acad-siblings__link" data-animate="fade-up" data-delay="<?= (int) ($i * 50) ?>">
                    <span class="acad-siblings__label"><?= e($label) ?></span>
                    <span class="acad-siblings__blurb"><?= e($blurb) ?></span>
                    <span class="acad-siblings__go" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white"><?= e($cta['title']) ?></h2>
            <p class="mt-3 max-w-lg text-white/75"><?= e($cta['copy']) ?></p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
