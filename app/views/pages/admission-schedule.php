<?php
require APP_PATH . '/data/admission-schedule.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Admission schedule enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/admission-schedule-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Schedule</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Admission Schedule</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            A clear January-to-April cycle for Pre-Primary, Primary and Secondary — so families know when forms open, tests happen and seats are confirmed.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Pre-Primary–Secondary</span>
            <span>Jan–Apr</span>
            <span>Campus-based</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#timeline" class="btn btn-accent">View timeline <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>

<section class="adm-sched-overview bg-white py-16 lg:py-20" aria-labelledby="sched-overview-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedOverview['eyebrow']) ?></p>
            <h2 id="sched-overview-title" class="section-title mt-4"><?= e($schedOverview['title']) ?></h2>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($schedOverview['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="timeline" class="adm-sched-timeline py-16 lg:py-20" aria-labelledby="sched-timeline-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Admission process timeline</p>
            <h2 id="sched-timeline-title" class="section-title mt-4">January through April</h2>
            <p class="lead mt-4">Five milestones from form distribution to the fee payment deadline.</p>
        </div>

        <ol class="adm-sched-track mt-12" data-animate="fade-up" data-delay="80">
            <?php foreach ($schedStages as $i => $stage): ?>
                <li class="adm-sched-track__item">
                    <span class="adm-sched-track__dot<?= $i === 0 ? ' is-accent' : '' ?>" aria-hidden="true"></span>
                    <h3 class="adm-sched-track__label">
                        <span class="adm-sched-track__short"><?= e($stage['short']) ?></span>
                        <span class="adm-sched-track__full"><?= e($stage['label']) ?></span>
                    </h3>
                    <p class="adm-sched-track__when"><?= e($stage['timeline']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="adm-sched-test bg-white py-16 lg:py-20" aria-labelledby="sched-test-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedTest['eyebrow']) ?></p>
            <h2 id="sched-test-title" class="section-title mt-4"><?= e($schedTest['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <p class="body-text"><?= e($schedTest['lede']) ?></p>
            <ul class="adm-sched-bullets mt-6">
                <?php foreach ($schedTest['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="adm-sched-forms py-16 lg:py-20" aria-labelledby="sched-forms-title">
    <div class="container">
        <div class="adm-sched-forms__panel" data-animate="fade-up">
            <h2 id="sched-forms-title" class="adm-sched-forms__title"><?= e($schedForms['title']) ?></h2>
            <?php foreach ($schedForms['paras'] as $para): ?>
                <p class="adm-sched-forms__copy"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="adm-sched-affil bg-white py-16 lg:py-20" aria-labelledby="sched-affil-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($schedAffiliation['eyebrow']) ?></p>
            <h2 id="sched-affil-title" class="section-title mt-4"><?= e($schedAffiliation['title']) ?></h2>
            <div class="space-y-4 mt-6">
                <?php foreach ($schedAffiliation['paras'] as $para): ?>
                    <p class="body-text"><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <div class="adm-sched-affil__panel">
                <h3 class="adm-sched-affil__panel-title">Achievements</h3>
                <ul class="adm-sched-affil__list">
                    <?php foreach ($schedAchievements as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="adm-sched-affil__pride"><?= e($schedPride) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="about-cta" aria-labelledby="sched-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Next step</p>
            <h2 id="sched-cta-title" class="section-title mt-4 !text-white">Ready to begin?</h2>
            <p class="about-cta__lede">
                Review the admission process, or contact Nasra School Head Office for campus-specific dates and form guidance.
            </p>
            <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
                <p class="about-cta__detail">
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                        <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                        <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-accent">
                Admission Process <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
