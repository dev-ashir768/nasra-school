<?php
$offers = [
    [
        'eyebrow' => 'At admission',
        'title'   => 'Sibling discount',
        'copy'    => 'For up to three children in a family, Nasra School offers a tuition-fee discount of 20% to 25% for the first academic year only, and a 50% discount on the admission fee for the second and third child. The concession is applied at the time of admission.',
    ],
    [
        'eyebrow' => 'Classes 4–8',
        'title'   => 'Merit scholarship',
        'copy'    => 'Students in Classes 4 to 8 who secure 90% and also finish first in their class receive a full scholarship for one academic year.',
    ],
    [
        'eyebrow' => 'Need',
        'title'   => 'Full-tuition support',
        'copy'    => 'About one in ten enrolled students studies on a full-tuition scholarship. That support is need-based, including orphans and children of widows. Families who wish to fund a place can do so through Giving to Education.',
    ],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/fee-age-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions · Aid</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Scholarships</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Financial assistance at Nasra School: sibling support when a family joins, and a full year of fees for outstanding results.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Siblings</span>
            <span>Merit</span>
            <span>Need-based</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-6 lg:grid-cols-3">
        <?php foreach ($offers as $i => $offer): ?>
            <article class="border border-muted/15 bg-surface-soft p-7" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                <p class="eyebrow"><?= e($offer['eyebrow']) ?></p>
                <h2 class="card-title mt-3"><?= e($offer['title']) ?></h2>
                <p class="mt-4 text-sm leading-relaxed text-muted"><?= e($offer['copy']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-16">
    <div class="container max-w-3xl text-center" data-animate="fade-up">
        <h2 class="section-title">Quality education, kept within reach</h2>
        <p class="lead mt-4">Nasra School provides a strong education at an affordable fee, in a safe environment with modern facilities. Scholarships and sibling concessions are part of that promise.</p>
        <p class="mt-6 text-sm text-muted">Confirm the concession that applies to your family with the campus Admissions Office before you pay.</p>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Fees, ages and the process</h2>
            <p class="mt-3 max-w-lg text-white/75">Pair this page with the fee structure and the admission steps before you submit a form.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Fee Structure</a>
            <a href="<?= base_url('admissions') ?>" class="btn btn-accent">Admissions <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
