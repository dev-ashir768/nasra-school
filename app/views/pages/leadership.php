<?php
/**
 * Core team — Leadership page.
 * Portraits: public/assets/images/leadership/{slug}.webp|jpg|png
 */

$leaders = [
    [
        'name'     => 'Mr. Hasan Karim Pirani',
        'role'     => 'Director Finance & Operations',
        'email'    => 'hasan@nasraschool.edu.pk',
        'slug'     => 'hasan-karim-pirani',
        'initials' => 'HP',
        'bio'      => [
            'Hasan leads the organisation’s financial and operational functions with a strong focus on integrity, efficiency and long-term sustainability. His leadership has strengthened financial systems, improved transparency and streamlined operations in support of the school’s growth and stability.',
            'Over the years he has integrated finance and operations, improved processes, optimised resources and aligned systems with modern management practice, so Nasra School can operate effectively while keeping strong governance and accountability.',
            'He joined in 1989 as a Fee Assistant and progressed through roles of increasing responsibility before his appointment as Director Finance & Operations in 2022. He holds an MBA in Finance and Accounting from Preston University, Karachi, and has devoted more than 35 years to community service.',
        ],
    ],
    [
        'name'     => 'Ms. Naheed Noor',
        'role'     => 'Director of Education',
        'email'    => 'naheed.noor@nasraschool.edu.pk',
        'slug'     => 'naheed-noor',
        'initials' => 'NN',
        'bio'      => [
            'Naheed brings more than 38 years of experience in academic leadership, curriculum development and teacher training. At Nasra School she leads academic direction across campuses, shaping teaching practice, strengthening systems and driving continuous improvement.',
            'Under her leadership the school has introduced Project-Based Learning, Oxford Reading Buddy for foundational literacy, and digital tools that make classrooms more interactive and student-centred. She established a tiered leadership model, mentors school leaders, and builds teacher capacity in pedagogy, classroom management and assessment.',
            'She holds a Master’s degree in Education and professional certifications in educational leadership and instructional design. Her work prepares students to think critically, learn confidently and grow into capable individuals.',
        ],
    ],
    [
        'name'     => 'Ms. Humera Siddiqui',
        'role'     => 'Sports Coordinator',
        'email'    => 'humera@nasraschool.edu.pk',
        'slug'     => 'humera-siddiqui',
        'initials' => 'HS',
        'bio'      => [
            'Humera has built a vibrant, inclusive sports culture at Nasra School, encouraging physical wellbeing, teamwork and discipline, and a lifelong appreciation for fitness.',
            'She joined in 1990 as a Physical Education teacher and was appointed Sports Coordinator in 2013. She organises tournaments and training for students and teachers, and builds links with external sports bodies so pupils can compete beyond the campus.',
            'She has held leadership roles in sports associations, organised events at city, provincial and national level, and coached Team Pakistan at the Asian Dodgeball Championship in 2024. Her work has been recognised with the Shaheed Benazir Bhutto Sports Women Award and the Best Sports Organizer Award.',
        ],
    ],
    [
        'name'     => 'Ms. Madiha Ahsan',
        'role'     => 'Head of People, Alumni & Communication',
        'email'    => 'madiha.ahsan@fancy-group.com',
        'slug'     => 'madiha-ahsan',
        'initials' => 'MA',
        'bio'      => [
            'Madiha leads people strategy and institutional engagement, building strong systems, meaningful connections and a progressive workplace culture. With more than 18 years of professional experience, including a decade of leadership at Nasra School since 2015, she aligns HR practice across talent management, workforce planning, policy, compliance and employee engagement.',
            'She also leads alumni engagement and institutional communication: leadership messages, stakeholder reports and partnership content that reflect the school’s impact and values.',
            'During her tenure she has implemented ERP-based HR systems, standardised policies, and designed learning programmes, recruitment drives and induction. She holds an MPA in HR, is a Certified Human Resource Professional, and is a Lean Six Sigma Black Belt. Before Nasra School she held leadership roles at The Citizens Foundation and Shabbir Tiles & Ceramics Limited.',
        ],
    ],
];

$leaderImage = static function (string $slug): ?string {
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        $rel = "leadership/{$slug}.{$ext}";
        if (is_file(PUBLIC_PATH . '/assets/images/' . $rel)) {
            return $rel;
        }
    }
    return null;
};
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('home/leadership.jpg', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">About · Leadership</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Core Team</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            The impassioned people who keep finance, academics, sport and community moving across every Nasra School campus.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Finance</span>
            <span>Education</span>
            <span>Sports</span>
            <span>People</span>
        </div>
    </div>
</section>

<section class="bot-intro">
    <div class="container bot-intro__grid" data-animate="fade-up">
        <div>
            <p class="eyebrow">The Nasra family</p>
            <h2 class="section-title mt-4">More than 700 colleagues</h2>
            <p class="bot-intro__script">Qualified, trained and dedicated</p>
        </div>
        <p class="body-text">
            The Nasra School family comprises highly qualified faculty, administrators, assistants and helpers. We are particularly fortunate to have these multi-talented colleagues leading finance and operations, education, sports, and people, alumni and communication.
        </p>
    </div>
</section>

<section class="bg-white">
    <div class="container">
        <?php foreach ($leaders as $i => $person): ?>
            <?php
            $img = $leaderImage($person['slug']);
            $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            ?>
            <article class="bot-profile" data-animate="fade-up" data-delay="<?= min($i * 70, 280) ?>">
                <div class="bot-profile__media">
                    <span class="bot-profile__index"><?= e($num) ?></span>
                    <div class="bot-profile__frame">
                        <?php if ($img): ?>
                            <?= photo($img, $person['name'], 'h-full w-full') ?>
                        <?php else: ?>
                            <div class="bot-profile__mono" aria-hidden="true"><span><?= e($person['initials']) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <p class="bot-profile__role"><?= e($person['role']) ?></p>
                    <h2 class="bot-profile__name"><?= e($person['name']) ?></h2>
                    <p class="mt-2 text-sm"><a class="text-primary hover:text-accent" href="mailto:<?= e($person['email']) ?>"><?= e($person['email']) ?></a></p>
                    <div class="bot-profile__bio">
                        <?php foreach ($person['bio'] as $para): ?>
                            <p><?= e($para) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Meet the wider school</h2>
            <p class="mt-3 max-w-lg text-white/75">Campus principals and headmistresses sit with the faculty pages. The Board holds the mission in trust.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about/faculty') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Faculty</a>
            <a href="<?= base_url('about/board-of-trustees') ?>" class="btn btn-accent">Board of Trustees <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
