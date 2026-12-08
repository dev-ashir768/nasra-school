<?php
$openings = ['Nursery', 'Class 1', 'Class 6'];

$steps = [
    ['Download and print', 'Collect the Nasra School application form and print it.'],
    ['Fill in block letters', 'Complete the form by hand in block letters, with a blue or black pen.'],
    ['Submit at campus', 'Hand the form to the Admissions Office of the campus you are applying to. The submission fee is Rs. 500 and is non-refundable.'],
];

$documents = [
    'NADRA Form B and birth certificate',
    'Copy of the CNIC of either parent',
    'Three passport-size photographs of the student',
    'Transfer certificate from the previous school, for Primary and Secondary admissions',
];

$links = [
    ['Admission Process', 'admissions/admission-process', 'Documents, test, interview and how a seat is confirmed.'],
    ['Schedule', 'admissions/schedule', 'The January to April timeline for forms, tests and fee deadlines.'],
    ['Fee Structure', 'admissions/fee-structure', 'Monthly tuition, admission charges and annual fees for the academic year.'],
    ['Age Criteria', 'admissions/age-criteria', 'Age bands for Nursery, Class 1 and Class 6 at the time of admission.'],
    ['Scholarships', 'admissions/scholarships', 'Sibling support at admission, and a merit scholarship for strong results.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('admissions/admission-process-hero.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Admissions</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Admissions are open</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Nasra School welcomes aspiring students for the coming academic session. Nursery, Class 1 and Class 6 are open now.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Nursery</span>
            <span>Class 1</span>
            <span>Class 6</span>
        </div>
        <div class="mt-8 flex flex-wrap gap-3" data-animate="fade-up" data-delay="280">
            <a href="#apply" class="btn btn-accent">How to apply <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/50 !text-white hover:!bg-white hover:!text-primary">Plan a visit</a>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">This session</p>
            <h2 class="section-title mt-4">Where seats are open</h2>
            <p class="body-text mt-4">Limited seats may also be available in other grades. Contact the campus you have in mind for enrolment enquiries.</p>
        </div>
        <ul class="grid gap-4 sm:grid-cols-3 lg:col-span-7">
            <?php foreach ($openings as $grade): ?>
                <li class="border border-muted/15 bg-surface-soft px-6 py-8 text-center" data-animate="fade-up">
                    <p class="font-display text-2xl font-bold text-primary"><?= e($grade) ?></p>
                    <p class="mt-2 text-sm text-muted">Admissions open</p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section id="apply" class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Applying</p>
            <h2 class="section-title mt-4">Three steps to the Admissions Office</h2>
        </div>
        <ol class="mt-12 grid gap-6 lg:grid-cols-3">
            <?php foreach ($steps as $i => [$title, $copy]): ?>
                <li class="bg-white p-6" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                    <span class="font-display text-3xl font-bold text-accent">0<?= $i + 1 ?></span>
                    <h3 class="card-title mt-3"><?= e($title) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="mt-12 grid gap-8 lg:grid-cols-2">
            <div class="border border-muted/15 bg-white p-7" data-animate="fade-up">
                <h3 class="card-title">Documents to bring</h3>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-muted">
                    <?php foreach ($documents as $doc): ?>
                        <li class="flex gap-3"><i class="fa-solid fa-check mt-1 text-accent" aria-hidden="true"></i><span><?= e($doc) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="border border-muted/15 bg-white p-7" data-animate="fade-up" data-delay="80">
                <h3 class="card-title">Test and interview</h3>
                <p class="mt-4 text-sm leading-relaxed text-muted">Every applicant sits an admission test. After a successful test, a student may be invited for an oral assessment or interview.</p>
                <p class="mt-3 text-sm leading-relaxed text-muted">The school contacts parents with the test schedule once the form is in. Applicants who wish to be considered in a later academic year must apply again.</p>
                <a href="<?= base_url('admissions/admission-process') ?>" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-primary">Full admission process <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Plan the year</p>
            <h2 class="section-title mt-4">Everything families need</h2>
        </div>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($links as $i => [$label, $path, $copy]): ?>
                <li data-animate="fade-up" data-delay="<?= $i * 40 ?>">
                    <a href="<?= base_url($path) ?>" class="block h-full border border-black/5 p-6 hover:border-primary/30">
                        <h3 class="card-title"><?= e($label) ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Plan a visit</h2>
            <p class="mt-3 max-w-lg text-white/75">We are glad to arrange a campus tour. Call Head Office or send a message with a time that suits you.</p>
        </div>
        <div class="about-cta__actions">
            <a href="tel:<?= e(config('contact.tel')) ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary"><?= e(config('contact.phone')) ?></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
