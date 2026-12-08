<?php
$arts = [
    [
        'eyebrow' => 'Visual arts',
        'title'   => 'From Junior Prep to Secondary',
        'image'   => 'home/creativity.jpg',
        'alt'     => 'Visual arts at Nasra School',
        'paras'   => [
            'Art is offered at every academic level, from Junior Prep in Pre-Primary through Secondary. Students work in two dimensions — drawing, colouring and painting — and in three: papier-mâché, clay pottery and sculpture. The work exercises the creative side of the mind.',
            'Given the chance to express an artistic side, students produce astonishing work, with close attention to detail and a wide imaginative range.',
        ],
    ],
    [
        'eyebrow' => 'Literary arts',
        'title'   => 'Write clearly, speak eloquently',
        'image'   => 'facilities/library.webp',
        'alt'     => 'Reading and literary work at Nasra School',
        'paras'   => [
            'From Primary onwards, students meet a range of literary forms. Creative writing — English essays, short stories, poems, and novels in English literature — is compulsory. Competitive events are voluntary.',
            'Nasra School holds an annual Poetry Elocution contest and Urdu and English debates, notably the Nargis Farooq English Debate. Students also enter the International Kangaroo Linguistic Contest and spelling bees, including the Dawn Spelling Bee.',
            'The aim is practical: think clearly, write concisely and speak eloquently. Several graduates have gone on to degrees in communication and journalism and to national recognition.',
        ],
    ],
    [
        'eyebrow' => 'Performance',
        'title'   => 'Dance, drama and the mela',
        'image'   => 'home/leadership.jpg',
        'alt'     => 'Students performing at a Nasra School event',
        'paras'   => [
            'Performance arts include prepared dances and skits for drama festivals and cultural events. Students of every age bring movement, rhythm and acting together, often with spellbinding results.',
            'Talent shows and melas are a regular part of the year. Audiences come to watch students light up the stage. Recent campus performances are shared on the school’s Facebook page.',
        ],
    ],
    [
        'eyebrow' => 'Music',
        'title'   => 'A language the whole school speaks',
        'image'   => 'facilities/campus-overview.webp',
        'alt'     => 'Campus life at Nasra School',
        'paras'   => [
            'Music is everywhere at Nasra School: in classrooms, in halls and on stage. It is a fundamental part of Pre-Primary and Primary, with singing and music classes led by a trained teacher on keyboard, and instruments including drums, maracas and organ.',
            'Pre-Primary and Primary students take part in an annual concert. Secondary and Higher Secondary students perform voluntarily at school events, talent shows and Milad gatherings.',
        ],
    ],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/creativity.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life · Arts</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Creative Arts</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Visual art, literature, performance and music — four ways Nasra School students learn to see, write, move and sing.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Visual</span>
            <span>Literary</span>
            <span>Performance</span>
            <span>Music</span>
        </div>
    </div>
</section>

<?php foreach ($arts as $i => $art): ?>
<section class="<?= $i % 2 === 0 ? 'bg-white' : 'bg-surface-soft' ?> py-16 lg:py-20">
    <div class="container grid items-center gap-10 lg:grid-cols-2">
        <div class="<?= $i % 2 === 1 ? 'lg:order-2' : '' ?> overflow-hidden" data-animate="fade-up">
            <?= photo($art['image'], $art['alt'], 'aspect-[4/3] w-full') ?>
        </div>
        <div class="<?= $i % 2 === 1 ? 'lg:order-1' : '' ?>" data-animate="fade-up" data-delay="80">
            <p class="eyebrow"><?= e($art['eyebrow']) ?></p>
            <h2 class="section-title mt-4"><?= e($art['title']) ?></h2>
            <?php foreach ($art['paras'] as $para): ?>
                <p class="body-text mt-4"><?= e($para) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Arts beside the rest of campus life</h2>
            <p class="mt-3 max-w-lg text-white/75">Sport, service and student leadership sit alongside the studio and the stage.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('campus-life') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Campus Life</a>
            <a href="<?= base_url('campus-life/activities-calendar') ?>" class="btn btn-accent">Activities Calendar <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
