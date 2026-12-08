<?php
/**
 * Facilities campus environment, ICT, digital library, robotics & STEM.
 */

$amenities = [
    ['Spacious classrooms',    'Organised spaces built for focused, modern learning.'],
    ['Well-stocked libraries', 'Print collections that support reading and research.'],
    ['Science & computer labs','Hands-on labs aligned to board curricula.'],
    ['Sports grounds',         'Outdoor fields and play areas for every age.'],
    ['Filtered drinking water','3-stage filtration for clean water on campus.'],
    ['Backup power',           'Generators keep learning uninterrupted.'],
    ['Medical support',        'Emergency care available for students and staff.'],
    ['Connected campuses',     'High-speed wifi and digital tools where upgraded.'],
];

$techStack = [
    'Scratch Programming',
    'Code Combat',
    'Jupyter Notebook · Python',
    'Raspberry Pi',
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('facilities/campus-overview.webp', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">About · Facilities</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Our Facilities</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            21st-century tools for intellectual and physical well-being environments where Nasrarians learn, explore and thrive.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Labs &amp; libraries</span>
            <span>Sports &amp; play</span>
            <span>STEM &amp; robotics</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-24">
    <div class="container grid gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Campus environment</p>
            <h2 class="section-title mt-4">Built for optimal learning</h2>
            <p class="mt-4 font-script text-2xl text-primary/70">Where minds and bodies flourish</p>
            <p class="body-text mt-6">
                Nasra School campuses provide a modern and intellectually stimulating environment. Spacious classrooms, well-stocked libraries, and labs for science and computer studies support the curriculum outlined by Aga Khan University and Karachi Examination Boards.
            </p>
            <p class="body-text mt-4">
                Each campus features a sports ground, play areas for small children, and a 3-stage water filtration system. Backup generators maintain uninterrupted learning, and medical services are available for emergencies.
            </p>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <ul class="fac-amenity">
                <?php foreach ($amenities as $i => [$title, $copy]): ?>
                    <li class="fac-amenity__item" data-animate="fade-up" data-delay="<?= min($i * 40, 240) ?>">
                        <span class="fac-amenity__num" aria-hidden="true"></span>
                        <div>
                            <h3 class="fac-amenity__title"><?= e($title) ?></h3>
                            <p class="fac-amenity__copy"><?= e($copy) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-24">
    <div class="container">
        <article class="fac-feature">
            <div class="fac-feature__media" data-animate="fade-right">
                <span class="fac-feature__accent fac-feature__accent--br" aria-hidden="true"></span>
                <div class="fac-feature__media-frame">
                    <?= photo('facilities/computer-lab.webp', 'Students in a Nasra School computer lab', 'h-full w-full') ?>
                </div>
            </div>
            <div data-animate="fade-up">
                <p class="eyebrow">Technology</p>
                <h2 class="section-title mt-4">Computer Studies Department</h2>
                <p class="body-text mt-6 max-w-xl">
                    Nasra School offers computer studies programmes for Primary and Secondary students. Over the past few years we have established a computer department at each campus, with nearly 6,000 students taught by faculty trained by IT professionals through partnerships with SZABIST University.
                </p>
                <p class="body-text mt-4 max-w-xl">
                    Every campus has a computer lab where students learn to use information technology safely and responsibly for academic success and global awareness.
                </p>
                <p class="mt-8 font-display text-sm font-bold uppercase tracking-[0.14em] text-primary">
                    ~6,000 students · campus-wide labs · SZABIST-trained faculty
                </p>
            </div>
        </article>
    </div>
</section>

<section class="fac-band py-16 lg:py-24">
    <div class="fac-band__glow" aria-hidden="true"></div>
    <div class="container relative grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow !text-accent">Smart learning</p>
            <h2 class="section-title mt-4 !text-white">Digital Library</h2>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-white/75">
                Nasra Schools’ digital library moves beyond shelves alone books, articles and stories online, with pictures, video and collaborative tools that deepen understanding.
            </p>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-white/75">
                It is like having a library on every device. We use contemporary approaches to make learning clearer, more connected and more engaging for every Nasrarian.
            </p>
        </div>
        <div class="lg:col-span-5" data-animate="fade-left">
            <div class="aspect-[4/3] overflow-hidden bg-primary ring-1 ring-accent/30">
                <?= photo('facilities/digital-learning.jpg', 'Digital learning at Nasra School', 'h-full w-full') ?>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-24">
    <div class="container">
        <article class="fac-feature fac-feature--flip">
            <div class="fac-feature__media" data-animate="fade-left">
                <span class="fac-feature__accent fac-feature__accent--tl" aria-hidden="true"></span>
                <div class="fac-feature__media-frame">
                    <?= photo('facilities/stem.webp', 'STEM and robotics learning at Nasra School', 'h-full w-full') ?>
                </div>
            </div>
            <div data-animate="fade-up">
                <p class="eyebrow">Wave of the future</p>
                <h2 class="section-title mt-4">Robotics &amp; STEM</h2>
                <p class="body-text mt-6">
                    Robotics and emerging technologies define the information age. We have developed a Robotics Club whose participants create initial-level robotics displayed at our exhibitions, Nasra Vision I &amp; II.
                </p>
                <p class="body-text mt-4">
                    The main Saddar Campus has been upgraded with high-speed wifi and software including Scratch, Code Combat, Jupyter Notebook (Python) and Raspberry Pi. All campuses are expanding with laboratories dedicated to STEM careers.
                </p>
                <p class="body-text mt-4">
                    In January 2019, Pakistan Academic Council and EDVON Robotics hosted a Robot Programming Workshop at NED University. Two computer teachers from each Nasra School campus attended, strengthening STEM-based robotic education alongside our regular curriculum.
                </p>
                <p class="mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-primary">Saddar campus stack</p>
                <ul class="mt-4 flex flex-wrap gap-2">
                    <?php foreach ($techStack as $tool): ?>
                        <li class="fac-chip !border-primary/20 !bg-primary/[0.04] !text-ink/80"><?= e($tool) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </article>
    </div>
</section>

<section class="bg-surface-soft py-14 lg:py-20" aria-label="Campus facilities gallery">
    <div class="container">
        <div class="mb-8 max-w-xl" data-animate="fade-up">
            <p class="eyebrow">On campus</p>
            <h2 class="section-title mt-3">Spaces that shape the day</h2>
        </div>
        <div class="fac-mosaic" data-animate="fade-up" data-delay="80">
            <div class="fac-mosaic__item">
                <?= photo('facilities/classroom.webp', 'Classroom at Nasra School', 'h-full w-full') ?>
            </div>
            <div class="fac-mosaic__item">
                <?= photo('facilities/science-lab.webp', 'Science laboratory', 'h-full w-full') ?>
            </div>
            <div class="fac-mosaic__item">
                <?= photo('facilities/sports.webp', 'Sports and outdoor facilities', 'h-full w-full') ?>
            </div>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">See our campuses in person</h2>
            <p class="mt-3 max-w-lg text-white/75">
                From labs and libraries to sports grounds experience the environment that supports every Nasrarian. Get in touch to plan a visit.
            </p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
