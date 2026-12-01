<?php
/**
 * Shared academic stage page shell — editorial layout with intentional imagery.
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
$portrait    = $stage['portrait'] ?? null;
$scene       = $stage['scene'] ?? null;
$idPrefix    = preg_replace('/[^a-z0-9]+/', '-', strtolower($stage['slug']));

$experienceHasMedia = false;
foreach ($experiences['items'] as $expItem) {
    if (!empty($expItem['image'])) {
        $experienceHasMedia = true;
        break;
    }
}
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
                        <?php if ($level['label'] !== '' && $level['label'] !== $level['ages']): ?>
                            <p class="acad-level__ages"><?= e($level['ages']) ?></p>
                            <h3 class="acad-level__label"><?= e($level['label']) ?></h3>
                        <?php else: ?>
                            <h3 class="acad-level__label"><?= e($level['ages'] !== '' ? $level['ages'] : $level['label']) ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($level['copy'])): ?>
                            <p class="acad-level__copy"><?= e($level['copy']) ?></p>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="acad-learning" id="<?= e($idPrefix) ?>-learning" aria-labelledby="<?= e($idPrefix) ?>-learning-title">
    <div class="container">
        <div class="acad-learning__spread<?= $portrait ? ' acad-learning__spread--media' : '' ?>">
            <?php if ($portrait): ?>
                <figure class="acad-portrait" data-animate="fade-up">
                    <div class="acad-portrait__frame">
                        <?= photo($portrait['image'], $portrait['alt'], 'h-full w-full') ?>
                    </div>
                    <?php if (!empty($portrait['caption'])): ?>
                        <figcaption class="acad-portrait__caption"><?= e($portrait['caption']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <div class="acad-learning__copy" data-animate="fade-up" data-delay="<?= $portrait ? '100' : '0' ?>">
                <p class="eyebrow"><?= e($learning['eyebrow']) ?></p>
                <h2 id="<?= e($idPrefix) ?>-learning-title" class="section-title mt-4"><?= e($learning['title']) ?></h2>
                <p class="acad-learning__script font-script"><?= e($learning['script']) ?></p>
                <?php foreach ($learning['paras'] as $pi => $para): ?>
                    <p class="acad-learning__para"><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="acad-pillars" data-animate="fade-up">
            <div class="acad-pillars__head">
                <p class="acad-pillars__kicker">Inside the day</p>
                <p class="acad-pillars__count" aria-hidden="true"><?= str_pad((string) count($learning['items']), 2, '0', STR_PAD_LEFT) ?></p>
            </div>
            <ol class="acad-pillars__list">
                <?php foreach ($learning['items'] as $i => [$icon, $title, $copy]): ?>
                    <li class="acad-pillar" data-animate="fade-up" data-delay="<?= min($i * 45, 220) ?>">
                        <span class="acad-pillar__index" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <div class="acad-pillar__body">
                            <h3 class="acad-pillar__title"><?= e($title) ?></h3>
                            <p class="acad-pillar__copy"><?= e($copy) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<?php if ($scene): ?>
<section class="acad-scene" aria-labelledby="<?= e($idPrefix) ?>-scene-title">
    <div class="acad-scene__media" aria-hidden="true">
        <?= photo($scene['image'], '', 'h-full w-full') ?>
    </div>
    <div class="acad-scene__scrim" aria-hidden="true"></div>
    <div class="container acad-scene__content" data-animate="fade-up">
        <p class="acad-scene__eyebrow"><?= e($scene['eyebrow']) ?></p>
        <h2 id="<?= e($idPrefix) ?>-scene-title" class="acad-scene__title"><?= e($scene['title']) ?></h2>
        <p class="acad-scene__copy"><?= e($scene['copy']) ?></p>
    </div>
</section>
<?php endif; ?>

<section class="acad-stories<?= $experienceHasMedia ? ' acad-stories--rich' : '' ?>" aria-labelledby="<?= e($idPrefix) ?>-exp-title">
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
