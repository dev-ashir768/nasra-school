<?php
$stages = [
    ['Pre-Primary', 'academics/pre-primary', 'Ages 2.5–5.5', 'Play-based early childhood learning, story, sport and the first habits of school.', 'home/pre-primary.jpg'],
    ['Primary', 'academics/primary', 'Ages 5–9', 'Literacy, numeracy and a broad foundation in English, Urdu, mathematics and science.', 'home/primary.jpg'],
    ['Secondary', 'academics/secondary', 'Ages 10.5–15.5', 'A wide curriculum with science and general pathways toward higher education.', 'home/secondary.jpg'],
    ['Higher Secondary', 'academics/higher-secondary', 'AKU-EB HSSC', 'Conceptual learning, elective streams and a university-ready qualification.', 'home/higher-secondary.jpg'],
];

$akuPoints = [
    ['National curriculum', 'Syllabi follow Pakistan&apos; national curriculum, and examinations align with the national scheme of studies, in English and Urdu medium.'],
    ['Concept, not rote', 'Students are assessed on understanding and application of knowledge, with fair marking through an e-marking system.'],
    ['Recognised certificates', 'SSC and HSSC qualifications awarded by AKU-EB are accredited by the Higher Education Commission and the Inter-Board Committee of Chairmen.'],
    ['Affordable standard', 'International-standard secondary and higher secondary examinations, accessible at affordable fees.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('facilities/classroom.webp', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Academics</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Enriched learning for empowered living</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            From early childhood to AKU-EB higher secondary, Nasra School teaches for understanding across five campuses in Karachi.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Pre-Primary to XII</span>
            <span>AKU-EB</span>
            <span>English medium</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Stages</p>
            <h2 class="section-title mt-4">A path through school</h2>
            <p class="lead mt-4">Four stages, one standard of care. Choose a stage to see how learning is organised.</p>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2">
            <?php foreach ($stages as $i => [$label, $path, $meta, $copy, $image]): ?>
                <a href="<?= base_url($path) ?>" class="group overflow-hidden border border-primary/10 bg-white transition hover:border-primary/25" data-animate="fade-up" data-delay="<?= $i * 60 ?>">
                    <div class="aspect-[16/9] overflow-hidden">
                        <?= photo($image, $label . ' at Nasra School', 'h-full w-full transition duration-500 group-hover:scale-105') ?>
                    </div>
                    <div class="p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent"><?= e($meta) ?></p>
                        <h3 class="card-title mt-2"><?= e($label) ?></h3>
                        <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary">Explore <i class="fa-solid fa-arrow-right text-xs"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20" aria-labelledby="aku-title">
    <div class="container grid gap-12 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Why AKU-EB?</p>
            <h2 id="aku-title" class="section-title mt-4">Examinations built on understanding</h2>
            <p class="body-text mt-4">
                The Aga Khan University Examination Board offers secondary and higher secondary examinations of international standard, accessible at affordable fees. Nasra School&apos; Secondary and Higher Secondary programmes are affiliated with AKU-EB.
            </p>
        </div>
        <ul class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
            <?php foreach ($akuPoints as $i => [$title, $text]): ?>
                <li class="border border-primary/10 bg-white p-5" data-animate="fade-up" data-delay="<?= $i * 50 ?>">
                    <h3 class="card-title"><?= e($title) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted"><?= e($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow">Affiliation</p>
            <h2 class="section-title mt-4">A pioneer of AKU-EB</h2>
            <p class="body-text mt-4">
                Concerned about the state of school examinations in Pakistan, Nasra Wazir Ali (S.I.) helped convince the Aga Khan University to establish an independent secondary and higher secondary examination board with a clear, transparent assessment system. That work led to the SSC and HSSC programmes of AKU-EB.
            </p>
            <p class="body-text mt-4">
                She was a pioneer member of the Board, and Nasra School was among the first schools to gain affiliation in 2005. A practice examination followed in 2006, with the first composite examinations in 2007. Lubna Essa of the Saddar campus placed second in those board examinations and received a cash prize of Rs 15,000 at a ceremony in September 2007.
            </p>
        </div>
        <aside class="border-l-4 border-accent bg-surface-soft p-8 lg:col-span-5" data-animate="fade-up" data-delay="80">
            <p class="eyebrow">A lifeline</p>
            <h3 class="card-title mt-3">Need-based support</h3>
            <p class="mt-3 text-sm leading-relaxed text-muted">
                Approximately 10% of our enrolled students, in a school of about 11,000, study on a full-tuition scholarship. Support is solely need-based, including orphans and children of widows.
            </p>
            <a href="<?= base_url('community/giving') ?>" class="btn btn-primary mt-6">Giving to Education <i class="fa-solid fa-arrow-right"></i></a>
        </aside>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Ready to apply?</h2>
            <p class="mt-3 max-w-lg text-white/75">Admissions, age bands and fees sit together so families can plan the next step.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions') ?>" class="btn btn-accent">Admissions <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
