<?php
$pillars = [
    ['fa-handshake', 'Play for Peace', 'Competition that builds respect, friendship and fair play across campuses and schools.'],
    ['fa-venus', 'Girls in sport', 'Equal opportunity, coaching and stage time — from throwball finals to open tournaments.'],
    ['fa-trophy', 'City-wide stage', 'Flagship events that draw dozens of schools, media attention and national sporting guests.'],
];

$sports = [
    [
        'id'       => 'cricket',
        'eyebrow'  => 'Cricket',
        'title'    => 'Zafrullah Khan Malik Memorial Cricket Tournament',
        'tagline'  => 'Playing for Peace since 2012',
        'image'    => 'home/sportsmanship.jpg',
        'imageAlt' => 'Nasra School students playing cricket',
        'copy'     => [
            'Named to honour Zafrullah Khan Malik — older brother of founder Nasra Wazir Ali — this annual cricket tournament is a highlight of campus sporting life. Matches are played in a spirit of excellence and peace, echoing the founder’s belief that sport shapes character as much as skill.',
            'Each final is graced by a Chief Guest of Honour. Past guests have included Zaka Ashraf (then Chairman of the PCB), Wasim Akram, Fawad Alam, Ejaz Ahmed Farooqui (President of KCCA), Jalal-ud-din, and other leaders of Pakistan cricket.',
            'Nasra continues to grow the tournament’s reach — carrying the message at the heart of our founder’s philosophy: Play for Peace.',
        ],
        'stats'    => [
            ['Since', '2012'],
            ['Focus', 'Inter-house → city'],
            ['Spirit', 'Play for Peace'],
        ],
    ],
    [
        'id'       => 'table-tennis',
        'eyebrow'  => 'Table Tennis',
        'title'    => 'Wazir Ali Memorial Table Tennis Tournament',
        'tagline'  => 'Karachi’s largest inter-school table tennis competition',
        'image'    => 'facilities/sports.webp',
        'imageAlt' => 'Sports facilities at Nasra School',
        'copy'     => [
            'Named to honour Malik Wazir Ali — husband of late Nasra Wazir Ali — this annual inter-school competition began in 1993 and has grown into the largest school table tennis tournament in Karachi.',
            'Over three days at Islamia Club, the event typically draws 40+ schools, nearly 90 teams and around 400 students (including about 200 girls), with strong spectator and media presence.',
            'Participating schools have included The City School, Beaconhouse, Lyceum, Bay View, Karachi Grammar School, Habib Public School, Army Public School and many more across the city.',
        ],
        'stats'    => [
            ['Since', '1993'],
            ['Schools', '40+'],
            ['Players', '~400'],
        ],
        'guests'   => 'Guests of honour have included leaders from the Pakistan Table Tennis Federation, Karachi civic leadership, education officials, and public figures such as Shahzad Roy and Faryal Gauhar.',
    ],
    [
        'id'       => 'throwball',
        'eyebrow'  => 'Throw Ball',
        'title'    => 'Kaniz Wajid Khan Girls’ Throwball Tournament',
        'tagline'  => 'Agility, ambition and sportsmanship',
        'image'    => 'home/sports-girl.jpg',
        'imageAlt' => 'Nasra School girls in sports',
        'copy'     => [
            'What began in 2011 as the Inter-Nasra Girls’ Throwball Tournament was renamed in 2018 to honour former trustee Kaniz Sakina Wajid Khan — a lifelong supporter of Nasra School and close friend of Nasra Wazir Ali (S.I.).',
            'Free of gender bias since inception, Nasra invests in coaching, practice time and recognition so girls can excel on the court as confidently as in the classroom.',
            'Ten teams from five campuses compete, with players aged 12–17 — an annual showcase of high-octane matches and competitive spirit.',
        ],
        'stats'    => [
            ['Since', '2011'],
            ['Teams', '10'],
            ['Ages', '12–17'],
        ],
    ],
];

$hallOfFame = [
    [
        'slug'     => 'wasim-bari',
        'initials' => 'WB',
        'name'     => 'Wasim Bari',
        'sport'    => 'Cricket',
        'role'     => 'Former Pakistan wicket-keeper · Nasra alumnus',
        'copy'     => 'One of Nasra’s most recognisable graduates, Wasim Bari kept wicket and batted for Pakistan from 1967–1984 and ranks among the most capped players in Pakistan’s Test history. After a Lifetime Achievement Award from the PCB, he served as the Board’s chief operating officer. He still returns for the Zafrullah Khan Malik Memorial Cricket Tournament and school events.',
    ],
    [
        'slug'     => 'arif-khan',
        'initials' => 'AK',
        'name'     => 'Arif Khan',
        'sport'    => 'Table Tennis',
        'role'     => 'International champion & coach · Nasra alumnus',
        'copy'     => 'Arif Khan represented Pakistan from 1974–1998 across eight World Championships, Asian events and Commonwealth competitions. A three-time national men’s singles champion (1983, 1987, 1993) and SAF Games gold medallist, he still shares his expertise with students at the Wazir Ali Memorial Table Tennis Tournament.',
    ],
];
?>

<!-- Hero -->
<section class="page-stage page-stage--sports">
    <div class="page-stage__glow" aria-hidden="true"></div>
    <p class="page-stage__watermark" aria-hidden="true">PLAY</p>
    <div class="container relative py-16 sm:py-20 lg:py-28" data-animate="fade-up">
        <p class="eyebrow !text-accent">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
            Campus Life · Sports
        </p>
        <h1 class="page-stage__title mt-5">Sports at Nasra</h1>
        <p class="mt-4 font-script text-3xl text-accent md:text-4xl">Skill, character, and Play for Peace</p>
        <p class="page-stage__lead mt-5 max-w-xl">
            From house matches to city-wide tournaments — cricket, table tennis and girls’ throwball that build resilience, teamwork and joy.
        </p>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="#tournaments" class="btn btn-accent">Our tournaments <i class="fa-solid fa-arrow-down"></i></a>
            <a href="#hall-of-fame" class="btn btn-outline !border-white/35 !text-white hover:!bg-white hover:!text-primary">Hall of Fame</a>
        </div>
        <nav class="page-stage__jump mt-10" aria-label="Sports on this page">
            <a href="#cricket">Cricket</a>
            <a href="#table-tennis">Table Tennis</a>
            <a href="#throwball">Throw Ball</a>
        </nav>
    </div>
</section>

<!-- Pillars -->
<section class="sports-pillars bg-white py-14 lg:py-20" aria-labelledby="sports-pillars-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">How we play</p>
            <h2 id="sports-pillars-title" class="section-title mt-4">More than medals</h2>
            <p class="lead mt-4">Every fixture is a chance to practise tolerance, courage and respect — on and off the field.</p>
        </div>
        <ul class="sports-pillars__grid mt-12">
            <?php foreach ($pillars as $i => [$icon, $title, $copy]): ?>
                <li class="sports-pillars__item" data-animate="fade-up" data-delay="<?= $i * 80 ?>">
                    <span class="sports-pillars__icon" aria-hidden="true"><i class="fa-solid <?= $icon ?>"></i></span>
                    <h3 class="sports-pillars__title"><?= e($title) ?></h3>
                    <p class="sports-pillars__copy"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Tournaments -->
<section id="tournaments" class="sports-tournaments bg-surface-soft py-16 lg:py-24" aria-labelledby="tournaments-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Flagship events</p>
            <h2 id="tournaments-title" class="section-title mt-4">Signature tournaments</h2>
            <p class="lead mt-4">Three competitions that define the Nasra sporting calendar — and welcome schools across Karachi.</p>
        </div>

        <div class="mt-14 space-y-16 lg:space-y-24">
            <?php foreach ($sports as $i => $sport): ?>
                <article
                    id="<?= e($sport['id']) ?>"
                    class="sports-block<?= $i % 2 === 1 ? ' sports-block--flip' : '' ?>"
                    data-animate="fade-up"
                >
                    <div class="sports-block__media">
                        <?= photo($sport['image'], $sport['imageAlt'], 'sports-block__img') ?>
                    </div>
                    <div class="sports-block__copy">
                        <p class="eyebrow"><?= e($sport['eyebrow']) ?></p>
                        <h3 class="title-sm mt-3"><?= e($sport['title']) ?></h3>
                        <p class="mt-2 font-script text-2xl text-primary/70"><?= e($sport['tagline']) ?></p>
                        <div class="mt-5 space-y-4 body-text">
                            <?php foreach ($sport['copy'] as $para): ?>
                                <p><?= e($para) ?></p>
                            <?php endforeach; ?>
                        </div>
                        <?php if (!empty($sport['guests'])): ?>
                            <p class="mt-5 text-sm leading-relaxed text-muted"><?= e($sport['guests']) ?></p>
                        <?php endif; ?>
                        <ul class="sports-block__stats" aria-label="<?= e($sport['eyebrow']) ?> highlights">
                            <?php foreach ($sport['stats'] as [$label, $value]): ?>
                                <li>
                                    <span class="sports-block__stat-value"><?= e($value) ?></span>
                                    <span class="sports-block__stat-label"><?= e($label) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Hall of Fame -->
<section id="hall-of-fame" class="sports-fame bg-white py-16 lg:py-24" aria-labelledby="fame-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Nasra Hall of Fame</p>
            <h2 id="fame-title" class="section-title mt-4">Champions who walked these halls</h2>
            <p class="lead mt-4">Alumni who carried Nasra colours onto the national and international stage — and still give back.</p>
        </div>

        <div class="sports-fame__grid mt-14">
            <?php foreach ($hallOfFame as $i => $star): ?>
                <?php
                $photoPath = 'alumni/' . $star['slug'] . '.jpg';
                $hasPhoto  = is_file(PUBLIC_PATH . '/assets/images/' . $photoPath);
                ?>
                <article class="sports-fame__card" data-animate="fade-up" data-delay="<?= $i * 90 ?>">
                    <div class="sports-fame__portrait">
                        <?php if ($hasPhoto): ?>
                            <?= photo($photoPath, $star['name'], 'sports-fame__img') ?>
                        <?php else: ?>
                            <div class="sports-fame__mono" aria-hidden="true"><span><?= e($star['initials']) ?></span></div>
                        <?php endif; ?>
                    </div>
                    <div class="sports-fame__body">
                        <p class="sports-fame__sport"><?= e($star['sport']) ?></p>
                        <h3 class="sports-fame__name"><?= e($star['name']) ?></h3>
                        <p class="sports-fame__role"><?= e($star['role']) ?></p>
                        <p class="sports-fame__copy"><?= e($star['copy']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">See what’s on this year</h2>
            <p class="mt-3 max-w-lg text-white/75">Check the activities calendar for sports days, tournaments and fixtures across campuses.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?= base_url('campus-life/activities-calendar') ?>" class="btn btn-accent">Activities Calendar <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
