<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('facilities/campus-overview.webp', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">About Us</p>
        <h1 class="about-hero__title !text-white !max-w-none" data-animate="fade-up" data-delay="80">Nasra School</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Established in 1949 by the visionary Nasra Wazir Ali (S.I.), Nasra School believes in education as a fundamental right and necessity relentlessly working to bridge the education gap for seven decades.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Since 1949</span>
            <span>Five campuses</span>
            <span>Karachi</span>
        </div>
    </div>
</section>

<section class="container py-16 lg:py-20">
    <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="title-sm">Our Story</h2>
            <p class="body-text mt-4">
                Established in 1949 and registered in 1950 under the Trust Act of 1882, Nasra School started from a mere two rooms in Nasra Wazir Ali’s own home. Born in the post-partition era out of the sheer necessity to accommodate the lack of educational facilities in the neighbourhood, Nasra School has grown to five large purpose-built campuses.
            </p>
            <p class="body-text mt-4">
                Each campus carries out our late founder’s humanitarian mission: to provide low-cost, high-quality education to the children of underserved communities, in an effort to bridge the education and gender gaps prevalent in Pakistan.
            </p>
            <a href="<?= base_url('about/history') ?>" class="btn btn-primary mt-8">Read Our History <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="space-y-8">
            <div class="border-l-4 border-accent pl-5">
                <h3 class="card-title">Mission</h3>
                <p class="mt-2 text-muted leading-relaxed">
                    To provide affordable, high-quality education to the children of underserved communities, bridging the education and gender gaps prevalent in the nation.
                </p>
            </div>
            <div class="border-l-4 border-accent pl-5">
                <h3 class="card-title">Vision</h3>
                <p class="mt-2 text-muted leading-relaxed">
                    By effectuating a high-quality and low-cost educational system, we desire to attain an enlightened and empowered Pakistan.
                </p>
            </div>
            <div class="border-l-4 border-accent pl-5">
                <h3 class="card-title">Motto</h3>
                <p class="mt-2 text-muted leading-relaxed">
                    Tolerance the hallmark of an educated, elevated and enlightened mindset.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-soft py-16 lg:py-20">
    <div class="container">
        <h2 class="section-title text-center">Our Values</h2>
        <p class="lead mx-auto mt-4 max-w-2xl text-center">Principles that guide teaching and life across every Nasra campus.</p>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $values = [
                ['Diligence', 'Hard work and perseverance lead to success at Nasra.'],
                ['Fairness', 'Honesty and total transparency in our thoughts, words & actions. Student recognitions are solely merit-based.'],
                ['Ambition', 'Thirst for knowledge and drive for progress create aspiring students and even better citizens of the nation.'],
                ['Diversity & Individuality', 'We comprise a multilingual, multiethnic and religiously diverse group of uniquely talented individuals.'],
                ['Respect', 'Utmost respect for ourselves, our peers, our school including its facilities, as well as for the culture, tradition and history which have helped us become who we are today.'],
            ];
            foreach ($values as $i => [$title, $text]):
            ?>
                <article class="border border-muted/15 bg-white p-6" data-animate="fade-up" data-delay="<?= $i * 60 ?>">
                    <h3 class="card-title"><?= e($title) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($text) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 text-center">
            <a href="<?= base_url('about/guiding-principles') ?>" class="btn btn-outline">Guiding Principles <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Continue exploring</h2>
            <p class="mt-3 max-w-lg text-white/75">Read our history or talk to a campus — we are happy to help families find the right fit.</p>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('about/history') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Our History</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
