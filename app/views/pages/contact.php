<?php
/**
 * Contact head office, five campuses with Google Maps, inquiry form.
 */

$mapEmbed = static function (string $query): string {
    return 'https://www.google.com/maps?q=' . rawurlencode($query) . '&hl=en&z=16&output=embed';
};

$hours = [
    ['Head Office', '8:30 am – 5:30 pm', 'Monday–Friday'],
    ['Morning shift', '7:30 am – 12:30 pm', 'While school is in session'],
    ['Afternoon shift', '12:30 pm – 5:30 pm', 'While school is in session'],
];

$headOffice = [
    'name'    => 'Nasra School Head Office',
    'address' => '13, Modern Cooperative Housing Society, Block 7/8, Tipu Sultan Road, Karachi',
    'phone'   => config('contact.phone'),
    'tel'     => config('contact.tel'),
    'email'   => config('contact.email'),
    'map'     => 'Nasra School Head Office, 13 Modern Cooperative Housing Society Block 7/8 Tipu Sultan Road Karachi',
];

$campuses = [
    [
        'id'      => 'saddar',
        'name'    => 'Saddar Campus',
        'address' => '55 Depot Lines, Saddar, Karachi',
        'phones'  => [
            ['label' => '0333 1032631', 'tel' => '+923331032631', 'note' => 'Pre-Primary Morning'],
        ],
        'map'     => 'Nasra School, 55 Depot Lines, Saddar, Karachi',
        'image'   => 'contact/saddar.png',
    ],
    [
        'id'      => 'malir',
        'name'    => 'Malir Campus',
        'address' => '37/2-3 Hansabad, Rafe-e-Aam Society, Malir, Karachi',
        'phones'  => [
            ['label' => '0334 3872933', 'tel' => '+923343872933', 'note' => 'Pre-Primary'],
        ],
        'map'     => 'Nasra School, 37/2-3 Hansabad, Rafe-e-Aam Society, Malir, Karachi',
        'image'   => null,
    ],
    [
        'id'      => 'north-karachi',
        'name'    => 'North Karachi Campus',
        'address' => 'Plot No. ST-2, Housing Sector 5-J, North Karachi, Karachi',
        'phones'  => [
            ['label' => '0331 1079746', 'tel' => '+923311079746', 'note' => 'Pre-Primary'],
        ],
        'map'     => 'Nasra School, ST-2, Sector 5-J, North Karachi, Karachi',
        'image'   => 'contact/north-karachi.webp',
    ],
    [
        'id'      => 'korangi',
        'name'    => 'Korangi Campus',
        'address' => 'Dar us Salam Co-op. Housing Society Ltd., Sector 31, Sub Sector F, Korangi, Karachi',
        'phones'  => [
            ['label' => '(92-21) 3507 0775', 'tel' => '+922135070775', 'note' => null],
            ['label' => '(92-21) 3507 0776', 'tel' => '+922135070776', 'note' => null],
        ],
        'map'     => 'Nasra School, Darussalam Society, Sector 31-F, Korangi, Karachi',
        'image'   => 'contact/korangi.webp',
    ],
    [
        'id'      => 'super-highway',
        'name'    => 'Super Highway Campus',
        'address' => 'Sector 3-B, Scheme 33, Super Highway, Gadap Town, Karachi',
        'phones'  => [
            ['label' => '021-36830147', 'tel' => '+922136830147', 'note' => null],
        ],
        'map'     => 'Nasra School, Sector 3-B, Scheme 33, Super Highway, Gadap Town, Karachi',
        'image'   => null,
    ],
];
?>

<section class="fac-hero-media">
    <div class="fac-hero-media__img" aria-hidden="true">
        <?= photo('contact/hero.webp', '', 'h-full w-full', true) ?>
    </div>
    <div class="fac-hero-media__scrim" aria-hidden="true"></div>
    <div class="container fac-hero-media__content">
        <p class="about-hero__kicker" data-animate="fade-up">Nasra School · Karachi</p>
        <h1 class="about-hero__title" data-animate="fade-up" data-delay="80">Contact Us</h1>
        <p class="about-hero__lede" data-animate="fade-up" data-delay="160">
            Questions, information, or a campus visit request reach Head Office or any of our five campuses across Karachi.
        </p>
        <div class="about-hero__meta" data-animate="fade-up" data-delay="220">
            <span>Head Office</span>
            <span>Five campuses</span>
            <span>Visit requests welcome</span>
        </div>
    </div>
</section>

<section class="bg-white py-16 lg:py-20">
    <div class="container grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Get in touch</p>
            <h2 class="section-title mt-4">We’re here to help</h2>
            <p class="body-text mt-6">
                For any information, questions, or campus visit requests please email
                <a href="mailto:<?= e(config('contact.email')) ?>" class="font-semibold text-primary underline decoration-accent decoration-2 underline-offset-2"><?= e(config('contact.email')) ?></a>
                or send a message using the form below.
            </p>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <ul class="contact-hours">
                <?php foreach ($hours as $i => [$label, $value, $note]): ?>
                    <li class="contact-hours__item" data-animate="fade-up" data-delay="<?= 80 + $i * 60 ?>">
                        <p class="contact-hours__label"><?= e($label) ?></p>
                        <p class="contact-hours__value"><?= e($value) ?></p>
                        <p class="contact-hours__note"><?= e($note) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="contact-hq" data-animate="fade-up">
    <div class="contact-hq__body">
        <p class="eyebrow !text-accent">Central office</p>
        <h2 class="section-title mt-3 !text-white"><?= e($headOffice['name']) ?></h2>
        <p class="mt-5 flex gap-3 text-white/80 leading-relaxed">
            <i class="fa-solid fa-location-dot mt-1 text-accent" aria-hidden="true"></i>
            <span><?= e($headOffice['address']) ?></span>
        </p>
        <div class="mt-6 space-y-3">
            <a href="tel:<?= e($headOffice['tel']) ?>" class="contact-link">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <?= e($headOffice['phone']) ?>
            </a>
            <a href="mailto:<?= e($headOffice['email']) ?>" class="contact-link">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <?= e($headOffice['email']) ?>
            </a>
        </div>
        <a
            href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($headOffice['map']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-accent mt-8 self-start"
        >
            Open in Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
        </a>
    </div>
    <div class="contact-hq__map">
        <iframe
            title="Map of Nasra School Head Office, Tipu Sultan Road, Karachi"
            src="<?= e($mapEmbed($headOffice['map'])) ?>"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
    </div>
</section>

<section class="bg-white py-16 lg:py-24" aria-labelledby="campuses-title">
    <div class="container">
        <div class="max-w-2xl" data-animate="fade-up">
            <p class="eyebrow">Nasra School campuses</p>
            <h2 id="campuses-title" class="section-title mt-4">Find a campus near you</h2>
            <p class="lead mt-4">Select a campus for address, phone and directions on Google Maps.</p>
        </div>

        <div class="mt-10" data-campus-switcher data-animate="fade-up" data-delay="60">
            <div class="contact-campus-nav" role="tablist" aria-label="Campuses">
                <?php foreach ($campuses as $i => $campus): ?>
                    <button
                        type="button"
                        role="tab"
                        id="tab-<?= e($campus['id']) ?>"
                        aria-controls="panel-<?= e($campus['id']) ?>"
                        aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                        class="<?= $i === 0 ? 'is-active' : '' ?>"
                        data-campus-tab="<?= e($campus['id']) ?>"
                    >
                        <?= e($campus['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($campuses as $i => $campus): ?>
                <div
                    id="panel-<?= e($campus['id']) ?>"
                    class="contact-campus-panel<?= $i === 0 ? ' is-active' : '' ?>"
                    role="tabpanel"
                    aria-labelledby="tab-<?= e($campus['id']) ?>"
                    data-campus-panel="<?= e($campus['id']) ?>"
                    <?= $i === 0 ? '' : 'hidden' ?>
                >
                    <div class="contact-campus__info">
                        <h3 class="title-sm"><?= e($campus['name']) ?></h3>
                        <p class="mt-4 flex gap-3 body-text">
                            <i class="fa-solid fa-location-dot mt-1 text-primary" aria-hidden="true"></i>
                            <span><?= e($campus['address']) ?></span>
                        </p>
                        <ul class="mt-5 space-y-2">
                            <?php foreach ($campus['phones'] as $phone): ?>
                                <li>
                                    <a href="tel:<?= e($phone['tel']) ?>" class="inline-flex items-center gap-3 text-sm font-semibold text-primary hover:text-primary-light">
                                        <i class="fa-solid fa-phone text-accent" aria-hidden="true"></i>
                                        <?= e($phone['label']) ?>
                                        <?php if (!empty($phone['note'])): ?>
                                            <span class="font-normal text-muted">· <?= e($phone['note']) ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a
                            href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($campus['map']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline mt-6"
                        >
                            Directions <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                        <?php if (!empty($campus['image']) && is_file(PUBLIC_PATH . '/assets/images/' . $campus['image'])): ?>
                            <div class="contact-campus__photo">
                                <?= photo($campus['image'], $campus['name'], 'h-full w-full') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="contact-campus__map">
                        <iframe
                            title="Map of <?= e($campus['name']) ?>"
                            src="<?= $i === 0 ? e($mapEmbed($campus['map'])) : '' ?>"
                            data-map-src="<?= e($mapEmbed($campus['map'])) ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="contact-form-wrap py-16 lg:py-24" id="inquire">
    <div class="container grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
        <div class="lg:col-span-5" data-animate="fade-up">
            <p class="eyebrow">Send a message</p>
            <h2 class="section-title mt-4">Write to us</h2>
            <p class="body-text mt-6">
                Share your question or request a campus visit. Our team will get back to you as soon as possible.
            </p>
            <div class="mt-8 space-y-3 text-sm text-muted">
                <p class="flex items-center gap-3"><i class="fa-solid fa-envelope text-primary" aria-hidden="true"></i> <?= e(config('contact.email')) ?></p>
                <p class="flex items-center gap-3"><i class="fa-solid fa-phone text-primary" aria-hidden="true"></i> <?= e(config('contact.phone')) ?></p>
            </div>
        </div>
        <div class="lg:col-span-7" data-animate="fade-up" data-delay="80">
            <div class="contact-form-panel">
                <form
                    id="contact-form"
                    action="<?= base_url('contact') ?>"
                    method="post"
                    class="space-y-4 js-ajax-form"
                    novalidate
                >
                    <?= csrf_field() ?>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="form-field">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" name="name" class="form-input" autocomplete="name"
                                   required data-parsley-required-message="Please enter your name."
                                   data-parsley-minlength="2" data-parsley-minlength-message="Name is too short."
                                   data-parsley-trigger="change blur"
                                   data-parsley-errors-container="#contact-name-errors">
                            <div id="contact-name-errors" class="parsley-errors-list-host" aria-live="polite"></div>
                        </div>
                        <div class="form-field">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input" autocomplete="email"
                                   required data-parsley-required-message="Please enter your email."
                                   data-parsley-type="email" data-parsley-type-message="Enter a valid email address."
                                   data-parsley-trigger="change blur"
                                   data-parsley-errors-container="#contact-email-errors">
                            <div id="contact-email-errors" class="parsley-errors-list-host" aria-live="polite"></div>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="form-field">
                            <label for="phone" class="form-label">Phone <span class="font-normal text-muted">(optional)</span></label>
                            <input type="tel" id="phone" name="phone" class="form-input" autocomplete="tel"
                                   placeholder="e.g. 03XX XXXXXXX"
                                   data-parsley-pattern="^[\d\s+\-()]{7,20}$"
                                   data-parsley-pattern-message="Enter a valid phone number."
                                   data-parsley-trigger="change blur"
                                   data-parsley-errors-container="#contact-phone-errors">
                            <div id="contact-phone-errors" class="parsley-errors-list-host" aria-live="polite"></div>
                        </div>
                        <div class="form-field">
                            <label for="campus" class="form-label">Campus interest</label>
                            <select id="campus" name="campus" class="form-select js-select2" data-placeholder="General / Head Office">
                                <option value="">General / Head Office</option>
                                <?php foreach ($campuses as $campus): ?>
                                    <option value="<?= e($campus['name']) ?>"><?= e($campus['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" rows="5" class="form-input" placeholder="How can we help?"
                                  required data-parsley-required-message="Please enter your message."
                                  data-parsley-minlength="10" data-parsley-minlength-message="Message should be at least 10 characters."
                                  data-parsley-trigger="change blur"
                                  data-parsley-errors-container="#contact-message-errors"></textarea>
                        <div id="contact-message-errors" class="parsley-errors-list-host" aria-live="polite"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message <i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>
