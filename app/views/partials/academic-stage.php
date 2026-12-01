<?php
/**
 * Shared academic stage page shell.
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
$idPrefix    = preg_replace('/[^a-z0-9]+/', '-', strtolower($stage['slug']));
?>

<section class="academic-stage-hero">
    <div class="academic-stage-hero__media" aria-hidden="true">
        <?= photo($stage['hero_image'], '', 'h-full w-full') ?>
    </div>
    <div class="academic-stage-hero__scrim" aria-hidden="true"></div>
    <div class="container academic-stage-hero__content">
        <p class="about-hero__kicker" data-animate="fade-up"><?= e($stage['kicker']) ?></p>
        <h1 class="about-hero__title !text-white !max-w-xl" data-animate="fade-up" data-delay="80"><?= e($stage['title']) ?></h1>
        <p class="about-hero__lede !max-w-lg" data-animate="fade-up" data-delay="160">
            <?= e($stage['lede']) ?>
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <?php foreach ($stage['meta'] as $chip): ?>
                <span><?= e($chip) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($subjects): ?>
<section class="academic-stage-subjects py-12 lg:py-16" aria-labelledby="<?= e($idPrefix) ?>-subjects-title">
    <div class="container" data-animate="fade-up">
        <p class="eyebrow"><?= e($subjects['eyebrow']) ?></p>
        <h2 id="<?= e($idPrefix) ?>-subjects-title" class="section-title mt-3"><?= e($subjects['title']) ?></h2>
        <ul class="academic-stage-subjects__list mt-8">
            <?php foreach ($subjects['items'] as $subject): ?>
                <li><?= e($subject) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<section class="academic-stage-levels py-16 lg:py-24" aria-labelledby="<?= e($idPrefix) ?>-levels-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center"><?= e($levels['eyebrow']) ?></p>
            <h2 id="<?= e($idPrefix) ?>-levels-title" class="section-title mt-4"><?= e($levels['title']) ?></h2>
            <p class="lead mt-4"><?= e($levels['lead']) ?></p>
        </div>

        <ol class="academic-stage-levels__grid mt-12">
            <?php foreach ($levels['items'] as $i => $level): ?>
                <li class="academic-stage-level" data-animate="fade-up" data-delay="<?= (int) ($i * 80) ?>">
                    <span class="academic-stage-level__index" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p class="academic-stage-level__ages"><?= e($level['ages']) ?></p>
                    <h3 class="academic-stage-level__label"><?= e($level['label']) ?></h3>
                    <p class="academic-stage-level__copy"><?= e($level['copy']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="bg-white py-16 lg:py-24" aria-labelledby="<?= e($idPrefix) ?>-learning-title">
    <div class="container grid gap-12 lg:grid-cols-12 lg:items-start lg:gap-16">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($learning['eyebrow']) ?></p>
            <h2 id="<?= e($idPrefix) ?>-learning-title" class="section-title mt-4"><?= e($learning['title']) ?></h2>
            <p class="mt-4 font-script text-2xl text-primary/70"><?= e($learning['script']) ?></p>
            <?php foreach ($learning['paras'] as $pi => $para): ?>
                <p class="body-text <?= $pi === 0 ? 'mt-6' : 'mt-4' ?>"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <ul class="academic-stage-amenities">
                <?php foreach ($learning['items'] as $i => [$icon, $title, $copy]): ?>
                    <li class="academic-stage-amenity" data-animate="fade-up" data-delay="<?= min($i * 40, 200) ?>">
                        <span class="academic-stage-amenity__icon" aria-hidden="true">
                            <i class="fa-solid <?= e($icon) ?>"></i>
                        </span>
                        <div>
                            <h3 class="academic-stage-amenity__title"><?= e($title) ?></h3>
                            <p class="academic-stage-amenity__copy"><?= e($copy) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="academic-stage-experiences py-16 lg:py-24" aria-labelledby="<?= e($idPrefix) ?>-exp-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center"><?= e($experiences['eyebrow']) ?></p>
            <h2 id="<?= e($idPrefix) ?>-exp-title" class="section-title mt-4"><?= e($experiences['title']) ?></h2>
            <p class="lead mt-4"><?= e($experiences['lead']) ?></p>
        </div>

        <div class="academic-stage-experiences__list mt-12">
            <?php foreach ($experiences['items'] as $i => $exp): ?>
                <article class="academic-stage-exp" data-animate="fade-up" data-delay="<?= (int) ($i * 70) ?>">
                    <p class="academic-stage-exp__eyebrow"><?= e($exp['eyebrow']) ?></p>
                    <h3 class="academic-stage-exp__title"><?= e($exp['title']) ?></h3>
                    <p class="academic-stage-exp__copy"><?= e($exp['copy']) ?></p>
                    <p class="academic-stage-exp__tag"><?= e($exp['tag']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="academic-stage-admit py-16 lg:py-20" aria-labelledby="<?= e($idPrefix) ?>-admit-title">
    <div class="container academic-stage-admit__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Admissions</p>
            <h2 id="<?= e($idPrefix) ?>-admit-title" class="section-title mt-4 !text-white"><?= e($admit['title']) ?></h2>
            <p class="mt-4 max-w-xl text-white/75"><?= e($admit['copy']) ?></p>
        </div>
        <div class="academic-stage-admit__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Enquire now <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Visit a campus</a>
        </div>
    </div>
</section>

<section class="bg-white py-14 lg:py-16" aria-labelledby="<?= e($idPrefix) ?>-next-title">
    <div class="container">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-animate="fade-up">
            <div>
                <p class="eyebrow">Continue the journey</p>
                <h2 id="<?= e($idPrefix) ?>-next-title" class="section-title mt-3">Other academic stages</h2>
            </div>
        </div>
        <ul class="academic-stage-siblings mt-8">
            <?php foreach ($siblings as $i => [$label, $path, $blurb]): ?>
                <li data-animate="fade-up" data-delay="<?= (int) ($i * 60) ?>">
                    <a href="<?= base_url($path) ?>" class="academic-stage-sibling">
                        <span class="academic-stage-sibling__label"><?= e($label) ?></span>
                        <span class="academic-stage-sibling__copy"><?= e($blurb) ?></span>
                        <i class="fa-solid fa-arrow-right academic-stage-sibling__go" aria-hidden="true"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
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
