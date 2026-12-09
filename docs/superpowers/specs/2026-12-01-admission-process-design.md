# Admission Process page design — `/admissions/admission-process`

**Date:** 2026-12-01  
**Status:** Approved for planning (pending user review of this spec)  
**Source content:** https://nasraschool.edu.pk/admissions/admission-process/

## Goal

Build the missing Admission Process page already linked under Admissions nav. Port live-site content into a professional, parent-facing hub with a full-bleed photo hero and a clear vertical process rail.

## Brand rules

- Use **Nasra School** in all user-facing copy.
- Do not use ETNS / Education Trust Nasra School wording from the legacy page.
- Match existing site tokens (`#004D26`, `#00331A`, `#FFCC00`) and patterns (Facilities media hero, Partners CTA band).

## Approved decisions

| Decision | Choice |
|----------|--------|
| Content mix | Balanced hub: vision → process → policy → transfer → CTA |
| Hero | Full-bleed photo (live admissions image) |
| Layout approach | Process timeline hub |
| Process UI | Vertical rail with numbered steps |

## Scope

### In

1. Route + page for `/admissions/admission-process`
2. Data file with vision, pillars, process steps, policy, payments, transfer, contact cues
3. Full-bleed photo hero using downloaded live image
4. Vertical numbered process rail (Documents → Test → Interview)
5. Policy + payments + non-refundable / transfer-fee notes
6. Transfer & withdrawal section
7. Admissions CTA band
8. CSS for hero/process/policy/CTA

### Out

- Online application form / payment gateway
- Schedule, fee structure, age-criteria pages (separate nav items)
- Campus-specific calendars
- PDF downloads (unless already linked elsewhere later)

## Page architecture

| # | Section | Purpose |
|---|---------|---------|
| 1 | Full-bleed photo hero | Brand + entry; CTAs to process and contact |
| 2 | Vision | “Every parent has a dream” + four focus pillars |
| 3 | Application process | Vertical rail: 3 stages with supporting detail |
| 4 | Admission policy | January cycle, assessment timing, seat-securing fees, notes |
| 5 | Transfer & withdrawal | TC process and policy cases |
| 6 | CTA | Contact admissions / Head Office |

## Content (from live site, Nasra School wording)

### Hero

- Kicker: `Admissions · Process`
- Title: `Every parent has a dream`
- Lede: short line on nurturing students from Nursery to Class XII through balanced teaching
- Meta chips: `Nursery–XII` · `January cycle` · `Test + interview`
- CTAs: jump to `#process`, Contact Us
- Image: download `https://nasraschool.edu.pk/wp-content/uploads/2026/03/HUS09779-scaled.jpg` → `public/assets/images/admissions/admission-process-hero.jpg` (or `.webp` if converted)

### Vision

- Intro paragraphs adapted from live “Every Parent Has a Dream” body
- Pillars (labels only, no icon-card grid):
  - Intellectual development
  - Creative expression
  - Character building
  - Physical and athletic growth

### Application process (vertical rail)

1. **Submission of required documents** — NADRA Birth Certificate / B-Form to Headmistress; Application Slip; Accounts issues form after application fee; submit-by date; Transfer Certificate required for Primary/Secondary
2. **Oral and written test** — test slip with date/time after form submission
3. **Parent / guardian interview** — shortlist after passing test; possible parent interview; Accounts issues fee vouchers; admission confirmed only after voucher paid by deadline

### Admission policy

- Cycle begins each year in **January**
- Tests/interviews within ~two weeks of application submission
- Results ~one week after interviews
- Admission only after successful assessment
- To secure seat after offer, payments typically include:
  - Admission Fee
  - Annual Fee
  - Two Months’ Tuition Fee
  - Refundable Security Deposit
- Notes: admission package fees non-refundable once paid; campus transfer fee applies

### Transfer & withdrawal

- Written notice to administration
- After dues clearance, TC in ~one week
- Processing fee for TC
- Repeated failure / multiple disciplinary warnings may lead to TC per policy

### CTA

- Invite parents to contact Admissions / Head Office
- Use site `config('contact.email')` / `config('contact.tel')` / `config('contact.phone')` where available
- Buttons: Contact Us; optional mailto

## Visual direction

### Hero

- Reuse Facilities-style full-bleed media hero (`fac-hero-media` pattern or dedicated `adm-hero` clone): edge-to-edge image, scrim, white title/lede, meta chips
- First viewport: brand signal + one headline + short support + CTA group + dominant image — no fee tables or policy dumps in the hero

### Process rail

- Continuous vertical line with numbered circular markers (green fill, yellow number or accent)
- Step title + short body; nested bullets only where the live content needs them (documents stage)
- White or soft background; no stacked card plates

### Policy

- Soft studio surface (`#f4f7f5` or equivalent)
- Strong “Begins in January” signal
- Payment items as a clean checklist (not price amounts — live page lists categories only)
- Caution note for non-refundable / transfer fee (border accent, not alarmist)

### CTA

- Partners/Alumni-style green band with yellow top accent line

### Motion

- 2–3 intentional `data-animate` entrances (hero, process steps, CTA)

## Technical design

| Path | Role |
|------|------|
| `app/routes.php` | Add `/admissions/admission-process` |
| `app/data/admission-process.php` | All page copy structures |
| `app/views/pages/admission-process.php` | Markup |
| `public/assets/css/app.css` | `.adm-*` / process-rail styles |
| `public/assets/images/admissions/*` | Hero image |

### Patterns to reuse

- Facilities media hero for photo treatment
- Eyebrow / section-title / body-text / lead
- `photo()` for hero image
- `e()` escaping; `aria-labelledby` on sections
- Contact config for CTA tel/email

## Responsive

- Hero: existing media-hero behavior
- Pillars: wrap row on mobile
- Process rail: single column; comfortable tap/read spacing
- Policy checklist: stacks cleanly
- CTA: stacked buttons on small screens

## Accessibility

- Section landmarks with headings
- Hero image meaningful alt (or empty alt if purely decorative with text already conveying meaning — prefer descriptive alt of scene)
- Sufficient contrast on scrim text and yellow-on-green numbers
- Lists use semantic `<ol>` / `<ul>`

## Success criteria

- `/admissions/admission-process` resolves and appears in sitemap
- All live content topics present with Nasra School branding
- Vertical process rail is the clear spine of the page
- Hero is full-bleed photo, not inset card
- No online form or fabricated fee amounts
- Desktop and mobile remain clear and on-brand

## Implementation notes

1. Route + data file
2. Download hero image
3. Build view sections in order
4. Style process rail + policy + CTA
5. Manual desktop/mobile QA
