<?php
$impact = [
    ['Scholarships', 'Need-based fee support, including full and partial waivers for orphans, children of widows and families under financial strain.'],
    ['Classrooms', 'Digital classrooms and digital libraries across campuses.'],
    ['Laboratories', 'Science and computer laboratories equipped for real practical work.'],
    ['Teachers', 'Training and professional development so classroom practice keeps improving.'],
    ['Buildings', 'Infrastructure and learning facilities that stay safe and fit for purpose.'],
    ['Endowment', 'Long-term income for scholarships, teacher development and academic innovation.'],
];

$inkind = [
    'Science laboratory furniture and equipment',
    'Computers and multimedia systems',
    'Library books, encyclopedias and atlases',
    'Classroom furniture',
    'Printers and audio-visual equipment',
    'Whiteboards and soft boards',
    'Fans, lights and generators',
    'Playground equipment for Pre-Primary',
    'School transport (Suzuki van or Toyota Hiace)',
];

$volunteer = [
    'Mentoring students',
    'Workshops and career talks',
    'Book fairs and cultural events',
    'School events and fundraising',
    'Photography, videography or graphic design',
];

$accounts = [
    [
        'title'  => 'General donations',
        'bank'   => 'Bank Al-Habib',
        'branch' => 'M.A. Jinnah Road Branch, Karachi',
        'iban'   => 'PK64 BAHL 1008 0081 0013 8401',
        'swift'  => 'BAHLPKKAXXX',
        'note'   => 'Supports the overall quality of education, learning resources and scholarships.',
    ],
    [
        'title'  => 'Zakat',
        'bank'   => 'First Women Bank Limited',
        'branch' => 'Imperial Court Branch, Karachi',
        'iban'   => 'PK35 FWOM 0001 0003 1851 0001',
        'swift'  => 'FWOMPKKA',
        'note'   => 'Account title: Education Trust. Account number: 0001000318510001. Cheques in favour of The Education Trust.',
    ],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/hero-banner-04.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Community · Giving</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Giving to Education</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Change a child’s future. Since 1949, Nasra School has made quality education affordable for families across Karachi.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Zakat</span>
            <span>Endowment</span>
            <span>In kind</span>
        </div>
        <div class="mt-8" data-animate="fade-up" data-delay="280">
            <a href="#ways" class="btn btn-accent">Ways to give <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Why give</p>
            <h2 class="section-title mt-4">Education as social mobility</h2>
        </div>
        <div class="space-y-4 lg:col-span-7" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Nasra School began as a humanitarian response for children affected by Partition. It has grown into a trusted institution serving thousands of students across Karachi. Most come from middle- and lower-income households, and many study with scholarships or other financial assistance.
            </p>
            <p class="body-text">
                Teachers build academic foundations and also nurture confidence, resilience, critical thinking and leadership. With donors and partners, the school keeps opening that path for the next child.
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Your support</p>
            <h2 class="section-title mt-4">Where a gift goes</h2>
            <p class="lead mt-4">For more than 75 years, gifts have kept schooling within reach of children who might otherwise be denied it.</p>
        </div>
        <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($impact as $i => [$title, $copy]): ?>
                <li class="bg-white p-6" data-animate="fade-up" data-delay="<?= $i * 40 ?>">
                    <h3 class="card-title"><?= e($title) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-12 lg:grid-cols-2">
        <div data-animate="fade-up">
            <p class="eyebrow">Zakat</p>
            <h2 class="section-title mt-4">A scholarship with a name behind it</h2>
            <p class="body-text mt-4">
                Pakistan has about 22.8 million children out of school, many of them kept away by cost. Zakat at Nasra School funds need-based scholarships for orphans, children of widows, and students from financially vulnerable households.
            </p>
            <p class="body-text mt-4">It is one way to interrupt a cycle of poverty: a child in class, learning, with a future that schooling makes possible.</p>
        </div>
        <div data-animate="fade-up" data-delay="80">
            <p class="eyebrow">Endowment</p>
            <h2 class="section-title mt-4">Nasra School Endowment Fund</h2>
            <p class="body-text mt-4">
                The endowment was established in 2019 so the school’s future does not rest only on this year’s fees. Income supports need-based scholarships, teacher training, and academic innovation.
            </p>
            <p class="body-text mt-4">
                Significant endowment gifts are recognised with a plaque and signage ceremony, unless the donor prefers to remain anonymous. Write to us if you would like to discuss a gift.
            </p>
        </div>
    </div>
</section>

<section id="ways" class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <div class="max-w-2xl" data-animate="fade-up">
            <p class="eyebrow">Pakistan</p>
            <h2 class="section-title mt-4">Bank transfer</h2>
            <p class="lead mt-4">Donors in Pakistan can give by transfer or direct deposit. Please tell us once a gift is made so it can be allocated as you intend.</p>
        </div>
        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            <?php foreach ($accounts as $account): ?>
                <article class="bg-white p-7" data-animate="fade-up">
                    <h3 class="card-title"><?= e($account['title']) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($account['note']) ?></p>
                    <dl class="mt-5 space-y-2 text-sm">
                        <div class="flex justify-between gap-4 border-b border-black/5 py-2"><dt class="text-muted">Bank</dt><dd class="text-right font-medium"><?= e($account['bank']) ?></dd></div>
                        <div class="flex justify-between gap-4 border-b border-black/5 py-2"><dt class="text-muted">Branch</dt><dd class="text-right font-medium"><?= e($account['branch']) ?></dd></div>
                        <div class="flex justify-between gap-4 border-b border-black/5 py-2"><dt class="text-muted">IBAN</dt><dd class="text-right font-medium tracking-wide"><?= e($account['iban']) ?></dd></div>
                        <div class="flex justify-between gap-4 py-2"><dt class="text-muted">SWIFT</dt><dd class="text-right font-medium"><?= e($account['swift']) ?></dd></div>
                    </dl>
                </article>
            <?php endforeach; ?>
        </div>

        <article class="mt-6 border border-primary/15 bg-white p-7" data-animate="fade-up">
            <p class="eyebrow">International</p>
            <h3 class="card-title mt-3">i-Care Fund America</h3>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-muted">
                Nasra School is registered with i-Care Fund America, a US 501(c)(3) organisation that accepts tax-deductible gifts from international donors. After you give, please write to us so the gift can be directed to the programme you choose.
            </p>
            <a href="https://i-care-america.org/charity/education-trust-nasra-school/" class="btn btn-primary mt-6" target="_blank" rel="noopener">Donate online <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        </article>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-12 lg:grid-cols-2">
        <div data-animate="fade-up">
            <p class="eyebrow">In kind</p>
            <h2 class="section-title mt-4">Equipment and books</h2>
            <p class="body-text mt-4">Organisations and individuals can strengthen classrooms directly. Contact Head Office before sending equipment or services.</p>
            <ul class="mt-6 grid gap-2 text-sm text-muted sm:grid-cols-2">
                <?php foreach ($inkind as $item): ?>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-accent" aria-hidden="true"></i><span><?= e($item) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div data-animate="fade-up" data-delay="80">
            <p class="eyebrow">Time</p>
            <h2 class="section-title mt-4">Volunteer</h2>
            <p class="body-text mt-4">Professionals can also give time. A workshop, a career talk or a design skill changes a student’s week.</p>
            <ul class="mt-6 space-y-3 text-sm text-muted">
                <?php foreach ($volunteer as $item): ?>
                    <li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-accent" aria-hidden="true"></i><span><?= e($item) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <p class="mt-8 text-sm leading-relaxed">
                Donation enquiries:<br>
                <a class="font-semibold text-primary" href="tel:<?= e(config('contact.tel')) ?>"><?= e(config('contact.phone')) ?></a><br>
                <a class="font-semibold text-primary" href="mailto:donate@nasraschool.edu.pk">donate@nasraschool.edu.pk</a>
            </p>
            <p class="mt-4 text-sm text-muted">A printed pledge form can be completed and left at Head Office, or posted there.</p>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">The Nasra family</h2>
            <p class="mt-3 max-w-lg text-white/75">Thank you for your time and consideration. Questions about a gift are welcome at Head Office.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
