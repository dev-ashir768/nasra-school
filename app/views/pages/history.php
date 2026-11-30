<?php
$timeline = [
    ['1949–1955', 'Beginnings on Bunder Road', 'Nasra School starts in Nasra Wazir Ali’s own home 1A MES, Bungalow No. 2, Bunder Road, Karachi teaching neighbourhood children alongside her daughter Shahnaz.'],
    ['1955–1957', 'Empress Market years', 'The school shifts to a small rental property behind Empress Market (the current locale of BMB School) while a permanent home is sought.'],
    ['1957', 'First permanent campus', 'The main campus is established at 55 Depot Lines, Saddar the first lasting home of Nasra School.'],
    ['1963', 'Secondary school building', 'A Secondary School building is constructed to serve a growing student population.'],
    ['1980', 'Pre-Primary expansion', 'A new building for the Pre-Primary section is added to the Saddar campus.'],
    ['1981', 'Malir Campus', 'The Malir Campus opens as the second campus of Nasra School.'],
    ['1992', 'Korangi & Super Highway', 'The Korangi Campus is built under the supervision of Kaniz Wajid Khan. The Super Highway Campus opens as the fourth campus.'],
    ['2007', 'North Karachi Campus', 'The North Karachi Campus is established as the fifth campus of Nasra School.'],
];

$legacyFigures = [
    [
        'initials' => 'ZK',
        'name'     => 'Zafrullah Khan Malik',
        'years'    => '1919–1992',
        'eyebrow'  => 'WWII veteran · Muslim League activist',
        'copy'     => 'Born in Gorali near Gujrat on the River Chenab, Zafrullah Khan Malik older brother of Nasra Wazir Ali earned a BA from Government College, Lahore, and an LLB from Law College, Lahore (1941). He served as an Army officer in the Second World War, then worked as a Muslim League activist and student leader of the Muslim Students Federation in the struggle for Pakistan under Quaid-e-Azam.',
    ],
    [
        'initials' => 'KW',
        'name'     => 'Kaniz Wajid Khan',
        'years'    => '1920–2021',
        'eyebrow'  => 'Pioneer social worker · Former Nasra School trustee',
        'copy'     => 'Born in Kotwara, North India, Kaniz Sakina Wajid Khan overcame early orphanhood and later became a leading social worker including service as Chief Welfare Officer in government. A former Nasra School trustee, she supervised construction of the Korangi Campus in 1992, extending the school’s reach into new communities.',
    ],
];

$funFacts = [
    ['1949 → 1965', 'From Froebel to Nasra', 'The school began as Froebel School, inspired by Friedrich Froebel’s kindergarten vision. It was officially renamed Nasra School in 1965.'],
    ['1957', 'The Neem Tree', 'The beloved neem in the Saddar courtyard dates to the campus acquisition year. Planted by Malik Wazir Ali, it still shades Nasrarians a living marker of the school’s history.'],
    ['2012', 'Sitara-e-Imtiaz', 'Nasra Wazir Ali received the Sitara-e-Imtiaz on 23 March 2012 from President Asif Ali Zardari, recognising lifelong service to education.'],
    ['2015', 'A legacy continued', 'Shahnaz Wazir Ali, daughter of the founder, received the Sitara-e-Imtiaz for contributions to social and educational sectors in Pakistan.'],
];
?>

<!-- Hero -->
<section class="page-stage page-stage--history">
    <div class="page-stage__glow" aria-hidden="true"></div>
    <p class="page-stage__watermark" aria-hidden="true">1949</p>
    <div class="container relative py-16 sm:py-20 lg:py-28" data-animate="fade-up">
        <p class="eyebrow !text-accent">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
            About · History
        </p>
        <h1 class="page-stage__title mt-5">Our History</h1>
        <p class="page-stage__lead mt-5 max-w-xl">
            From two rooms in a Karachi bungalow to five purpose-built campuses courage, compassion, and education as a right.
        </p>
        <nav class="page-stage__jump mt-10" aria-label="On this page">
            <a href="#origin">Origins</a>
            <a href="#founder-history-title">Founder</a>
            <a href="#timeline-title">Timeline</a>
            <a href="#legacy-figures-title">Legacy</a>
        </nav>
    </div>
</section>

<!-- Origin -->
<section id="origin" class="history-origin relative overflow-hidden bg-white py-16 lg:py-24">
    <div class="pointer-events-none absolute -right-20 top-10 h-72 w-72 rounded-full bg-accent/15 blur-3xl" aria-hidden="true"></div>
    <div class="container relative grid gap-10 lg:grid-cols-12 lg:items-end lg:gap-14">
        <div class="lg:col-span-4" data-animate="fade-up">
            <p class="eyebrow">Origins</p>
            <p class="mt-6 font-display text-[clamp(3.5rem,12vw,6.5rem)] font-black leading-none tracking-[-0.05em] text-primary">75+</p>
            <p class="mt-2 text-sm font-semibold uppercase tracking-[0.16em] text-muted">Years of service</p>
        </div>
        <div class="lg:col-span-8" data-animate="fade-up" data-delay="80">
            <h2 class="section-title">Two rooms. One mission.</h2>
            <p class="body-text mt-6 max-w-2xl text-base md:text-lg">
                Established in 1949 and registered in 1950 under the Trust Act of 1882, Nasra School began in a mere two rooms of Nasra Wazir Ali’s home. Born in the post-partition era from the need for neighbourhood schooling, it has grown into five large campuses each carrying out the founder’s mission: affordable, high-quality English-medium education for children of underserved communities, bridging education and gender gaps across Pakistan.
            </p>
        </div>
    </div>
</section>

<!-- Founder -->
<section class="history-founder overflow-hidden bg-surface-soft py-16 lg:py-24" aria-labelledby="founder-history-title">
    <div class="container grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="history-founder__photo lg:col-span-5" data-animate="fade-right">
            <div class="history-founder__frame">
                <?= photo('home/founder.jpg', 'Nasra Wazir Ali (S.I.), founder of Nasra School', 'h-full w-full object-[50%_28%] grayscale') ?>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow">Late founder</p>
            <h2 id="founder-history-title" class="section-title mt-4">Nasra Wazir Ali (S.I.)</h2>
            <p class="mt-2 text-sm font-medium text-muted">Pioneer educationalist · Humanitarian · Sitara-e-Imtiaz · 1922–2015</p>
            <p class="mt-3 font-script text-2xl text-primary/70 md:text-3xl">A child’s thinking, a nation’s hope</p>
            <div class="mt-6 space-y-4 body-text max-w-xl">
                <p>
                    Born on 28 May 1922, Nasra was the youngest daughter of Malik Maula Buksh of Goorali, Gujrat. She attended the village school her father built often the only girl among thirty then Lady McLagan High School in Lahore as a boarder, and graduated with Honours in English Literature from Lahore College for Women.
                </p>
                <p>
                    Marriage to Malik Wazir Ali of the Indian Civil Service brought years of travel and a widened sense of purpose. In February 1949, in a government bungalow on Bunder Road, she began teaching neighbourhood children with her daughter Shahnaz. Gratitude from families deepened the calling; rooms became classrooms; the family shifted into the garage. The following year Nasra School was registered as a not-for-profit to serve children of lower-income households.
                </p>
                <p>
                    After a ban on teaching from the home and a short stay near Empress Market (1955–57), the school found its first permanent campus at 55 Depot Lines, Saddar in 1957. Over the next decades thousands of students filled its halls, matric pathways grew, and teachers were formed in her shadow concern, compassion, and an unyielding resolve to offer hope to the overlooked.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="history-timeline-section bg-white py-16 lg:py-24" aria-labelledby="timeline-title">
    <div class="container">
        <div class="history-timeline-intro" data-animate="fade-up">
            <p class="eyebrow">Growth</p>
            <h2 id="timeline-title" class="section-title mt-4">Campus timeline</h2>
            <p class="lead mt-4">Milestones from a living room classroom to five campuses across Karachi.</p>
        </div>

        <ol class="history-timeline mt-14 lg:mt-16">
            <?php foreach ($timeline as $i => [$year, $milestone, $copy]): ?>
                <li class="history-timeline__item" data-animate="fade-up" data-delay="<?= $i * 70 ?>">
                    <p class="history-timeline__year">
                        <span class="history-timeline__index" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="history-timeline__date"><?= e($year) ?></span>
                    </p>
                    <div class="history-timeline__rail" aria-hidden="true">
                        <span class="history-timeline__node"></span>
                    </div>
                    <div class="history-timeline__body">
                        <h3 class="history-timeline__title"><?= e($milestone) ?></h3>
                        <p class="history-timeline__copy"><?= e($copy) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Legacy figures -->
<section class="history-legacy bg-surface-soft py-16 lg:py-24" aria-labelledby="legacy-figures-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">People of the legacy</p>
            <h2 id="legacy-figures-title" class="section-title mt-4">Those who stood beside the work</h2>
        </div>

        <div class="mt-14 space-y-12 lg:space-y-16">
            <?php foreach ($legacyFigures as $i => $fig): ?>
                <article class="history-legacy__row<?= $i % 2 === 1 ? ' history-legacy__row--flip' : '' ?>" data-animate="fade-up" data-delay="<?= $i * 80 ?>">
                    <div class="history-legacy__mono" aria-hidden="true">
                        <span><?= e($fig['initials']) ?></span>
                    </div>
                    <div class="history-legacy__copy">
                        <p class="eyebrow"><?= e($fig['eyebrow']) ?></p>
                        <h3 class="title-sm mt-3"><?= e($fig['name']) ?></h3>
                        <p class="mt-1 text-sm font-medium text-muted"><?= e($fig['years']) ?></p>
                        <p class="body-text mt-4 max-w-xl"><?= e($fig['copy']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Fun facts -->
<section class="history-facts bg-white py-16 lg:py-24" aria-labelledby="facts-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Nasra notes</p>
            <h2 id="facts-title" class="section-title mt-4">History, in brief</h2>
        </div>

        <ul class="history-facts__grid mt-12">
            <?php foreach ($funFacts as $i => [$label, $fact, $copy]): ?>
                <li class="history-facts__item" data-animate="fade-up" data-delay="<?= $i * 60 ?>">
                    <p class="history-facts__label"><?= e($label) ?></p>
                    <h3 class="history-facts__title"><?= e($fact) ?></h3>
                    <p class="history-facts__copy"><?= e($copy) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- CTA -->
<section class="history-cta relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Continue the story</h2>
            <p class="mt-3 max-w-lg text-white/75">Return to About Us for our mission, vision and values or get in touch to learn more about the school.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?= base_url('about') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">About Us</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
