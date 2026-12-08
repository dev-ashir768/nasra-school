<?php
/**
 * Faculty drivers of progress, CPD, campus academic leadership.
 */

$stats = [
    ['550+', 'Teaching faculty across five campuses'],
    ['~90%', 'Women educators leading classrooms'],
    ['Weekly', 'CPD sessions every Saturday'],
];

$campuses = [
    [
        'id'    => 'malir',
        'name'  => 'Malir Campus',
        'leaders' => [
            ['Ms. Shafaq Owais', 'Headmistress · Pre-Primary', 'shafaq-owais', 'SO'],
            ['Ms. Zakia Sayeed', 'Headmistress · Primary', 'zakia-sayeed', 'ZS'],
            ['Ms. Weera Fatima', 'Headmistress · Secondary', 'weera-fatima', 'WF'],
        ],
    ],
    [
        'id'    => 'north-karachi',
        'name'  => 'North Karachi Campus',
        'leaders' => [
            ['Ms. Kiran', 'Principal', 'kiran', 'MK'],
            ['Ms. Ghazal Ameem', 'Headmistress · Pre-Primary', 'ghazal-ameem', 'GA'],
            ['Ms. Noreen Kamran', 'Headmistress · Primary', 'noreen-kamran', 'NK'],
            ['Ms. Misbah Usman', 'Headmistress · Secondary', 'misbah-usman', 'MU'],
        ],
    ],
    [
        'id'    => 'saddar',
        'name'  => 'Saddar Campus',
        'leaders' => [
            ['Ms. Asma Rafiq', 'Principal', 'asma-rafiq', 'AR'],
            ['Ms. Azmeena Ameen Pirani', 'Headmistress · Pre-Primary (Morning)', 'azmeena-ameen-pirani', 'AP'],
            ['Ms. Shahla Zafar', 'Headmistress · Primary (Morning)', 'shahla-zafar', 'SZ'],
            ['Ms. Asma Naseer', 'Headmistress · Secondary (Morning)', 'asma-naseer', 'AN'],
            ['Ms. Samina Naveed', 'Headmistress · Secondary (Afternoon)', 'samina-naveed', 'SN'],
        ],
    ],
];

$facultyImage = static function (string $slug): ?string {
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        $rel = "faculty/{$slug}.{$ext}";
        if (is_file(PUBLIC_PATH . '/assets/images/' . $rel)) {
            return $rel;
        }
    }
    return null;
};
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('faculty/teacher-training.webp', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">About · Faculty</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Our Faculty</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            The inspirational backbone of the Nasra family educators who drive student success every day across Karachi.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>550+ teachers</span>
            <span>Five campuses</span>
            <span>Weekly CPD</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-24">
    <div class="container grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Drivers of progress</p>
            <h2 class="section-title mt-4">Teachers at the heart of Nasra</h2>
            <p class="mt-4 font-script text-2xl text-primary/70">Extraordinary faculty create extraordinary students</p>
            <p class="body-text mt-6">
                Constituting the most fundamental component of the Nasra family our inspirational heroes, idols and unyielding backbone the assiduous teachers of Nasra School are the true drivers of student success.
            </p>
            <p class="body-text mt-4">
                With over 550 teaching faculty (of which nearly 90% are female), we keep our teacher–student ratio as small as economically possible, especially in the foundational pre-primary and primary years, to ensure individualised attention and close monitoring of progress in every area.
            </p>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="100">
            <ul class="faculty-stats">
                <?php foreach ($stats as $i => [$value, $label]): ?>
                    <li class="faculty-stats__item" data-animate="fade-up" data-delay="<?= 100 + $i * 70 ?>">
                        <p class="faculty-stats__value"><?= e($value) ?></p>
                        <p class="faculty-stats__label"><?= e($label) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="overflow-hidden bg-surface-soft py-16 lg:py-24">
    <div class="container grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5" data-animate="fade-right">
            <div class="faculty-cpd__frame">
                <?php if (is_file(PUBLIC_PATH . '/assets/images/faculty/teacher-training.webp')): ?>
                    <?= photo('faculty/teacher-training.webp', 'Nasra School teachers in a professional development session', 'h-full w-full') ?>
                <?php else: ?>
                    <?= photo('home/principal.jpg', 'Nasra School educators', 'h-full w-full') ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow">Growth mindset</p>
            <h2 class="section-title mt-4">Continuous Professional Development</h2>
            <p class="body-text mt-6 max-w-xl">
                To enhance the competency and expertise of our Primary and Secondary teachers, Nasra School prioritises Continuous Professional Development (CPD). Regular training programmes, tailored to specific needs, run throughout the year.
            </p>
            <p class="body-text mt-4 max-w-xl">
                Nasra School conducts weekly CPD sessions every Saturday at each campus, covering a range of subjects. Our teachers often recruited from the local community build stronger pedagogical skills for the ultimate benefit of students.
            </p>
            <ul class="faculty-cpd__list">
                <li>Weekly Saturday CPD at every campus</li>
                <li>Subject-focused, need-based training</li>
                <li>Community educators growing with the school</li>
            </ul>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-24" aria-labelledby="leadership-title">
    <div class="container">
        <div class="max-w-2xl" data-animate="fade-up">
            <p class="eyebrow">Campus leadership</p>
            <h2 id="leadership-title" class="section-title mt-4">Principals &amp; headmistresses</h2>
            <p class="lead mt-4">
                Academic leaders who guide teaching and learning on each campus the people closest to our classrooms.
            </p>
            <nav class="faculty-nav" aria-label="Campuses">
                <?php foreach ($campuses as $campus): ?>
                    <a href="#campus-<?= e($campus['id']) ?>"><?= e($campus['name']) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>

        <?php foreach ($campuses as $ci => $campus): ?>
            <div id="campus-<?= e($campus['id']) ?>" class="faculty-campus <?= $ci === 0 ? 'mt-14 lg:mt-16' : 'mt-16 lg:mt-20' ?>">
                <div class="faculty-campus__head" data-animate="fade-up">
                    <h3 class="title-sm"><?= e($campus['name']) ?></h3>
                    <span class="faculty-campus__count"><?= count($campus['leaders']) ?> leaders</span>
                </div>
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <?php foreach ($campus['leaders'] as $li => $leader):
                        [$name, $role, $slug, $initials] = $leader;
                        $img = $facultyImage($slug);
                    ?>
                        <article class="faculty-leader" data-animate="fade-up" data-delay="<?= min($li * 50, 250) ?>">
                            <div class="faculty-leader__photo">
                                <?php if ($img): ?>
                                    <?= photo($img, $name, 'h-full w-full') ?>
                                <?php else: ?>
                                    <div class="flex h-full w-full items-center justify-center" aria-hidden="true">
                                        <span class="font-display text-3xl font-black tracking-wide text-accent"><?= e($initials) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="faculty-leader__body">
                                <h3 class="faculty-leader__name"><?= e($name) ?></h3>
                                <p class="faculty-leader__role"><?= e($role) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Join the Nasra family</h2>
            <p class="mt-3 max-w-lg text-white/75">
                Extraordinary faculty create extraordinary students. Questions about campuses, teaching careers, or a visit we would love to hear from you.
            </p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
