<?php
$pillars = [
    [
        'eyebrow' => 'Partners',
        'title'   => 'Learning with others',
        'path'    => 'community/partners',
        'copy'    => 'Nasra School works with organisations that share knowledge, time and resources — STEM careers, English programmes, teacher training, tree plantation and more.',
        'cta'     => 'Meet our partners',
    ],
    [
        'eyebrow' => 'Alumni',
        'title'   => 'A lifetime of Nasrarians',
        'path'    => 'community/alumni',
        'copy'    => 'Graduates in public life, sport, the arts and the professions. Register your interest and stay part of the school that shaped you.',
        'cta'     => 'Alumni network',
    ],
    [
        'eyebrow' => 'Giving',
        'title'   => 'Education, funded forward',
        'path'    => 'community/giving',
        'copy'    => 'Scholarships, Zakat, the endowment and gifts in kind keep quality schooling within reach of families who need it.',
        'cta'     => 'Giving to Education',
    ],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/sportsmanship.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Community</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">A school held by many hands</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Partners, alumni and donors extend Nasra School beyond the classroom — into the city, and into the next generation.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Partners</span>
            <span>Alumni</span>
            <span>Giving</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-6 lg:grid-cols-3">
        <?php foreach ($pillars as $i => $item): ?>
            <article class="flex flex-col border border-muted/15 bg-surface-soft p-7" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                <p class="eyebrow"><?= e($item['eyebrow']) ?></p>
                <h2 class="card-title mt-3"><?= e($item['title']) ?></h2>
                <p class="mt-4 flex-1 text-sm leading-relaxed text-muted"><?= e($item['copy']) ?></p>
                <a href="<?= base_url($item['path']) ?>" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-primary"><?= e($item['cta']) ?> <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Why we partner</p>
            <h2 class="section-title mt-4">Collaborations that forge success</h2>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Nasra School partners with reputable organisations so students and teachers meet new learning: technology, and the social, environmental and health questions Pakistan is living with. We are grateful to everyone who has shared knowledge, resources and time.
            </p>
            <p class="body-text mt-4">
                To partner as a speaker, mentor or sponsor, to arrange a workplace or landmark visit, or to support an initiative already underway, write to the partnerships desk.
            </p>
            <a href="<?= base_url('community/partners') ?>#partner-with-us" class="btn btn-primary mt-8">Partner with us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Students serve the city too</h2>
            <p class="mt-3 max-w-lg text-white/75">Beach clean-ups, plantations and fundraising sit on the community service page.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('campus-life/community-service') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Community Service</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
