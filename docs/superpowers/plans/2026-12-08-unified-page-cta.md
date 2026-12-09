# Unified Page CTA Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Make every bottom page CTA use the dark `about-cta` shell with optional contact slots and consistent mobile full-width buttons.

**Architecture:** Extend `.about-cta` in `app.css` with lede/detail/person styles and mobile action rules. Convert the five green-band CTAs (partners + four admissions subpages) to `about-cta` markup without changing copy or destinations. Delete obsolete `partners-cta` / `adm-*-cta` stylesheet blocks.

**Tech Stack:** PHP views, `public/assets/css/app.css`, existing `.btn` / `.section-title` / `.eyebrow` patterns.

**Spec:** `docs/superpowers/specs/2026-12-08-unified-page-cta-design.md`

## Global Constraints

- Always write **Nasra School** in user-facing copy — never ETNS / Education Trust Nasra School.
- Do not change CTA copy or button destinations.
- Do not introduce a shared PHP partial in this plan.
- Preserve `#partner-with-us` id and `scroll-margin-top: 9rem`.
- No `!px-*` / `!py-*` / `text-base` overrides on CTA buttons.
- This repo has no automated PHP/CSS test suite — verify with `php -l`, ripgrep, and browser spot-checks.
- Do not commit unless the user explicitly asks.

---

## File map

| File | Responsibility |
|------|----------------|
| `public/assets/css/app.css` | Extend `.about-cta*`; keep `#partner-with-us` scroll rule; delete legacy CTA blocks |
| `app/views/pages/partners.php` | Convert bottom CTA to `about-cta` |
| `app/views/pages/admission-process.php` | Convert bottom CTA to `about-cta` |
| `app/views/pages/admission-schedule.php` | Convert bottom CTA to `about-cta` |
| `app/views/pages/fee-structure.php` | Convert bottom CTA to `about-cta` |
| `app/views/pages/age-criteria.php` | Convert bottom CTA to `about-cta` |

Existing `about-cta` pages (home, about, academics, `academic-stage.php`, etc.) are not rewritten; they inherit new mobile button CSS only.

---

### Task 1: Extend `about-cta` CSS

**Files:**
- Modify: `public/assets/css/app.css` (around the existing `.about-cta` block ~2635–2663)

**Interfaces:**
- Consumes: existing `.about-cta`, `.about-cta__inner`, `.about-cta__actions`
- Produces: `.about-cta__lede`, `.about-cta__detail`, `.about-cta__person`, `.about-cta__name`, `.about-cta__role`, mobile full-width `.about-cta__actions .btn`

- [ ] **Step 1: Confirm current `about-cta` block**

Open `public/assets/css/app.css` and locate:

```css
.about-cta {
    position: relative;
    background: #111;
    color: #fff;
    overflow: hidden;
}
.about-cta::before {
    content: '';
    position: absolute;
    inset: 0 auto 0 0;
    width: 4px;
    background: linear-gradient(180deg, #FFCC00, #004D26);
}
.about-cta__inner {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 1.5rem;
    padding-block: 3.5rem;
}
@media (min-width: 768px) {
    .about-cta__inner {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
    }
}
.about-cta__actions { display: flex; flex-wrap: wrap; gap: 0.75rem; }
```

- [ ] **Step 2: Append optional slots + mobile rules after `.about-cta__actions`**

Replace the single-line `.about-cta__actions` rule and add the following immediately after it (keep the existing `.about-cta` / `__inner` rules unchanged):

```css
.about-cta__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.about-cta__lede {
    margin: 1rem 0 0;
    max-width: 34rem;
    font-size: 1.02rem;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.75);
}
.about-cta__detail {
    margin: 1.15rem 0 0;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}
.about-cta__detail a {
    color: #FFCC00;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.about-cta__detail a:hover {
    color: #fff;
}
.about-cta__person {
    margin-top: 1.5rem;
}
.about-cta__name {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
}
.about-cta__role {
    margin: 0.25rem 0 0;
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.7);
}
@media (max-width: 639px) {
    .about-cta__actions .btn {
        flex: 1 1 100%;
        justify-content: center;
        text-align: center;
    }
    .about-cta__detail {
        word-break: break-word;
    }
}
```

- [ ] **Step 3: Ensure `#partner-with-us` scroll-margin survives cleanup**

Confirm this rule exists (currently near partners CTA styles). It must remain after Task 4 deletes `.partners-cta*`:

```css
#partner-with-us {
    scroll-margin-top: 9rem;
}
```

If it only lives inside a partners-only block that will be deleted, move it to sit with other page scroll-margin rules (or immediately after the new `about-cta` mobile block).

- [ ] **Step 4: Verify CSS selectors are present**

Run (from repo root, PowerShell):

```powershell
Select-String -Path "public\assets\css\app.css" -Pattern "about-cta__lede|about-cta__person|about-cta__actions \.btn|#partner-with-us"
```

Expected: matches for `__lede`, `__person`, mobile `__actions .btn`, and `#partner-with-us`.

---

### Task 2: Convert partners bottom CTA

**Files:**
- Modify: `app/views/pages/partners.php` (bottom `<section id="partner-with-us" …>` through end of that section)

**Interfaces:**
- Consumes: Task 1 classes (`about-cta__lede`, `__person`, `__name`, `__role`, `__detail`, `__actions`); existing `$partnersContact`, `$mailHref`, `$telHref`
- Produces: Partners bottom band using `about-cta` markup with `id="partner-with-us"` preserved

- [ ] **Step 1: Replace the partners CTA section**

Replace the entire bottom CTA section with:

```php
<section id="partner-with-us" class="about-cta" aria-labelledby="partners-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Partner with us</p>
            <h2 id="partners-cta-title" class="section-title mt-4 !text-white">Speak, mentor, sponsor or visit</h2>
            <p class="about-cta__lede">
                For information on partnering with Nasra School as a speaker, mentor or sponsor of our students and teachers, organizing a workplace or landmark visit, or supporting our ongoing initiatives, please contact:
            </p>
            <div class="about-cta__person">
                <p class="about-cta__name"><?= e($partnersContact['name']) ?></p>
                <p class="about-cta__role"><?= e($partnersContact['role']) ?></p>
                <p class="about-cta__detail">
                    <a href="<?= e($mailHref) ?>"><?= e($partnersContact['email']) ?></a>
                </p>
                <p class="about-cta__detail">
                    Head Office:
                    <a href="<?= e($telHref) ?>"><?= e($partnersContact['phone']) ?></a>
                </p>
            </div>
        </div>
        <div class="about-cta__actions">
            <a href="<?= e($mailHref) ?>" class="btn btn-accent">
                Email <?= e($partnersContact['name']) ?>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Lint + grep**

```powershell
php -l app\views\pages\partners.php
Select-String -Path "app\views\pages\partners.php" -Pattern "partners-cta|about-cta"
```

Expected: `No syntax errors`; matches for `about-cta`, **no** `partners-cta` class names left in the view.

---

### Task 3: Convert Admissions subpage CTAs

**Files:**
- Modify: `app/views/pages/admission-process.php` (bottom CTA section)
- Modify: `app/views/pages/admission-schedule.php` (bottom CTA section)
- Modify: `app/views/pages/fee-structure.php` (bottom CTA section)
- Modify: `app/views/pages/age-criteria.php` (bottom CTA section)

**Interfaces:**
- Consumes: Task 1 `about-cta*` classes; existing `$contactPhone`, `$contactTel`, `$contactEmail`, `$mailHref` on each page
- Produces: All four bottom bands on `about-cta`

- [ ] **Step 1: Replace `admission-process.php` CTA**

```php
<section class="about-cta" aria-labelledby="adm-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Ready to apply</p>
            <h2 id="adm-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
            <p class="about-cta__lede">
                Questions about documents, test dates, or confirming a seat? Reach Nasra School Head Office and we will guide you to the right campus section.
            </p>
            <?php if ($contactPhone !== '' || $contactEmail !== ''): ?>
                <p class="about-cta__detail">
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                        <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                        <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('contact') ?>" class="btn btn-accent">
                Contact Us <i class="fa-solid fa-arrow-right"></i>
            </a>
            <?php if ($contactEmail !== ''): ?>
                <a href="<?= e($mailHref) ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Email Admissions</a>
            <?php endif; ?>
        </div>
    </div>
</section>
```

- [ ] **Step 2: Replace `admission-schedule.php` CTA**

```php
<section class="about-cta" aria-labelledby="sched-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Next step</p>
            <h2 id="sched-cta-title" class="section-title mt-4 !text-white">Ready to begin?</h2>
            <p class="about-cta__lede">
                Review the admission process, or contact Nasra School Head Office for campus-specific dates and form guidance.
            </p>
            <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
                <p class="about-cta__detail">
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                        <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                        <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-accent">
                Admission Process <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
        </div>
    </div>
</section>
```

- [ ] **Step 3: Replace `fee-structure.php` CTA**

```php
<section class="about-cta" aria-labelledby="fee-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Questions about fees</p>
            <h2 id="fee-cta-title" class="section-title mt-4 !text-white">Talk to Admissions</h2>
            <p class="about-cta__lede">Confirm campus-specific details, or check age eligibility before you apply.</p>
            <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
                <p class="about-cta__detail">
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                        <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                        <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions/age-criteria') ?>" class="btn btn-accent">Age Criteria <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Replace `age-criteria.php` CTA**

```php
<section class="about-cta" aria-labelledby="age-cta-title">
    <div class="container about-cta__inner" data-animate="fade-up">
        <div>
            <p class="eyebrow !text-accent">Next step</p>
            <h2 id="age-cta-title" class="section-title mt-4 !text-white">Plan your application</h2>
            <p class="about-cta__lede">Review fees for AY 2026–27, or contact Nasra School for campus guidance.</p>
            <?php if (($contactPhone !== '' && $contactTel !== '') || $contactEmail !== ''): ?>
                <p class="about-cta__detail">
                    <?php if ($contactPhone !== '' && $contactTel !== ''): ?>
                        <a href="tel:<?= e($contactTel) ?>"><?= e($contactPhone) ?></a>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <?php if ($contactPhone !== '' && $contactTel !== ''): ?><span aria-hidden="true"> · </span><?php endif; ?>
                        <a href="<?= e($mailHref) ?>"><?= e($contactEmail) ?></a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="about-cta__actions">
            <a href="<?= base_url('admissions/fee-structure') ?>" class="btn btn-accent">Fee Structure <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Contact Us</a>
            <a href="<?= base_url('admissions/admission-process') ?>" class="btn btn-outline !border-white/40 !text-white hover:!bg-white hover:!text-primary">Admission Process</a>
        </div>
    </div>
</section>
```

- [ ] **Step 5: Lint all four views + confirm no legacy CTA classes remain in views**

```powershell
php -l app\views\pages\admission-process.php
php -l app\views\pages\admission-schedule.php
php -l app\views\pages\fee-structure.php
php -l app\views\pages\age-criteria.php
Select-String -Path "app\views\pages\*.php" -Pattern "partners-cta|adm-cta|adm-sched-cta|adm-fee-cta|adm-age-cta"
```

Expected: all four `No syntax errors`; **no matches** in views for those class prefixes.

---

### Task 4: Delete legacy CTA CSS + acceptance check

**Files:**
- Modify: `public/assets/css/app.css` (remove `.partners-cta*` CTA block, `.adm-cta*` CTA block, `.adm-sched-cta*` CTA block, `.adm-fee-cta` / `.adm-age-cta` CTA block)
- Do **not** delete non-CTA rules (`.partners-grid`, `.adm-pillars`, timelines, tuition tables, etc.)

**Interfaces:**
- Consumes: Tasks 2–3 (no views reference legacy CTA classes)
- Produces: Single CTA visual system via `.about-cta*` only

- [ ] **Step 1: Delete the partners CTA stylesheet block**

Remove from `.partners-cta {` through `.partners-cta__actions { … }` and the mobile rule that only targets `.partners-cta__actions .btn` **if that media query becomes empty or only held CTA rules**. Keep `#partner-with-us { scroll-margin-top: 9rem; }` (Task 1). Keep partners grid/list rules.

Exact selectors to remove (CTA-only):

- `.partners-cta`, `.partners-cta::before`, `.partners-cta__panel`, `.partners-cta__lede`, `.partners-cta__person`, `.partners-cta__name`, `.partners-cta__role`, `.partners-cta__detail`, `.partners-cta__detail a`, `.partners-cta__detail a:hover`, `.partners-cta__actions`
- Inside `@media (max-width: 639px)` near partners: only the `.partners-cta__actions .btn` rule (leave grid/list mobile rules)

- [ ] **Step 2: Delete admission-process CTA block**

Remove `.adm-cta` through its closing mobile `@media` that only styles `.adm-cta__actions .btn` and `.adm-cta__detail`.

- [ ] **Step 3: Delete admission-schedule CTA block**

Remove `.adm-sched-cta` through its mobile `@media` for `.adm-sched-cta__actions .btn` / `.adm-sched-cta__detail`.

- [ ] **Step 4: Delete fee/age CTA block**

Remove the combined `.adm-fee-cta, .adm-age-cta` rules through their mobile `@media` for actions/detail. Keep `.adm-fee-tuition`, `.adm-age-bands`, and other fee/age content styles.

- [ ] **Step 5: Repo-wide acceptance grep**

```powershell
Select-String -Path "app\views\**\*.php","public\assets\css\app.css" -Pattern "partners-cta|adm-cta|adm-sched-cta|adm-fee-cta|adm-age-cta" 
Select-String -Path "public\assets\css\app.css" -Pattern "about-cta__lede|about-cta__person|#partner-with-us"
php -l app\views\pages\partners.php
php -l app\views\pages\admission-process.php
php -l app\views\pages\admission-schedule.php
php -l app\views\pages\fee-structure.php
php -l app\views\pages\age-criteria.php
```

Expected:

- No leftover `partners-cta` / `adm-cta` / `adm-sched-cta` / `adm-fee-cta` / `adm-age-cta` in views or CSS
- `about-cta__lede`, `about-cta__person`, `#partner-with-us` still present in CSS
- All five PHP files lint clean

- [ ] **Step 6: Browser spot-check**

With the local server running, open at mobile width (~375px) and desktop (~1280px):

1. `/community/partners` — dark CTA, person block, `#partner-with-us` from hero button scrolls correctly
2. `/admissions/admission-process` — dark CTA + phone/email
3. `/admissions/schedule` — dark CTA
4. `/admissions/fee-structure` — dark CTA, three buttons stack on mobile
5. `/admissions/age-criteria` — dark CTA
6. `/` and `/about` — existing `about-cta` still looks correct; buttons full-width on mobile

---

## Spec coverage (self-review)

| Spec requirement | Task |
|------------------|------|
| Extend `about-cta` with optional slots + mobile buttons | Task 1 |
| Convert partners + four admissions CTAs | Tasks 2–3 |
| Remove obsolete CTA CSS | Task 4 |
| Existing `about-cta` pages inherit responsive rules | Task 1 (no markup rewrite) |
| Preserve copy / destinations / `#partner-with-us` | Tasks 2–3 + Task 1 scroll rule |
| No shared partial / no hero CTA changes | Out of scope — not in tasks |

Placeholder scan: none. Class names consistent (`about-cta__*` throughout).
