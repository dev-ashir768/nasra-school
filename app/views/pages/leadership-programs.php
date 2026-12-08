<?php
$offices = ['Head Boy & Head Girl', 'Deputy Head Boy & Deputy Head Girl', 'Prefects', 'Monitors'];
$steps = [
    ['Campaign', 'Nominees speak to their peers and set out what they will take to the Headmistress or Headmaster.'],
    ['The vote', 'Students register, vote in private booths, and an impartial committee counts the ballots.'],
    ['Oath', 'Newly elected officers are sworn in before the campus. With responsibility comes the expectation of a full year of service.'],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/leadership.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Campus Life · Leadership</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Leadership Programmes</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            NASRAMUN and the Student Council — practice in diplomacy, service and finding a moral standpoint of one’s own.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>NASRAMUN</span>
            <span>Student Council</span>
            <span>Since 2015</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Model United Nations</p>
            <h2 class="section-title mt-4">The next generation of movers</h2>
            <p class="mt-4 font-script text-2xl text-primary/70">Diplomacy, tolerance, negotiation</p>
        </div>
        <div class="space-y-4 lg:col-span-7" data-animate="fade-up" data-delay="80">
            <p class="body-text">
                Model United Nations is one of the world’s most respected experiential programmes. Students role-play delegates, take assigned countries and political figures, and simulate United Nations committees.
            </p>
            <p class="body-text">
                From 2015, the Saddar campus hosted NASRAMUN as an annual two-day event, four editions in those first years. Each gathering drew more than 800 participants from schools across Karachi, including Nasra School, NPS, The Educators, Beacon Light Academy, Karachi Public School and Alpha College. The Student Council organised the conference.
            </p>
            <p class="body-text">
                Delegates work through social and political questions of the day — human trafficking, global warming, and the risk of wider conflict — and leave with a sharper sense of teamwork, awareness and compassion.
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-6" data-animate="fade-up">
                <p class="eyebrow">Student Council</p>
                <h2 class="section-title mt-4">Serve with pride. Lead with confidence.</h2>
                <p class="body-text mt-4">
                    The student government is built like a small democracy. It safeguards student interests in academics and extracurricular life, and it is the liaison between pupils and campus staff and heads. On matters that affect students directly, the Council consults with school management.
                </p>
                <p class="body-text mt-4">
                    It also keeps houses and societies accountable for the recreation and activities they run. The work is diplomatic and neutral. The Council does not take part in political animosity inside or outside Nasra School.
                </p>
            </div>
            <div class="lg:col-span-6" data-animate="fade-up" data-delay="80">
                <p class="text-sm font-semibold uppercase tracking-wider text-primary">Offices at each campus</p>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($offices as $office): ?>
                        <li class="border border-muted/15 bg-white px-4 py-4 text-sm font-semibold text-ink"><?= e($office) ?></li>
                    <?php endforeach; ?>
                </ul>
                <ol class="mt-8 space-y-5">
                    <?php foreach ($steps as $i => [$title, $copy]): ?>
                        <li class="flex gap-4">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-primary text-sm font-bold text-white"><?= $i + 1 ?></span>
                            <div>
                                <h3 class="card-title"><?= e($title) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-muted"><?= e($copy) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-3xl" data-animate="fade-up">
        <p class="eyebrow">What it does to a student</p>
        <h2 class="section-title mt-4">A voice, and a standpoint</h2>
        <p class="body-text mt-4">
            Holding office, raising student issues, pushing for resolutions, and taking part in co-curricular life changes these young leaders. They learn to hear different perspectives, to think through hard problems, and — most of all — to find their own voice and moral standpoint, then express it with confidence.
        </p>
        <p class="mt-6 font-script text-3xl text-primary/80">Student empowerment, in practice</p>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Confidence, practised in public</h2>
            <p class="mt-3 max-w-lg text-white/75">Debate, performance and the activities calendar show where that confidence is used through the year.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('campus-life/creative-arts') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Creative Arts</a>
            <a href="<?= base_url('campus-life') ?>" class="btn btn-accent">Campus Life <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
