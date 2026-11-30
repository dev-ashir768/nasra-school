<?php
$steps = [
    [
        'num'   => '01',
        'title' => 'Online application',
        'copy'  => 'Fill and submit the Nasra School online job application with your contact details, skills and the role you want.',
    ],
    [
        'num'   => '02',
        'title' => 'Employment form + CV',
        'copy'  => 'Download the employment form, complete it, and email it with your CV to careers@nasraschool.edu.pk. Applications are incomplete without both.',
    ],
];

$positions = [
    'Teacher — Pre-Primary',
    'Teacher — Primary',
    'Teacher — Secondary',
    'Teacher — Higher Secondary',
    'Subject Specialist',
    'Coordinator / Academic Lead',
    'Admin / Office',
    'IT / Lab Support',
    'Sports Coach',
    'Other',
];

$campuses = [
    'Any campus',
    'Saddar',
    'Malir',
    'Korangi',
    'Super Highway',
    'North Karachi',
];

$proficiency = [
    'Beginner',
    'Intermediate',
    'Advanced',
    'Expert',
];

$formPdf  = is_file(PUBLIC_PATH . '/assets/docs/nasra-employment-form.pdf');
$formDocx = is_file(PUBLIC_PATH . '/assets/docs/nasra-employment-form.docx');
?>

<!-- Hero -->
<section class="page-stage page-stage--careers">
    <div class="page-stage__glow" aria-hidden="true"></div>
    <p class="page-stage__watermark" aria-hidden="true">JOIN</p>
    <div class="container relative py-16 sm:py-20 lg:py-28" data-animate="fade-up">
        <p class="eyebrow !text-accent">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
            Careers
        </p>
        <h1 class="page-stage__title mt-5">Join the Nasra family</h1>
        <p class="mt-4 font-script text-3xl text-accent md:text-4xl">Teach. Lead. Belong.</p>
        <p class="page-stage__lead mt-5 max-w-xl">
            We’re always looking for qualified, dedicated people who share our mission — quality education with heart.
        </p>
        <nav class="page-stage__jump mt-10" aria-label="On this page">
            <a href="#how-to-apply">How to apply</a>
            <a href="#application">Online form</a>
            <a href="#employment-form">Employment form</a>
        </nav>
    </div>
</section>

<!-- Intro -->
<section class="careers-intro bg-white py-14 lg:py-20">
    <div class="container grid gap-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7" data-animate="fade-up">
            <p class="eyebrow">Why Nasra</p>
            <h2 class="section-title mt-4">Teach. Lead. Belong.</h2>
            <p class="lead mt-5 max-w-xl">
                The Nasra School System welcomes enthusiastic educators and staff who want to grow with a community rooted in values since 1949. If you qualify for a role, HR will contact you to arrange an interview.
            </p>
        </div>
        <div class="lg:col-span-5" data-animate="fade-up" data-delay="80">
            <ul class="careers-intro__points">
                <li><i class="fa-solid fa-heart" aria-hidden="true"></i> Mission-driven campuses across Karachi</li>
                <li><i class="fa-solid fa-users" aria-hidden="true"></i> Collaborative faculty culture</li>
                <li><i class="fa-solid fa-seedling" aria-hidden="true"></i> Continuous professional growth</li>
            </ul>
        </div>
    </div>
</section>

<!-- Steps -->
<section id="how-to-apply" class="careers-steps bg-surface-soft py-14 lg:py-20" aria-labelledby="steps-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Process</p>
            <h2 id="steps-title" class="section-title mt-4">How to apply</h2>
            <p class="lead mt-4">Two clear steps — complete both so we can review your application fully.</p>
        </div>

        <ol class="careers-steps__grid mt-12">
            <?php foreach ($steps as $i => $step): ?>
                <li class="careers-steps__item" data-animate="fade-up" data-delay="<?= $i * 90 ?>">
                    <span class="careers-steps__num" aria-hidden="true"><?= e($step['num']) ?></span>
                    <h3 class="careers-steps__title"><?= e($step['title']) ?></h3>
                    <p class="careers-steps__copy"><?= e($step['copy']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Application form -->
<section id="application" class="careers-form-section bg-white py-14 lg:py-24" aria-labelledby="application-title">
    <div class="container">
        <div class="mx-auto max-w-2xl text-center" data-animate="fade-up">
            <p class="eyebrow justify-center">Step 1</p>
            <h2 id="application-title" class="section-title mt-4">Online job application</h2>
            <p class="lead mt-4">Tell us who you are and the role you’re aiming for. We’ll follow up if there’s a match.</p>
        </div>

        <form
            id="careers-form"
            action="<?= base_url('careers') ?>"
            method="post"
            class="careers-form mx-auto mt-12 max-w-3xl js-ajax-form"
            data-parsley-validate
            novalidate
            data-animate="fade-up"
            data-delay="60"
        >
            <?= csrf_field() ?>

            <div class="careers-form__grid">
                <div class="form-field">
                    <label for="full_name" class="form-label">Full name</label>
                    <input type="text" id="full_name" name="full_name" class="form-input" autocomplete="name"
                           required data-parsley-required-message="Please enter your full name."
                           data-parsley-minlength="2" data-parsley-minlength-message="Name is too short."
                           data-parsley-trigger="change blur">
                </div>
                <div class="form-field">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" autocomplete="email"
                           required data-parsley-required-message="Please enter your email."
                           data-parsley-type="email" data-parsley-type-message="Enter a valid email address."
                           data-parsley-trigger="change blur">
                </div>
                <div class="form-field">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" id="phone" name="phone" class="form-input" autocomplete="tel"
                           required data-parsley-required-message="Please enter your phone number."
                           data-parsley-pattern="^[\d\s+\-()]{7,20}$"
                           data-parsley-pattern-message="Enter a valid phone number."
                           data-parsley-trigger="change blur">
                </div>
                <div class="form-field">
                    <label for="city" class="form-label">City</label>
                    <input type="text" id="city" name="city" class="form-input" value="Karachi"
                           required data-parsley-required-message="Please enter your city."
                           data-parsley-trigger="change blur">
                </div>
                <div class="form-field">
                    <label for="position" class="form-label">Desired position</label>
                    <select id="position" name="position" class="form-select js-select2" data-placeholder="Select a position"
                            required data-parsley-required-message="Please select a position."
                            data-parsley-errors-container="#position-errors">
                        <option value=""></option>
                        <?php foreach ($positions as $pos): ?>
                            <option value="<?= e($pos) ?>"><?= e($pos) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div id="position-errors" class="parsley-errors-list-host"></div>
                </div>
                <div class="form-field">
                    <label for="campus" class="form-label">Preferred campus</label>
                    <select id="campus" name="campus" class="form-select js-select2" data-placeholder="Select a campus"
                            required data-parsley-required-message="Please select a campus."
                            data-parsley-errors-container="#campus-errors">
                        <option value=""></option>
                        <?php foreach ($campuses as $c): ?>
                            <option value="<?= e($c) ?>"><?= e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div id="campus-errors" class="parsley-errors-list-host"></div>
                </div>
                <div class="form-field">
                    <label for="proficiency" class="form-label">Skill / proficiency level</label>
                    <select id="proficiency" name="proficiency" class="form-select js-select2" data-placeholder="Select level"
                            required data-parsley-required-message="Please select a proficiency level."
                            data-parsley-errors-container="#proficiency-errors">
                        <option value=""></option>
                        <?php foreach ($proficiency as $p): ?>
                            <option value="<?= e($p) ?>"><?= e($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div id="proficiency-errors" class="parsley-errors-list-host"></div>
                </div>
                <div class="form-field">
                    <label for="experience" class="form-label">Years of experience</label>
                    <select id="experience" name="experience" class="form-select js-select2" data-placeholder="Select experience"
                            required data-parsley-required-message="Please select your experience."
                            data-parsley-errors-container="#experience-errors">
                        <option value=""></option>
                        <option value="0–1">0–1</option>
                        <option value="2–4">2–4</option>
                        <option value="5–8">5–8</option>
                        <option value="9+">9+</option>
                    </select>
                    <div id="experience-errors" class="parsley-errors-list-host"></div>
                </div>
                <div class="form-field careers-form__full">
                    <label for="message" class="form-label">Brief introduction</label>
                    <textarea id="message" name="message" rows="5" class="form-input"
                              placeholder="Tell us about your background and why you’d like to join Nasra."
                              required data-parsley-required-message="Please add a short introduction."
                              data-parsley-minlength="20" data-parsley-minlength-message="Please write at least 20 characters."
                              data-parsley-trigger="change blur"></textarea>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-muted">After submitting, complete Step 2 (employment form + CV by email).</p>
                <button type="submit" class="btn btn-primary !px-8">Submit application</button>
            </div>
        </form>
    </div>
</section>

<!-- Employment form downloads -->
<section id="employment-form" class="careers-download bg-surface-soft py-14 lg:py-20" aria-labelledby="download-title">
    <div class="container">
        <div class="careers-download__panel" data-animate="fade-up">
            <div>
                <p class="eyebrow">Step 2</p>
                <h2 id="download-title" class="section-title mt-4">Employment form</h2>
                <p class="lead mt-4 max-w-xl">
                    Download your preferred format, fill it electronically or by hand, then email the completed form with your CV to
                    <a href="mailto:careers@nasraschool.edu.pk" class="font-semibold text-primary underline-offset-2 hover:underline">careers@nasraschool.edu.pk</a>.
                </p>
            </div>
            <div class="careers-download__actions">
                <?php if ($formPdf): ?>
                    <a href="<?= asset('docs/nasra-employment-form.pdf') ?>" class="btn btn-primary" download>
                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> PDF
                    </a>
                <?php endif; ?>
                <?php if ($formDocx): ?>
                    <a href="<?= asset('docs/nasra-employment-form.docx') ?>" class="btn btn-outline" download>
                        <i class="fa-solid fa-file-word" aria-hidden="true"></i> Word
                    </a>
                <?php endif; ?>
                <?php if (!$formPdf && !$formDocx): ?>
                    <a href="mailto:careers@nasraschool.edu.pk?subject=Request%20Employment%20Form" class="btn btn-primary">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i> Request form by email
                    </a>
                    <p class="text-sm text-muted">Official download files will appear here once uploaded to the site.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="relative bg-ink text-white">
    <div class="container flex flex-col items-start gap-6 py-14 md:flex-row md:items-center md:justify-between" data-animate="fade-up">
        <div>
            <h2 class="section-title !text-white">Questions about hiring?</h2>
            <p class="mt-3 max-w-lg text-white/75">Reach HR at careers@nasraschool.edu.pk or call the head office.</p>
        </div>
        <a href="<?= base_url('contact') ?>" class="btn btn-accent">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>
