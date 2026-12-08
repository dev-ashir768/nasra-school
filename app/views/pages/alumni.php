<?php
require APP_PATH . '/data/alumni.php';

foreach ($notableAlumni as &$alum) {
    $alum['photoPath'] = 'alumni/' . $alum['slug'] . '.jpg';
    $alum['hasPhoto']  = is_file(PUBLIC_PATH . '/assets/images/' . $alum['photoPath']);
}
unset($alum);

$contactEmail = trim((string) (config('contact.email') ?? ''));
$registerHref = $contactEmail !== ''
    ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode('Alumni registration interest')
    : base_url('contact');
$registerIsMail = $contactEmail !== '';
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/hero-banner-05.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Alumni</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Once a Nasrarian, always</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From these classrooms to stages, stadiums, courtrooms and labs — reconnect with your alma mater and the network that grew with you.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Since 1949</span>
            <span>500,000+ graduates</span>
            <span>Five campuses</span>
        </div>
        <div class="mt-8" data-animate="fade-up" data-delay="280">
            <a href="#register" class="btn btn-accent">Register as Alumni <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="alumni-hub-message bg-white py-16 lg:py-20" aria-labelledby="alumni-message-title">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow"><?= e($alumniMessage['eyebrow']) ?></p>
            <h2 id="alumni-message-title" class="section-title mt-4"><?= e($alumniMessage['title']) ?></h2>
            <p class="mt-3 text-sm text-muted"><?= e($alumniMessage['role']) ?></p>
        </div>
        <div class="lg:col-span-8 space-y-4" data-animate="fade-up" data-delay="80">
            <?php foreach ($alumniMessage['paras'] as $para): ?>
                <p class="body-text"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="alumni-hub-notables py-16 lg:py-20" aria-labelledby="alumni-notables-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Notable Nasrarians</p>
            <h2 id="alumni-notables-title" class="section-title mt-4">They walked these halls</h2>
            <p class="lead mt-4">A handful of graduates making their mark across the world.</p>
        </div>

        <ul class="alumni-hub-grid mt-12">
            <?php foreach ($notableAlumni as $i => $alum): ?>
                <li class="alumni-hub-card" data-animate="fade-up" data-delay="<?= (int) ($i * 40) ?>">
                    <div class="alumni-hub-card__portrait">
                        <?php if ($alum['hasPhoto']): ?>
                            <?= photo($alum['photoPath'], $alum['name'], 'alumni-hub-card__img') ?>
                        <?php else: ?>
                            <span class="alumni-hub-card__mono" aria-hidden="true"><?= e($alum['initials']) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="alumni-hub-card__field"><?= e($alum['field']) ?></p>
                    <h3 class="alumni-hub-card__name"><?= e($alum['name']) ?></h3>
                    <p class="alumni-hub-card__role"><?= e($alum['role']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="alumni-hub-voices bg-white py-16 lg:py-20" aria-labelledby="alumni-voices-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">What alumni say</p>
            <h2 id="alumni-voices-title" class="section-title mt-4">Voices of Nasra</h2>
        </div>
        <ul class="alumni-hub-quotes mt-12">
            <?php foreach ($alumniTestimonials as $i => [$name, $role, $quote]): ?>
                <li class="alumni-hub-quote" data-animate="fade-up" data-delay="<?= (int) ($i * 50) ?>">
                    <blockquote><?= e($quote) ?></blockquote>
                    <footer>
                        <span class="alumni-hub-quote__name"><?= e($name) ?></span>
                        <span class="alumni-hub-quote__role"><?= e($role) ?></span>
                    </footer>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="alumni-hub-events py-12 lg:py-14" aria-labelledby="alumni-events-title">
    <div class="container max-w-3xl text-center" data-animate="fade-up">
        <p class="eyebrow justify-center">Events</p>
        <h2 id="alumni-events-title" class="section-title mt-4">Reunions &amp; network moments</h2>
        <p class="lead mt-4">Alumni gatherings and network events will be listed here as they are announced.</p>
    </div>
</section>

<section id="register" class="alumni-hub-register" aria-labelledby="alumni-register-title">
    <div class="container alumni-hub-register__panel" data-animate="fade-up">
        <p class="eyebrow !text-accent">Join the network</p>
        <h2 id="alumni-register-title" class="section-title mt-4 !text-white">Register as Alumni</h2>
        <p class="alumni-hub-register__lede">
            Online registration is coming soon. Meanwhile, email us to reconnect — tell us your name, campus, and graduating year.
        </p>
        <p class="alumni-hub-register__chip">Coming soon</p>
        <div class="alumni-hub-register__actions">
            <a href="<?= e($registerHref) ?>" class="btn btn-accent">
                <?= $registerIsMail ? 'Email alumni desk' : 'Contact Us' ?>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <?php if ($registerIsMail): ?>
                <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact</a>
            <?php endif; ?>
        </div>
    </div>
</section>