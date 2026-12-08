<?php
$tracks = [
    ['fa-landmark', 'Leadership programmes', 'campus-life/leadership-programs', 'Model United Nations and a student council that learns to listen, decide and speak with confidence.'],
    ['fa-microphone', 'Debate', 'campus-life/creative-arts', 'English and Urdu debates, including the Nargis Farooq English Debate, that build eloquence in public.'],
    ['fa-hands-holding-heart', 'Community service', 'campus-life/community-service', 'Tree plantation, beach clean-ups, reduce-reuse-recycle, and gifts for families who need them.'],
    ['fa-masks-theater', 'Performance', 'campus-life/creative-arts', 'Dance, drama, talent shows and campus melas that give creative expression a stage.'],
    ['fa-music', 'Music', 'campus-life/creative-arts', 'Classroom music, the school band, concerts and performances at school gatherings.'],
    ['fa-futbol', 'Sports', 'campus-life/sports', 'Cricket, table tennis and girls’ throwball, from house matches to city tournaments.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/creativity.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Extraordinary extracurriculars</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Sport, debate, service, performance and leadership so every Nasrarian finds a voice and a direction.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Sport</span>
            <span>Arts</span>
            <span>Service</span>
            <span>Leadership</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Student life</p>
            <h2 class="section-title mt-4">Never a dull moment</h2>
        </div>
        <div class="space-y-4 lg:col-span-7" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Alongside competitive sport, Nasra School encourages academic and creative co-curriculars: leadership programmes that grow bold perspectives; English and Urdu debates that demand public speaking; community service that builds character; dance and drama; music, including the school band and talent shows; and field trips to landmarks and museums that feed curiosity and respect for culture.
            </p>
            <p class="body-text">
                Whichever group a student joins, the road leads toward self-discovery. We believe each child should have a unique voice and a sound direction for the future. Camaraderie, respect and teamwork stay constant.
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($tracks as $i => [$icon, $title, $path, $copy]): ?>
            <a href="<?= base_url($path) ?>" class="group border border-muted/15 bg-white p-6 transition hover:border-primary/30" data-animate="fade-up" data-delay="<?= $i * 40 ?>">
                <i class="fa-solid <?= e($icon) ?> text-xl text-accent" aria-hidden="true"></i>
                <h3 class="card-title mt-4"><?= e($title) ?></h3>
                <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary">Read more <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-0.5"></i></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid items-center gap-10 lg:grid-cols-2">
        <div data-animate="fade-up">
            <p class="eyebrow">Obhartay Sitaray</p>
            <h2 class="section-title mt-4">A winning voice in pop</h2>
            <p class="body-text mt-4">
                Obhartay Sitaray is one of The Citizens Foundation’s most colourful events. Students raise funds for education and celebrate music at the same time. Schools across Karachi send singers to support children who might otherwise stay out of school.
            </p>
            <p class="body-text mt-4">
                Nasra School was among about 140 schools in the 2018 edition, sending two finalists to the Grand Finale: Khizer Hussain of Class 4 and Faiz Fawwad of Class 8. Khizer received a trophy for “a winning voice in pop”.
            </p>
        </div>
        <div class="overflow-hidden" data-animate="fade-up" data-delay="80">
            <?= photo('home/leadership.jpg', 'Nasra School students on stage and in campus life', 'aspect-[4/3] w-full') ?>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">See the year unfold</h2>
            <p class="mt-3 max-w-lg text-white/75">Sports days, debates, assemblies and holidays are listed on the activities calendar.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('campus-life/activities-calendar') ?>" class="btn btn-accent">Activities Calendar <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('campus-life/sports') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Sports</a>
        </div>
    </div>
</section>
