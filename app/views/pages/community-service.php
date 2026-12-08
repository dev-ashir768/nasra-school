<?php
$programmes = [
    ['fa-tree', 'Tree plantation', 'Planting for a greener city, including field trips such as the Green Pakistan planting at the Quaid’s Mausoleum.'],
    ['fa-water', 'Beach clean-ups', 'Annual drives along the shore. One clean-up was covered by Neo News.'],
    ['fa-recycle', 'Reduce, reuse, recycle', 'Habits that treat shared resources as something every student is responsible for.'],
    ['fa-hand-holding-heart', 'Fundraising for education', 'Students raise support so underprivileged children can stay in school, including work with The Citizens Foundation.'],
    ['fa-gift', 'Gifts for families in need', 'Collections and giving that show how a small act of kindness reaches someone who is struggling.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/sportsmanship.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life · Service</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Community Service</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Building character through compassion for people, and care for the place we all share.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Compassion</span>
            <span>Environment</span>
            <span>Citizenship</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Why we serve</p>
            <h2 class="section-title mt-4">Small acts, large impact</h2>
        </div>
        <div class="space-y-4 lg:col-span-7" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Love for humanity, concern for a complex ecosystem, and care for the earth’s resources sit at the front of Nasra School’s community service. Students meet these concerns early, so awareness grows into empathy and, where possible, into practical help.
            </p>
            <p class="body-text">
                They learn that each person has a role in the community’s progress: that a seemingly small kindness can matter enormously to someone who is suffering; that we share one environment; and that knowledge gained at school should benefit the wider community. That is how Nasrarians become productive citizens.
            </p>
            <p class="body-text">
                The work mirrors our founder, Nasra Wazir Ali (S.I.), whose tenet was simple: the selfless service of humanity is the most rewarding and noble purpose of life.
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">What students do</p>
            <h2 class="section-title mt-4">A handful of the work</h2>
        </div>
        <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($programmes as $i => [$icon, $title, $copy]): ?>
                <li class="border border-muted/15 bg-white p-6" data-animate="fade-up" data-delay="<?= $i * 50 ?>">
                    <i class="fa-solid <?= e($icon) ?> text-xl text-accent" aria-hidden="true"></i>
                    <h3 class="card-title mt-4"><?= e($title) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Service beyond the campus</h2>
            <p class="mt-3 max-w-lg text-white/75">Partners help students take this work into the city. Giving keeps scholarships within reach.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('community/partners') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Partners</a>
            <a href="<?= base_url('community/giving') ?>" class="btn btn-accent">Giving to Education <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
