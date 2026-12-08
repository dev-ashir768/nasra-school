<?php
require APP_PATH . '/data/fee-structure.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Fee structure enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/fee-age-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Fees</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Fee Structure</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Academic Year 2026–2027 — transparent tuition, admission and annual charges designed to keep quality education within reach.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>AY 2026–27</span>
            <span>PKR</span>
            <span>All campuses</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#tuition" class="btn btn-accent">View tuition <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('admissions/age-criteria') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Age Criteria</a>
        </div>
    </div>
</section>

<section class="adm-fee-intro bg-white py-16 lg:py-20" aria-labelledby="fee-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($feeIntro['eyebrow']) ?></p>
            <h2 id="fee-intro-title" class="section-title mt-4"><?= e($feeIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <?php foreach ($feeIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="tuition" class="adm-fee-tuition py-16 lg:py-20" aria-labelledby="fee-tuition-title">
    <div class="container">
        <div class="adm-fee-spotlight" data-animate="fade-up">
            <p class="adm-fee-spotlight__label"><?= e($feeTuition['label']) ?></p>
            <p class="adm-fee-spotlight__amount"><span class="adm-fee-spotlight__currency">Rs.</span> <?= e($feeTuition['amount']) ?></p>
            <p class="adm-fee-spotlight__period">per month</p>
            <p class="adm-fee-spotlight__note"><?= e($feeTuition['note']) ?></p>
        </div>
        <h2 id="fee-tuition-title" class="sr-only">Standard monthly tuition</h2>
    </div>
</section>

<section class="adm-fee-boards bg-white py-16 lg:py-20" aria-labelledby="fee-admission-title">
    <div class="container grid gap-10 lg:grid-cols-2">
        <div data-animate="fade-up">
            <p class="eyebrow">One-time &amp; admin</p>
            <h2 id="fee-admission-title" class="section-title mt-4">Admission charges</h2>
            <ul class="adm-fee-rows mt-8">
                <?php foreach ($feeAdmissionCharges as $row): ?>
                    <li class="adm-fee-rows__item">
                        <span class="adm-fee-rows__label"><?= e($row['label']) ?></span>
                        <span class="adm-fee-rows__amount">Rs. <?= e($row['amount']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="adm-fee-note mt-6"><?= e($feeAdmissionNote) ?></p>
        </div>
        <div data-animate="fade-up" data-delay="80">
            <p class="eyebrow">Yearly</p>
            <h2 id="fee-annual-title" class="section-title mt-4">Annual charges</h2>
            <ul class="adm-fee-rows mt-8" aria-labelledby="fee-annual-title">
                <?php foreach ($feeAnnual as $row): ?>
                    <li class="adm-fee-rows__item">
                        <span class="adm-fee-rows__label"><?= e($row['level']) ?></span>
                        <span class="adm-fee-rows__amount">Rs. <?= e($row['amount']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="about-cta" aria-labelledby="fee-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Questions about fees</p>
            <h2 id="fee-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
            <p class="about-cta__lede">Confirm campus-specific details, or check age eligibility before you apply.</p>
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
            <a href="<?= base_url('admissions/age-criteria') ?>" class="btn btn-accent">Age Criteria <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
