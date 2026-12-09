# Nasra School Brand Redesign

**Date:** 2026-11-24  
**Status:** Approved in conversation (Approach A — full homepage + global theme)  
**Goal:** Replace the generic “AI template” look with the poster’s professional brand: forest green, bright yellow, bold Montserrat headlines, script tagline, clean white space.

## Context

Current site uses Inter + Libre Baskerville, purple/cyan/lime rainbow accents, pill CTAs, floating badges, and multi-shadow cards. The shared Nasra poster defines the real brand: deep green, yellow highlights, heavy sans display type, yellow brushstroke under “THINKING”, soft-fade student photo, wave into a deep-green footer, and yellow script tagline.

## Scope

**In scope**
- Global theme tokens (colors, fonts, component classes)
- Header + footer restyle
- Full homepage redesign (poster hero + cleaned sections)
- Light class cleanup on About, Contact, 404 so leftover rainbow tokens don’t remain

**Out of scope (this pass)**
- New pages, CMS, or content rewrites beyond hero/motto messaging
- Building Academics/Admissions route pages that are linked but not present
- Replacing photography (reuse existing assets; hero may reuse student/campus photos with fade treatment)

## Design System

### Colors

| Token | Hex | Use |
|-------|-----|-----|
| `primary` / `primary.DEFAULT` | `#004D26` | Headings, footer, primary CTAs, active nav |
| `primary.dark` | `#00331A` | Hover / deeper emphasis |
| `primary.light` | `#0A6B3A` | Soft accents |
| `accent` / `accent.DEFAULT` | `#FFCC00` | Brushstroke, underlines, script on green, sparks |
| `accent.dark` | `#E6B800` | Accent hover |
| Surface | `#FFFFFF` / `#FAFAF7` | Page background / soft bands |
| Text | `#111111` | Body |
| Muted | `#5C5C5C` | Secondary text |

**Remove from palette / stop using:** purple, cyan, plum, lime-as-primary, Inter, Libre Baskerville, Kaushan Script as default accent.

### Typography

| Role | Font | Notes |
|------|------|--------|
| Display / headings | Montserrat ExtraBold–Black | Often uppercase on hero lines |
| Body / UI | Source Sans 3 | 400–600; replace Inter |
| Script accent | Caveat | Tagline only: *Rooted in Values, Ready for the Future* |

### Components

- **Buttons:** solid green, modest radius (`rounded-md` / `rounded-lg`), not pill-default; white outline secondary on green bands
- **Nav active:** green text + yellow underline hairline
- **Eyebrow:** optional yellow spark marks + uppercase green label (no gradient bars)
- **Brushstroke:** yellow SVG/CSS highlight behind hero word “THINKING”
- **Wave:** SVG divider into deep-green footer / closing CTA
- **Cards:** only for clickable pathway tiles; single green top rule; no rainbow bars or multi-shadow stacks

## Homepage Structure

### 1. Hero (first viewport)

- Full-bleed white composition
- Left: logo presence in header + headline stack
- Right: student/campus photo with soft left fade into white (no inset rounded card)
- Copy stack (uppercase heavy Montserrat):
  - `REAL EDUCATION` (green)
  - `BEGINS WITH` (black)
  - `A CHILD'S` (black) + yellow spark marks
  - `THINKING` on yellow brushstroke
- One short supporting sentence
- CTA group: primary “Explore Admissions” + secondary outline link
- **No** stats, value chips, floating badges, or schedule snippets in the hero
- Motion: staggered headline lines; brushstroke reveal; soft photo fade-in

### 2. About / Legacy

- Photo + short ETNS story
- Green accent bar; no purple frames or floating “11,000+” sticker cards (stat can live in numbers band instead)

### 3. Numbers band

- Deep green full-width strip: 5 campuses · PK–12 · 1949 · 500,000+ alumni
- Yellow icon/number accents only

### 4. Academic pathways

- Four stages (Pre-Primary → Higher Secondary) as clean linked tiles
- Green top rule; consistent treatment; photos retained

### 5. Motto

- Soft white/off-white panel: motto **Tolerance** with yellow underline
- Drop purple gradient banner

### 6. Campus life

- Short copy + horizontal/simple photo strip (no tilted postcard collage)

### 7. Alumni voices

- One quote at a time on white/soft surface
- Green controls; yellow active indicator

### 8. Founder

- Keep founder photo + history + guiding quote; restyle to new type/colors

### 9. Closing CTA

- Deep green block with wave from content above
- Yellow Caveat tagline: *Rooted in Values, Ready for the Future*
- Admissions CTA

## Header & Footer

### Header

- White sticky bar; thin green bottom edge (optional yellow hairline)
- Crest + “Nasra School” Montserrat bold green
- Nav hover/active: green + yellow underline
- Solid green Admissions CTA
- Mobile drawer: same language; remove lime accent borders

### Footer

- Deep forest green (poster-like)
- Wave SVG into footer
- Logo, blurb, quick links, address, contact
- Social icons on green
- Yellow script tagline + white `nasraschool.edu.pk` + copyright

## Implementation Notes

Primary files:
- `public/assets/js/tailwind-config.js` — tokens
- `app/views/layouts/main.php` — font links, theme-color
- `app/views/partials/styles.php` — component classes
- `app/views/partials/header.php`, `footer.php`
- `app/views/pages/home.php` — full rewrite of structure/classes
- Light pass: `about.php`, `contact.php`, `404.php`, `public/assets/css/app.css`, `app.js` if hardcoded old colors

Keep existing routing, PHP helpers, Docker setup, and content facts (1949, campuses, alumni) intact.

## Success Criteria

- First viewport could not pass for a generic school template after removing the logo — brand green/yellow and poster headline are unmistakable
- No purple/cyan/lime rainbow accents remain on home, header, footer
- Inter / Libre Baskerville / Kaushan no longer load as primary stack
- Site still works on mobile and at `http://localhost:8080/`
- About/Contact remain readable under the new theme
