<?php
require APP_PATH . '/data/admission-process.php';

$contactEmail = trim((string) (config('contact.email') ?? ''));
$contactTel   = trim((string) (config('contact.tel') ?? ''));
$contactPhone = trim((string) (config('contact.phone') ?? ''));
$mailHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Admission enquiry — Nasra School')
    : base_url('contact');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/admission-process-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Process</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Every parent has a dream</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From Nursery to Class XII, Nasra School turns aspiration into achievement through balanced teaching and a clear path to joining our campuses.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Nursery–XII</span>
            <span>January cycle</span>
            <span>Test + interview</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#process" class="btn btn-accent">Start the process <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>

<section class="adm-vision bg-white py-16 lg:py-20" aria-labelledby="adm-vision-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($admVision['eyebrow']) ?></p>
            <h2 id="adm-vision-title" class="section-title mt-4"><?= e($admVision['title']) ?></h2>
        </div>
        <div class="lg:col-span-7 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($admVision['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
            <ul class="adm-pillars mt-8">
                <?php foreach ($admPillars as $pillar): ?>
                    <li class="adm-pillars__item"><?= e($pillar) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section id="process" class="adm-process py-16 lg:py-20" aria-labelledby="adm-process-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Application procedure</p>
            <h2 id="adm-process-title" class="section-title mt-4">Three clear stages</h2>
            <p class="lead mt-4">Documents, assessment, then interview and confirmation — so families always know the next step.</p>
        </div>

        <ol class="adm-rail mt-12">
            <?php foreach ($admSteps as $i => $step): ?>
                <li class="adm-rail__step" data-animate="fade-up" data-delay="<?= (int) min($i * 80, 240) ?>">
                    <div class="adm-rail__marker" aria-hidden="true"><?= (int) ($i + 1) ?></div>
                    <div class="adm-rail__body">
                        <h3 class="adm-rail__title"><?= e($step['title']) ?></h3>
                        <p class="adm-rail__lede"><?= e($step['lede']) ?></p>
                        <?php if (!empty($step['bullets'])): ?>
                            <ul class="adm-rail__list">
                                <?php foreach ($step['bullets'] as $bullet): ?>
                                    <li><?= e($bullet) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="adm-policy py-16 lg:py-20" aria-labelledby="adm-policy-title">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow"><?= e($admPolicy['eyebrow']) ?></p>
            <h2 id="adm-policy-title" class="section-title mt-4"><?= e($admPolicy['title']) ?></h2>
            <ul class="adm-policy__bullets mt-6">
                <?php foreach ($admPolicy['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <div class="adm-policy__panel">
                <h3 class="adm-policy__panel-title">To secure a seat after an offer</h3>
                <p class="adm-policy__panel-lede">Once a student is offered admission, parents must submit the required payments. These typically include:</p>
                <ul class="adm-payments">
                    <?php foreach ($admPayments as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <ul class="adm-notes">
                    <?php foreach ($admNotes as $note): ?>
                        <li><?= e($note) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="adm-transfer bg-white py-16 lg:py-20" aria-labelledby="adm-transfer-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($admTransfer['eyebrow']) ?></p>
            <h2 id="adm-transfer-title" class="section-title mt-4"><?= e($admTransfer['title']) ?></h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <ul class="adm-transfer__list">
                <?php foreach ($admTransfer['bullets'] as $bullet): ?>
                    <li><?= e($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="about-cta" aria-labelledby="adm-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Ready to apply</p>
            <h2 id="adm-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
            <p class="about-cta__lede">
                Questions about documents, test dates, or confirming a seat? Reach Nasra School Head Office and we will guide you to the right campus section.
            </p>
            <?php if ($contactPhone !== '' || $contactEmail !== ''): ?>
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
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">
                Contact Us <i class="fa-solid fa-arrow-right"></i>
            </a>
            <?php if ($contactEmail !== ''): ?>
                <a href="<?= e($mailHref) ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Email Admissions</a>
            <?php endif; ?>
        </div>
    </div>
</section>
