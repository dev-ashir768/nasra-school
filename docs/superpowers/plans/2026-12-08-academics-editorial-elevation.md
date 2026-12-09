# Academics Editorial + Site Elevation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Give academics pages a sharper editorial look and replace cheap soft green card shadows site-wide with quiet border + tight near-shadow tokens.

**Architecture:** Add elevation CSS tokens in `app.css`, then apply them to academics stage CSS and every decorative card/block that currently uses large soft green floaters. Prefer CSS-only; keep `academic-stage.php` markup unless a glass/float pattern cannot be fixed in CSS.

**Tech Stack:** PHP views, shared `public/assets/css/app.css`, Tailwind CDN utility classes in `styles.php` / partials (minimal touch).

**Spec:** `docs/superpowers/specs/2026-12-08-academics-editorial-elevation-design.md`

## Global Constraints

- Brand name in UI copy remains **Nasra School** (never ETNS).
- Do not rewrite academic content or stage data.
- Do not redesign non-academics layouts beyond elevation/shadow treatment.
- Leave form focus rings, header scrolled shadow, and real overlays interactive.
- Do not commit unless the user explicitly asks (user rule overrides plan commit steps).
- Prefer verifying with `rg`/`grep` + browser spot-check; there is no CSS unit-test suite.

---

## File map

| File | Responsibility |
|---|---|
| `public/assets/css/app.css` | Elevation tokens; academics polish; site-wide shadow replacements |
| `app/views/partials/styles.php` | Only if decorative Tailwind `shadow-*` fights the new system |
| `app/views/partials/academic-stage.php` | Markup change only if CSS cannot remove glass float |
| `app/views/pages/academics.php` | Hub tiles — only if inline classes need border/elevation tweak |

---

### Task 1: Elevation tokens

**Files:**
- Modify: `public/assets/css/app.css` (near top brand comment block, after line ~3, or consolidate into the existing `:root` at ~4619 and the late `:root` at ~5549)

**Interfaces:**
- Produces: CSS custom properties `--border-quiet`, `--elevation-0`, `--elevation-1`, `--elevation-2` available globally

- [ ] **Step 1: Baseline grep (expected: zero token hits)**

Run from repo root:

```bash
rg "elevation-1|border-quiet" public/assets/css/app.css
```

Expected: no matches.

- [ ] **Step 2: Add tokens to a single `:root` block near the top of `app.css`**

Insert after the brand header comment (before Smooth scroll):

```css
:root {
    --border-quiet: 1px solid rgba(0, 51, 26, 0.10);
    --elevation-0: none;
    --elevation-1: 0 1px 2px rgba(0, 0, 0, 0.04);
    --elevation-2: 0 8px 20px -12px rgba(0, 0, 0, 0.18);
    --ease-out: cubic-bezier(.16, 1, .3, 1);
}
```

If `--ease-out` already exists later (`:root { --ease-out: ... }` near end of file), remove that duplicate late block so there is one `:root` source of truth for these tokens. Keep the forms `:root` block (`--form-border`, etc.) as-is — do not merge form tokens into this change unless needed.

- [ ] **Step 3: Verify tokens exist**

```bash
rg "elevation-1|border-quiet|--ease-out" public/assets/css/app.css
```

Expected: token definitions present; `--ease-out` defined once (or still works if forms keep separate `:root`).

- [ ] **Step 4: Commit (only if user asked)**

```bash
git add public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Add quiet elevation tokens for editorial surfaces.

EOF
)"
```

---

### Task 2: Academics stage polish

**Files:**
- Modify: `public/assets/css/app.css` (`.acad-*` block ~4874–5544)
- Modify only if required: `app/views/partials/academic-stage.php`

**Interfaces:**
- Consumes: `--border-quiet`, `--elevation-1`, `--elevation-0`
- Produces: Editorial academics look without glass float / radial AI washes

- [ ] **Step 1: Flatten `.acad-learning` background**

Replace:

```css
.acad-learning {
    background:
        radial-gradient(ellipse at 12% 8%, rgba(255, 204, 0, 0.1), transparent 42%),
        radial-gradient(ellipse at 88% 70%, rgba(0, 77, 38, 0.06), transparent 48%),
        linear-gradient(180deg, #F4F6F2 0%, #EEF2EC 48%, #F7F9F6 100%);
    padding: clamp(3.75rem, 8vw, 5.5rem) 0;
}
```

With:

```css
.acad-learning {
    background: #F4F6F2;
    padding: clamp(3.75rem, 8vw, 5.5rem) 0;
}
```

- [ ] **Step 2: De-glass the learning copy panel (desktop)**

Inside `@media (min-width: 1024px)` for `.acad-learning__spread--media .acad-learning__copy`, replace the glass treatment:

```css
    .acad-learning__spread--media .acad-learning__copy {
        grid-column: 2;
        grid-row: 1;
        align-self: end;
        margin-left: -4.5rem;
        margin-bottom: 1.75rem;
        z-index: 2;
        padding: 1.75rem 1.75rem 1.85rem;
        background: #fff;
        border: var(--border-quiet);
        box-shadow: var(--elevation-1);
    }
```

Remove `backdrop-filter` and the `rgba(255,255,255,0.94)` background.

- [ ] **Step 3: Quiet hero watermark**

On `.acad-hero__watermark`, reduce opacity from `0.045` to `0.028`, or set `display: none` if still noisy after a visual check. Prefer opacity dial-back first.

- [ ] **Step 4: Caption blur**

On `.acad-portrait__caption`, remove `backdrop-filter: blur(6px);` and keep the solid dark bar + left accent:

```css
.acad-portrait__caption {
    margin: 0;
    position: absolute;
    left: 1rem;
    right: 1rem;
    bottom: 1rem;
    max-width: 26rem;
    padding: 0.85rem 1rem;
    background: rgba(0, 33, 18, 0.88);
    color: rgba(255, 255, 255, 0.92);
    font-size: 0.9rem;
    line-height: 1.5;
    border-left: 3px solid #FFCC00;
}
```

- [ ] **Step 5: Confirm pillars/levels/stories stay non-card**

Do not add `box-shadow` or hover lift to `.acad-level`, `.acad-pillar`, `.acad-story`. They should remain rule/list based (`--elevation-0`).

- [ ] **Step 6: Visual verify**

Open locally:

- `/academics/pre-primary`
- `/academics/primary`
- `/academics/secondary`
- `/academics/higher-secondary`

Check: learning block is flat, copy panel is solid (not frosted), no large soft green float, numbered lists still clear.

- [ ] **Step 7: Commit (only if user asked)**

```bash
git add public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Polish academics stage pages toward editorial surfaces.

EOF
)"
```

---

### Task 3: Academics hub elevation

**Files:**
- Modify: `app/views/pages/academics.php` (stage tile links ~45)
- Modify: `public/assets/css/app.css` only if a shared class is cleaner than inline Tailwind

**Interfaces:**
- Consumes: `--border-quiet`, `--elevation-1`

- [ ] **Step 1: Tighten stage tiles**

Current tile:

```php
<a href="<?= base_url($path) ?>" class="group overflow-hidden border border-black/5 bg-surface-soft" ...>
```

Change border to a quieter green-tinted edge and ensure no shadow utility is added. Prefer:

```php
<a href="<?= base_url($path) ?>" class="group overflow-hidden border border-primary/10 bg-white transition hover:border-primary/25" data-animate="fade-up" data-delay="<?= $i * 60 ?>">
```

Keep image + body structure unchanged. Do not add `shadow-*`.

- [ ] **Step 2: AKU point panels**

Keep:

```php
<li class="border border-muted/15 bg-white p-5" ...>
```

Ensure no shadow class is introduced. Optional: `border-primary/10` for consistency with tiles.

- [ ] **Step 3: Visual verify `/academics`**

Tiles and AKU cards should feel flat/editorial, not floating.

- [ ] **Step 4: Commit (only if user asked)**

```bash
git add app/views/pages/academics.php public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Tighten academics hub tiles to quiet borders.

EOF
)"
```

---

### Task 4: Site-wide decorative shadow pass

**Files:**
- Modify: `public/assets/css/app.css` (selectors listed below)

**Interfaces:**
- Consumes: `--border-quiet`, `--elevation-1`, `--elevation-2`
- Produces: Decorative cards use quiet elevation; overlays may use `--elevation-2`

- [ ] **Step 1: Baseline count of soft green floaters**

```bash
rg "box-shadow:\s*0\s+(1[6-9]|2[0-9]|3[0-9])px" public/assets/css/app.css
```

Note matches. After this task, decorative ones should be gone; keep/replace overlays intentionally.

- [ ] **Step 2: Replace decorative card shadows with `var(--elevation-1)` + quiet border**

For each selector, set:

```css
border: var(--border-quiet); /* if a border already exists, keep one border declaration */
box-shadow: var(--elevation-1);
```

Target selectors (current soft floaters):

| Selector | Notes |
|---|---|
| `.legacy-frame__media` | photo frame — elevation-1 |
| `.faculty-cpd__frame` | media frame — elevation-1 |
| `.fac-feature__media-frame` | media frame — elevation-1 |
| `.contact-form-panel` | panel — elevation-1 |
| `.history-legacy__row` | card — elevation-1 |
| `.history-facts__item:hover` | remove lift+shadow (see Step 3) |
| `.sports-pillars__item` | card — elevation-1; remove hover translateY |
| `.sports-block` | card — elevation-1 |
| `.sports-fame__card` | dark card — elevation-1 (border optional if gradient fills edge) |
| `.cal-day-panel` / calendar floating panels (~4185, ~4345) | elevation-1 |
| `.careers-intro__points` | elevation-1 |
| `.careers-steps__item` | elevation-1 |
| `.careers-form` | elevation-1 |
| `.careers-download__panel` | elevation-1 |

Also replace multi-layer soft decorative shadows where they exist on marketing frames (e.g. `.history-founder__frame` soft green layer) with `--elevation-1` or a single quiet near-shadow — do not keep `0 28px 60px -28px rgba(0, 51, 26, …)` style layers on those frames.

- [ ] **Step 3: Kill decorative hover lift + shadow**

`.history-facts__item:hover` currently:

```css
.history-facts__item:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 40px -28px rgba(0, 51, 26, 0.4);
}
```

Replace with border emphasis only:

```css
.history-facts__item:hover {
    border-color: rgba(0, 51, 26, 0.22);
}
```

`.sports-pillars__item:hover { transform: translateY(-4px); }` → remove transform (or replace with `border-color` darken if a border exists).

Scan for similar decorative `translateY` + large shadow pairs in the same page sections and neutralize them the same way.

- [ ] **Step 4: Real UI overlays → `--elevation-2` (not flat)**

These are **not** decorative marketing cards — keep readable depth:

| Selector | Treatment |
|---|---|
| `.select2-dropdown` (or the ~4699 dropdown shadow) | `box-shadow: var(--elevation-2);` |
| `.nasra-toast` | `box-shadow: var(--elevation-2);` |
| Header dropdown in `header.php` (`shadow-lg`) | leave Tailwind dropdown shadow OR map later; do not flatten menus |

Do **not** flatten `#site-header.is-scrolled` or form focus rings.

- [ ] **Step 5: Verify soft green floaters are gone from decorative rules**

```bash
rg "rgba\(0,\s*51,\s*26" public/assets/css/app.css | rg "box-shadow"
```

Manually confirm remaining box-shadow hits are focus rings, header, elevation tokens, or intentional `--elevation-2` overlays — not `0 24px 50px -36px` style floaters on cards.

- [ ] **Step 6: Spot-check pages in browser**

- History, Sports, Careers, Facilities, Faculty, Contact, Activities calendar
- Confirm cards look tight/editorial; dropdowns/toasts still readable

- [ ] **Step 7: Commit (only if user asked)**

```bash
git add public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Replace soft card floaters with quiet elevation tokens.

EOF
)"
```

---

### Task 5: Tailwind partial hygiene + final pass

**Files:**
- Modify if needed: `app/views/partials/styles.php`
- Review: `app/views/partials/header.php` (dropdown `shadow-lg` stays)

**Interfaces:**
- Consumes: elevation language from Task 1

- [ ] **Step 1: Audit decorative Tailwind shadows**

```bash
rg "shadow-(sm|md|lg|xl)" app/views -g "*.php"
```

- Keep: form controls (`shadow-sm` on inputs), header menus (`shadow-lg`), intentional chrome.
- Change only decorative white marketing chips/buttons if they fight the editorial look. Example: `.btn-white` uses `shadow-md` — acceptable for a button; leave unless it looks like a floating card.

- [ ] **Step 2: Final academics + sample non-academics check**

Verify success criteria from the spec:

1. Academics sub-pages read editorial, not SaaS/AI cards.
2. Decorative cards use quiet border + tight near-shadow (or flat).
3. No widespread hover-lift + large green shadow on marketing tiles.
4. Forms, header, overlays still clear.
5. Brand copy unchanged.

- [ ] **Step 3: Commit (only if user asked)**

```bash
git add app/views/partials/styles.php public/assets/css/app.css
git commit -m "$(cat <<'EOF'
Align residual shadows with quiet elevation system.

EOF
)"
```

---

## Plan self-review

| Spec requirement | Task |
|---|---|
| Elevation tokens | Task 1 |
| Academics learning wash / glass / watermark / caption / lists | Task 2 |
| Hub tiles + AKU panels | Task 3 |
| Site-wide decorative floaters + kill hover lift | Task 4 |
| Leave forms/header/overlays; styles.php only if needed | Task 4 Step 4 + Task 5 |
| No content rewrite / no new templates | Global constraints |

No placeholders. Selector list is concrete against current `app.css`.
