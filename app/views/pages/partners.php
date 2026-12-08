<?php
require APP_PATH . '/data/partners.php';

foreach ($partnerLogos as &$logo) {
    $candidates = [
        $logo['slug'] . '.png',
        $logo['slug'] . '.webp',
        $logo['slug'] . '.jpg',
        $logo['slug'] . '.jpeg',
        $logo['slug'] . '.svg',
    ];
    $logo['file'] = null;
    foreach ($candidates as $file) {
        if (is_file(PUBLIC_PATH . '/assets/images/partners/' . $file)) {
            $logo['file'] = $file;
            break;
        }
    }
}
unset($logo);

$mailHref = 'mailto:' . $partnersContact['email']
    . '?subject=' . rawurlencode('Partnership enquiry — Nasra School');
$telHref = 'tel:' . config('contact.tel');
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/hero-banner-03.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Community · Partners</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Meaningful collaborations</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Reputable organizations sharing knowledge, resources and time so Nasra School students and teachers thrive in a fast-paced world.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>STEM</span>
            <span>English</span>
            <span>Environment</span>
            <span>Mentorship</span>
        </div>
        <div class="mt-8" data-animate="fade-up" data-delay="280">
            <a href="#partner-with-us" class="btn btn-accent">Partner with us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="partners-intro bg-white py-16 lg:py-20" aria-labelledby="partners-intro-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($partnersIntro['eyebrow']) ?></p>
            <h2 id="partners-intro-title" class="section-title mt-4"><?= e($partnersIntro['title']) ?></h2>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($partnersIntro['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="partners-featured py-16 lg:py-20" aria-labelledby="partners-featured-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Featured collaborations</p>
            <h2 id="partners-featured-title" class="section-title mt-4">Learning beyond the classroom</h2>
            <p class="lead mt-4">Recent partnerships that brought new skills, awareness and opportunity to our campuses.</p>
        </div>

        <ul class="partners-list mt-12">
            <?php foreach ($featuredCollaborations as $i => $item): ?>
                <li class="partners-list__row" data-animate="fade-up" data-delay="<?= (int) min($i * 40, 200) ?>">
                    <div class="partners-list__meta">
                        <h3 class="partners-list__partner"><?= e($item['partner']) ?></h3>
                        <p class="partners-list__label"><?= e($item['label']) ?></p>
                    </div>
                    <p class="partners-list__blurb"><?= e($item['blurb']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="partners-logos py-16 lg:py-20" aria-labelledby="partners-logos-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Our partners</p>
            <h2 id="partners-logos-title" class="section-title mt-4">Organizations we work with</h2>
            <p class="lead mt-4">A network of institutions, foundations and companies supporting Nasra School students and teachers.</p>
        </div>

        <ul class="partners-grid mt-12">
            <?php foreach ($partnerLogos as $i => $logo): ?>
                <li class="partners-grid__tile" data-animate="fade-up" data-delay="<?= (int) min($i * 20, 240) ?>">
                    <?php if ($logo['file']): ?>
                        <img
                            src="<?= e(asset('images/partners/' . $logo['file'])) ?>"
                            alt="<?= e($logo['name']) ?>"
                            class="partners-grid__img"
                            loading="lazy"
                            decoding="async"
                        >
                    <?php else: ?>
                        <span class="partners-grid__name"><?= e($logo['name']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section id="partner-with-us" class="about-cta" aria-labelledby="partners-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Partner with us</p>
            <h2 id="partners-cta-title" class="section-title mt-4 !text-white">Speak, mentor, sponsor or visit</h2>
            <p class="about-cta__lede">
                For information on partnering with Nasra School as a speaker, mentor or sponsor of our students and teachers, organizing a workplace or landmark visit, or supporting our ongoing initiatives, please contact:
            </p>
            <div class="about-cta__person">
                <p class="about-cta__name"><?= e($partnersContact['name']) ?></p>
                <p class="about-cta__role"><?= e($partnersContact['role']) ?></p>
                <p class="about-cta__detail">
                    <a href="<?= e($mailHref) ?>"><?= e($partnersContact['email']) ?></a>
                </p>
                <p class="about-cta__detail">
                    Head Office:
                    <a href="<?= e($telHref) ?>"><?= e($partnersContact['phone']) ?></a>
                </p>
            </div>
        </div>
        <div class="about-cta__actions">
            <a href="<?= e($mailHref) ?>" class="btn btn-accent">
                Email <?= e($partnersContact['name']) ?>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
