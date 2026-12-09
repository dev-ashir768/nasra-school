# Admission Schedule page design — `/admissions/schedule`

**Date:** 2026-12-01  
**Status:** Approved — implementation plan ready  
**Source content:** https://nasraschool.edu.pk/admissions/admission-schedule/

## Goal

Build the missing Admission Schedule page linked under Admissions nav. Port live-site schedule content into a professional parent-facing hub with a full-bleed photo hero and a horizontal milestone timeline (vertical on mobile).

## Brand rules

- Use **Nasra School** in all user-facing copy.
- Do not use ETNS / Education Trust Nasra School wording from the legacy page.
- Match site tokens (`#004D26`, `#00331A`, `#FFCC00`) and admissions family patterns (Admission Process photo hero + green CTA).

## Approved decisions

| Decision | Choice |
|----------|--------|
| Content mix | Balanced hub: overview → timeline → test/interview → forms note → AKU-EB affiliation → CTA |
| Hero | Full-bleed photo (live schedule image) |
| Timeline UI | Horizontal milestone track; stacks vertically on mobile |
| Milestone style | Dot milestones on a hairline (not numbered beads / not dark tiles) |

## Scope

### In

1. Route + page for `/admissions/schedule`
2. Data file for overview, timeline stages, test/interview, forms note, affiliation, achievements
3. Full-bleed photo hero (downloaded live image)
4. Horizontal/vertical adaptive milestone timeline (5 stages)
5. Entry test & interview section
6. Forms availability / fee callout
7. Malir Campus AKU-EB affiliation + achievements
8. CTA linking Contact + Admission Process
9. CSS for timeline + supporting sections

### Out

- Online application form / payment
- Fee amounts or fee-structure page content
- Age criteria page
- Downloadable PDF calendar
- Per-campus custom dates (campus informs dates — keep that as copy)

## Page architecture

| # | Section | Purpose |
|---|---------|---------|
| 1 | Full-bleed photo hero | Entry + jump to timeline / contact |
| 2 | Overview | Levels open + structured year-start process |
| 3 | Timeline | 5-stage Jan→Apr milestone track |
| 4 | Entry test & interview | Timing + accepted list / challans |
| 5 | Forms note | Where forms live + non-refundable fee |
| 6 | Academic affiliation | Malir AKU-EB + achievements |
| 7 | CTA | Contact + Admission Process |

## Content (live site → Nasra School wording)

### Hero

- Kicker: `Admissions · Schedule`
- Title: `Admission Schedule`
- Lede: structured year-start cycle for Pre-Primary, Primary and Secondary
- Meta: `Pre-Primary–Secondary` · `Jan–Apr` · `Campus-based`
- CTAs: `#timeline`, Contact Us
- Image: `https://nasraschool.edu.pk/wp-content/uploads/2026/03/HUS00102-scaled.jpg` → `public/assets/images/admissions/admission-schedule-hero.jpg`

### Overview

- Admissions open for Pre-Primary, Primary, and Secondary
- Process begins at the start of the academic year; structured for a smooth, transparent path
- For advanced Primary/Secondary seats, contact the relevant campus

### Timeline stages

| Stage | Label (short) | Timeline |
|-------|---------------|----------|
| 1 | Application form distribution | Mid-January to first week of March |
| 2 | Deadline for form submission | Mid-March |
| 3 | Entry test & interview | End of March |
| 4 | Announcement of accepted candidates | Second week of April |
| 5 | Fee payment deadline | By mid-April |

### Entry test & interview

- Applicants appear for an Admission Entry Test
- Tests/interviews generally within two weeks after form submission
- Campus informs specific dates
- Accepted list displayed at campus accounts office; admission fee challans issued same date

### Forms note

- Forms available from the Headmistress’s Office at each campus
- Non-refundable application fee on submission
- Online download still submitted completed to the campus with the required fee

### Academic affiliation

- Nasra School Malir Campus affiliated with AKU-EB
- AKU-EB SSC and HSSC; HEC-accredited; National Curriculum of Pakistan
- Achievements:
  - Malir Campus affiliated with AKU-EB in 2006
  - Upgraded to Higher Secondary under AKU-EB in 2010
  - Hundreds of students completed SSC/HSSC with commendable results
- Pride line: preparing students to excel nationally and internationally

### CTA

- Contact Us + link to `/admissions/admission-process`
- Use `config('contact.*')` for phone/email when present

## Visual direction

### Hero

- Reuse `fac-hero-media` pattern (same as Admission Process)
- Eager-load hero image (`photo(..., true)`)
- First viewport: brand + one headline + short lede + CTA group + dominant image only

### Timeline — Dot milestones

- Desktop: 5 columns on a continuous hairline; green dots (first/active can use yellow ring accent sparingly)
- Stage title + timeline text under each dot
- Mobile (`<768px` or `<1024px`): stack as vertical dotted rail (reuse connector idea from Admission Process rail, but dots not numbered process badges)
- Soft white or soft studio section background
- `scroll-margin-top` on `#timeline`

### Other sections

- Overview: two-column intro like other hub pages
- Test/interview: white section with short bullets
- Forms: bordered soft panel / yellow-left note for fee reminder
- Affiliation: soft surface with achievement list (not icon cards)
- CTA: green band with yellow top accent (Partners / Admission Process pattern)

### Motion

- 2–3 `data-animate` entrances (hero, timeline, CTA)

## Technical design

| Path | Role |
|------|------|
| `app/routes.php` | `/admissions/schedule` |
| `app/data/admission-schedule.php` | Copy structures |
| `app/views/pages/admission-schedule.php` | Markup (view key `admission-schedule`) |
| `public/assets/css/app.css` | `.adm-sched-*` styles |
| `public/assets/images/admissions/admission-schedule-hero.jpg` | Hero |

### Patterns to reuse

- Admission Process hero/CTA patterns
- `photo()`, `e()`, `base_url()`, contact config
- Semantic `<ol>` for timeline stages

## Responsive

- Timeline horizontal ≥768/1024; vertical below
- Forms panel and affiliation stack on mobile
- CTA buttons wrap

## Accessibility

- Timeline as ordered list with visible stage names/dates
- Decorative connector line `aria-hidden` where appropriate
- Section `aria-labelledby`
- Sufficient contrast on scrim and dots

## Success criteria

- `/admissions/schedule` resolves and is in sitemap
- All live topics present with Nasra School branding
- Timeline reads as milestones, not a WordPress table dump
- Hero is full-bleed photo
- Links to Contact and Admission Process work
- Desktop + mobile remain clear

## Implementation notes

1. Route + data
2. Download hero
3. View sections
4. Timeline CSS (horizontal + mobile stack)
5. QA pass
