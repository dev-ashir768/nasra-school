<?php
/**
 * Academics · Pre-Primary — ECED ages 2.5–5.5
 */

$levels = [
    [
        'ages'  => '2.5 – 3.5 years',
        'label' => 'Junior Prep',
        'copy'  => 'Gentle beginnings — curiosity, language play, and settling into school with warmth and routine.',
    ],
    [
        'ages'  => '3.5 – 4.5 years',
        'label' => 'Middle Prep',
        'copy'  => 'Growing independence through stories, songs, shared play, and early literacy & numeracy foundations.',
    ],
    [
        'ages'  => '4.5 – 5.5 years',
        'label' => 'Senior Prep',
        'copy'  => 'Ready for Primary — confidence on stage and field, richer projects, and bi-weekly karate for grit and focus.',
    ],
];

$learning = [
    ['fa-book-open',       'Story corners',     'Dedicated reading spaces with books that invite wonder every day.'],
    ['fa-puzzle-piece',    'Toys & puzzles',    'Hands-on classrooms stocked for exploration, not just desk work.'],
    ['fa-palette',         'Art for free hand', 'Open-ended creativity that builds fine motor skill and voice.'],
    ['fa-music',           'Music & keyboard',  'Engaging sessions with a skilled piano / keyboard teacher.'],
    ['fa-tree',            'Outdoor play',      'Sandbox, swings, and climbing sets that grow strong bodies.'],
    ['fa-masks-theater',   'Annual concert',    'Young pupils take the stage early — building presence and pride.'],
];

$experiences = [
    [
        'eyebrow' => 'Holistic growth',
        'title'   => 'Sports & games',
        'copy'    => 'Individual and group play that builds a lithe body and a curious mind — team spirit, respect, and cooperation from the start. The annual Pre-Primary Sports Day brings team races, PT displays, and joyful performances families remember.',
        'tag'     => 'Sports Day · PT displays',
    ],
    [
        'eyebrow' => 'Senior Prep',
        'title'   => 'Karate',
        'copy'    => 'A professional karate teacher hosts bi-weekly sessions for Senior Prep students — discipline, coordination, and confidence in equal measure.',
        'tag'     => 'Bi-weekly sessions',
    ],
    [
        'eyebrow' => 'Year’s end',
        'title'   => 'Annual Project Day',
        'copy'    => 'Art, maths, and science projects on display — creativity and year-long progress from our ECED programme. Parents, management, and staff are welcome to celebrate with us.',
        'tag'     => 'Art · Maths · Science',
    ],
];

$siblingStages = [
    ['Primary',          'academics/primary',          'Strong foundations in literacy, numeracy and character.'],
    ['Secondary',        'academics/secondary',        'Concept-driven learning with leadership and expression.'],
    ['Higher Secondary', 'academics/higher-secondary', 'College-ready pathways with purpose and ambition.'],
];
?>

<section class="academic-stage-hero">
    <div class="academic-stage-hero__media" aria-hidden="true">
        <?= photo('home/pre-primary.jpg', '', 'h-full w-full') ?>
    </div>
    <div class="academic-stage-hero__scrim" aria-hidden="true"></div>
    <div class="container academic-stage-hero__content">
        <p class="about-hero__kicker" data-animate="fade-up">Academics · Pre-Primary</p>
        <h1 class="about-hero__title !text-white !max-w-xl" data-animate="fade-up" data-delay="80">Where first steps become lifelong love of learning</h1>
        <p class="about-hero__lede !max-w-lg" data-animate="fade-up" data-delay="160">
            Early Childhood Education Development (ECED) at Nasra — play, stories, art, music and outdoor wonder for ages 2.5 to 5.5.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>ECED</span>
            <span>Ages 2.5–5.5</span>
            <span>Play-based</span>
        </div>
    </div>
</section>

<section class="academic-stage-levels py-16 lg:py-24" aria-labelledby="pp-levels-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Pre-Primary levels</p>
            <h2 id="pp-levels-title" class="section-title mt-4">Three years of growing readiness</h2>
            <p class="lead mt-4">Each band meets children where they are — never rushed, always invited to explore.</p>
        </div>

        <ol class="academic-stage-levels__grid mt-12">
            <?php foreach ($levels as $i => $level): ?>
                <li class="academic-stage-level" data-animate="fade-up" data-delay="<?= (int) ($i * 80) ?>">
                    <span class="academic-stage-level__index" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p class="academic-stage-level__ages"><?= e($level['ages']) ?></p>
                    <h3 class="academic-stage-level__label"><?= e($level['label']) ?></h3>
                    <p class="academic-stage-level__copy"><?= e($level['copy']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="bg-white py-16 lg:py-24" aria-labelledby="pp-learning-title">
    <div class="container grid gap-12 lg:grid-cols-12 lg:items-start lg:gap-16">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Learning model &amp; facilities</p>
            <h2 id="pp-learning-title" class="section-title mt-4">ECED that feels like joy</h2>
            <p class="mt-4 font-script text-2xl text-primary/70">Curious minds, caring hands</p>
            <p class="body-text mt-6">
                Early Childhood Education Development focuses on engaging young children through story-time readings, indoor and outdoor games, sing-alongs, colouring, and team sports. Vibrant classrooms feature educational toys, puzzles, and books in designated reading corners — an interactive, enjoyable start to school life.
            </p>
            <p class="body-text mt-4">
                Free-hand art classes and music sessions with a skilled piano / keyboard teacher prepare pupils for the annual pre-primary concert, where they showcase talent live on stage and grow confidence from a tender age.
            </p>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <ul class="academic-stage-amenities">
                <?php foreach ($learning as $i => [$icon, $title, $copy]): ?>
                    <li class="academic-stage-amenity" data-animate="fade-up" data-delay="<?= min($i * 40, 200) ?>">
                        <span class="academic-stage-amenity__icon" aria-hidden="true">
                            <i class="fa-solid <?= e($icon) ?>"></i>
                        </span>
                        <div>
                            <h3 class="academic-stage-amenity__title"><?= e($title) ?></h3>
                            <p class="academic-stage-amenity__copy"><?= e($copy) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="academic-stage-experiences py-16 lg:py-24" aria-labelledby="pp-exp-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Diverse experiences</p>
            <h2 id="pp-exp-title" class="section-title mt-4">Body, mind, and stage</h2>
            <p class="lead mt-4">Holistic education for balanced excellence — physical activity, focus, and creative showcases.</p>
        </div>

        <div class="academic-stage-experiences__list mt-12">
            <?php foreach ($experiences as $i => $exp): ?>
                <article class="academic-stage-exp" data-animate="fade-up" data-delay="<?= (int) ($i * 70) ?>">
                    <p class="academic-stage-exp__eyebrow"><?= e($exp['eyebrow']) ?></p>
                    <h3 class="academic-stage-exp__title"><?= e($exp['title']) ?></h3>
                    <p class="academic-stage-exp__copy"><?= e($exp['copy']) ?></p>
                    <p class="academic-stage-exp__tag"><?= e($exp['tag']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="academic-stage-admit py-16 lg:py-20" aria-labelledby="pp-admit-title">
    <div class="container academic-stage-admit__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Admissions</p>
            <h2 id="pp-admit-title" class="section-title mt-4 !text-white">Joining Pre-Primary</h2>
            <p class="mt-4 max-w-xl text-white/75">
                Before enrolment, each child sits a short assessment and parents attend an interview. Socialisation skills are considered carefully so every child lands in the right room.
            </p>
        </div>
        <div class="academic-stage-admit__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Enquire now <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Visit a campus</a>
        </div>
    </div>
</section>

<section class="bg-white py-14 lg:py-16" aria-labelledby="pp-next-title">
    <div class="container">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-animate="fade-up">
            <div>
                <p class="eyebrow">Continue the journey</p>
                <h2 id="pp-next-title" class="section-title mt-3">Next academic stages</h2>
            </div>
        </div>
        <ul class="academic-stage-siblings mt-8">
            <?php foreach ($siblingStages as $i => [$label, $path, $blurb]): ?>
                <li data-animate="fade-up" data-delay="<?= (int) ($i * 60) ?>">
                    <a href="<?= base_url($path) ?>" class="academic-stage-sibling">
                        <span class="academic-stage-sibling__label"><?= e($label) ?></span>
                        <span class="academic-stage-sibling__copy"><?= e($blurb) ?></span>
                        <i class="fa-solid fa-arrow-right academic-stage-sibling__go" aria-hidden="true"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about Pre-Primary?</h2>
            <p class="mt-3 max-w-lg text-white/75">Talk to our team or explore how Nasra has grown since 1949.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
