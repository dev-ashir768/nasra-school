# Pre-Primary Academics Page — Design Spec

**Date:** 2026-12-01  
**Status:** Approved by user directive (recommended path; no further Q&A)  
**Scope:** Ship `/academics/pre-primary` + reusable academic-stage shell for later Primary / Secondary / HSSC pages

## Goal

A next-level Pre-Primary page using content from nasraschool.edu.pk/academics/pre-primary/, matching Nasra brand and existing interior page patterns (`about-hero` / media hero, `about-cta`), with a CSS/markup shell other academic stages can reuse.

## Locked decisions

| Topic | Choice |
| --- | --- |
| Scope | Pre-Primary only now + reusable `academic-stage*` shell |
| Hero | Full-bleed media hero (`home/pre-primary.jpg`) with dark scrim + about-hero typography |
| Content source | Live site: age bands, ECED learning model, sports/karate, Project Day, admissions note |
| Visual | Green/gold Nasra brand; playful motion; no emoji / purple / cream tropes |
| Out of scope | Other stage pages’ full content; admissions form; new photo shoot |

## Page stack

1. **Media hero** — Academics · Pre-Primary / title / lede / meta chips (ECED · Ages 2.5–5.5 · Play-based)
2. **Age levels** — three bands: 2.5–3.5, 3.5–4.5, 4.5–5.5 (Junior / Middle / Senior Prep framing)
3. **Learning model & facilities** — ECED copy + amenity-style list (stories, play, art, music, outdoor, concert)
4. **Experiences** — Sports & games, Karate (Senior Prep), Annual Project Day
5. **Admissions note** — test + parent interview; CTA to Contact / Admissions when available
6. **Stage switcher** — links to Primary / Secondary / Higher Secondary (pages may 404 until built)
7. **`about-cta`** — Contact / About

## Files

- `app/views/pages/pre-primary.php` (new)
- `app/routes.php` — `/academics/pre-primary`
- `public/assets/css/app.css` — `.academic-stage*` shell styles
- Image: `public/assets/images/home/pre-primary.jpg` (existing)

## Acceptance

- Nav Pre-Primary and home stage card resolve to 200
- Mobile + desktop readable; reduced-motion friendly animations
- Sitemap includes the route
