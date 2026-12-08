<?php
require APP_PATH . '/data/age-criteria.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Age criteria enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/fee-age-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Age</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Age Criteria</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Clear entry ages for Nursery, Class 1 and Class 6 — checked at the time of admission.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Nursery</span>
            <span>Class 1</span>
            <span>Class 6</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#ages" class="btn btn-accent">View age bands <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Fee Structure</a>
        </div>
    </div>
</section>

<section class="adm-age-intro bg-white py-16 lg:py-20" aria-labelledby="age-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($ageIntro['eyebrow']) ?></p>
            <h2 id="age-intro-title" class="section-title mt-4"><?= e($ageIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <?php foreach ($ageIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="ages" class="adm-age-bands py-16 lg:py-20" aria-labelledby="age-bands-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Entry points</p>
            <h2 id="age-bands-title" class="section-title mt-4">Age requirements</h2>
        </div>
        <ul class="adm-age-grid mt-12">
            <?php foreach ($ageBands as $i => $band): ?>
                <li class="adm-age-card" data-animate="fade-up" data-delay="<?= (int) min($i * 80, 240) ?>">
                    <p class="adm-age-card__level"><?= e($band['level']) ?></p>
                    <h3 class="adm-age-card__class"><?= e($band['class']) ?></h3>
                    <p class="adm-age-card__age"><?= e($band['age']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="adm-age-note mt-10" data-animate="fade-up">Students must meet the age eligibility criteria at the time of admission.</p>
    </div>
</section>

<section class="about-cta" aria-labelledby="age-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Next step</p>
            <h2 id="age-cta-title" class="section-title mt-4 !text-white">Plan your application</h2>
            <p class="about-cta__lede">Review fees for AY 2026–27, or contact Nasra School for campus guidance.</p>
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
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-accent">Fee Structure <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
