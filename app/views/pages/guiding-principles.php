<?php
$principles = [
    [
        'label' => 'Mission',
        'title' => 'Affordable, high-quality education',
        'copy'  => 'To provide affordable, high-quality education to the children of underserved communities, bridging the education and gender gaps prevalent in the nation.',
    ],
    [
        'label' => 'Vision',
        'title' => 'An enlightened Pakistan',
        'copy'  => 'By effectuating a high-quality and low-cost educational system, we desire to attain an enlightened and empowered Pakistan.',
    ],
    [
        'label' => 'Motto',
        'title' => 'Tolerance',
        'copy'  => 'Tolerance is the hallmark of an educated, elevated and enlightened mindset. It is fair-mindedness beyond discrimination: understanding and respect for others’ religious beliefs, socioeconomic backgrounds and unique perspectives, without harsh judgment.',
    ],
];

$values = [
    ['Diligence', 'Hard work and perseverance lead to success at Nasra School.'],
    ['Fairness', 'Honesty and total transparency in our thoughts, words and actions. Student recognitions are solely merit-based.'],
    ['Ambition', 'Thirst for knowledge and drive for progress create aspiring students and even better citizens of the nation.'],
    ['Diversity & Individuality', 'We comprise a multilingual, multiethnic and religiously diverse group of uniquely talented individuals.'],
    ['Respect', 'Utmost respect for ourselves, our peers, our school including its facilities, and for the culture, tradition and history which have helped us become who we are today.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/hero-banner-02.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">About · Principles</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Guiding Principles</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Mission, vision, values and motto that have guided Nasra School since 1949 and still shape every classroom.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Mission</span>
            <span>Vision</span>
            <span>Values</span>
            <span>Motto</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow">Since 1949</p>
            <h2 class="section-title mt-4">Education as a right</h2>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Nasra School, established in 1949 by Nasra Wazir Ali (S.I.), believes in education as a fundamental right and necessity. For seven decades the school has worked to bridge the education gap, so the younger generation can reach opportunities too often reserved for the privileged.
            </p>
            <p class="body-text mt-4">
                The institution stands not only in age but in dedicated adherence to its founding principles. Those values, the mission and the vision guide teaching and resonate through classrooms, halls and hearts, embodying the dream of an enlightened and empowered Pakistan.
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container grid gap-6 lg:grid-cols-3">
        <?php foreach ($principles as $i => $item): ?>
            <article class="border border-muted/15 bg-white p-7" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                <p class="eyebrow"><?= e($item['label']) ?></p>
                <h2 class="card-title mt-3"><?= e($item['title']) ?></h2>
                <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($item['copy']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Values</p>
            <h2 class="section-title mt-4">How we teach and live</h2>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($values as $i => [$title, $text]): ?>
                <article class="border-l-4 border-accent bg-surface-soft p-6" data-animate="fade-up" data-delay="<?= $i * 50 ?>">
                    <h3 class="card-title"><?= e($title) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($text) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-primary py-16 text-white lg:py-20">
    <div class="container max-w-3xl" data-animate="fade-up">
        <p class="eyebrow !text-accent">Motto</p>
        <h2 class="section-title mt-4 !text-white">Tolerance</h2>
        <p class="mt-6 leading-relaxed text-white/80">
            In a world that is evolving rapidly, we teach children to expand their horizons, widen their circles of compassion and stay open to a more beautiful tomorrow. Tolerance paves the way for personal and collective growth, prosperity, and lasting peace.
        </p>
        <p class="mt-6 font-script text-3xl text-accent">The hallmark of an enlightened mindset</p>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">See the principles in practice</h2>
            <p class="mt-3 max-w-lg text-white/75">Read the school’s story, or meet the people who carry the mission forward.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('about/history') ?>" class="btn btn-accent">Our History <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
