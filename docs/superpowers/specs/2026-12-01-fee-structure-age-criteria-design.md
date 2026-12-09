# Fee Structure + Age Criteria design

**Date:** 2026-12-01  
**Status:** Approved — implementation plan next  
**Source:** https://nasraschool.edu.pk/admissions/fee-schedule-and-age-criteria/

## Goal

Ship two missing Admissions pages from the live combined Fee Schedule & Age Criteria content, matching the admissions hub look (photo hero, soft studio boards, green CTAs).

## Brand

- **Nasra School** only — never ETNS / Education Trust Nasra School.
- Tokens: `#004D26`, `#00331A`, `#FFCC00`.
- Academic year label: **2026–2027**.

## Approved decisions

| Decision | Choice |
|----------|--------|
| Scope | Both `/admissions/fee-structure` and `/admissions/age-criteria` |
| Heroes | Same full-bleed photo on both |
| Numbers UI | Soft studio boards (not dense tables / not card grids) |

## Scope

### In

1. Routes for both pages  
2. Data files + views + CSS  
3. Shared hero image from live site  
4. Fee Structure: intro, tuition spotlight, admission charges, annual charges, notes, CTA  
5. Age Criteria: intro, three age bands, eligibility note, CTA  
6. Cross-links between the two pages + Contact / Admission Process  

### Out

- Online payment / fee calculator  
- Campus-specific fee variants beyond the “may vary” note  
- PDF download  
- Merging into a single URL (nav stays split)

## Fee Structure — architecture

1. Photo hero — kicker `Admissions · Fees`, title `Fee Structure`, lede AY 2026–27, meta chips, CTAs `#tuition` + Age Criteria  
2. Intro — affordable access copy  
3. Tuition spotlight — Rs. 5,800 / month + variation note  
4. Admission charges — list board (Admission 10,000; Security 5,000; Form 500; TC 1,000) + HSSC may differ  
5. Annual charges — Pre-Primary 12,000; Primary/Secondary 5,200; Higher Secondary 15,000  
6. CTA — Contact + Age Criteria + Admission Process  

## Age Criteria — architecture

1. Photo hero — kicker `Admissions · Age`, title `Age Criteria`, lede on eligibility at admission, CTAs `#ages` + Fee Structure  
2. Intro — short policy sentence  
3. Three bands — Pre-Primary Nursery 2.5–3.5; Primary Class 1 5.5–6.5; Secondary Class 6 10.5–11.5  
4. Note — must meet age at time of admission  
5. CTA — Contact + Fee Structure + Admission Process  

## Content amounts (exact)

| Item | Amount (PKR) |
|------|----------------|
| Standard monthly tuition | 5,800 |
| Admission Fee | 10,000 |
| Security Deposit (Refundable) | 5,000 |
| Application Form | 500 |
| Transfer Certificate | 1,000 |
| Annual Pre-Primary | 12,000 |
| Annual Primary / Secondary | 5,200 |
| Annual Higher Secondary | 15,000 |

## Visual

- Reuse `fac-hero-media`; eager `photo(..., true)`  
- Soft studio `#f4f7f5` sections; white boards with hairline borders  
- Amounts: tabular/right-aligned; labels left  
- Age bands: 3-column desktop, stack mobile — eyebrow level, class, age range  
- Yellow-left notes for HSSC / eligibility  
- Green CTA bands with yellow top rule  
- Shared hero: `HUS09197-1-scaled.jpg` → `public/assets/images/admissions/fee-age-hero.jpg`

## Technical

| Path | Role |
|------|------|
| `app/routes.php` | Both routes |
| `app/data/fee-structure.php` | Fee copy + amounts |
| `app/data/age-criteria.php` | Age bands |
| `app/views/pages/fee-structure.php` | Fee page |
| `app/views/pages/age-criteria.php` | Age page |
| `public/assets/css/app.css` | `.adm-fee-*` / `.adm-age-*` |
| `public/assets/images/admissions/fee-age-hero.jpg` | Shared hero |

## Success criteria

- Both URLs resolve + sitemap  
- All live amounts/ages present; Nasra School branding  
- Soft boards, not WordPress table dump  
- Cross-links work; Contact CTA uses config tel/email  
- Desktop + mobile readable  

## Implementation notes

1. Routes + both data files  
2. Download shared hero  
3. Both views  
4. Shared CSS  
5. QA both pages  
