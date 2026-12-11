# Blog CMS — design

**Date:** 2026-12-11  
**Status:** Approved for planning  
**Public routes:** `/blog`, `/blog/{slug}`  
**Admin routes:** `/admin/blog`, `/admin/blog/create`, `/admin/blog/{id}/edit`

## Goal

Ship a production-grade Nasra School blog: public listing and detail pages, plus admin create/edit/publish with rich text and required cover images. Content lives in MySQL and follows existing Auth, CSRF, PDO, and admin UI patterns.

## Decisions (locked)

| Topic | Choice |
|--------|--------|
| Approach | **1** — MySQL blog CMS + dedicated admin editor pages |
| Body editor | Rich text (TinyMCE CDN) — headings, bold/italic, lists, links, blockquotes, inline images |
| Publishing | Draft → Publish / Unpublish (no scheduling in v1) |
| Cover image | Required upload (JPEG/PNG/WebP, max 2MB) |
| Categories | Fixed list in PHP helper |
| Public nav | Top-level **Blog** → `/blog` |
| Admin UI | DataTables list + full-page create/edit (not modal) |

## Schema

Migration: `database/migrations/003_blog_posts.sql`

```sql
CREATE TABLE blog_posts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL,
  excerpt VARCHAR(500) NOT NULL,
  body_html MEDIUMTEXT NOT NULL,
  cover_path VARCHAR(255) NOT NULL,
  category VARCHAR(40) NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  published_at TIMESTAMP NULL DEFAULT NULL,
  author_name VARCHAR(120) NOT NULL DEFAULT 'Nasra School',
  meta_description VARCHAR(300) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY blog_posts_slug_unique (slug),
  KEY blog_posts_status_published_at_index (status, published_at),
  KEY blog_posts_category_index (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Fixed categories (`app/data/blog.php`)

| ID | Label |
|----|--------|
| `news` | News |
| `events` | Events |
| `campus-life` | Campus Life |
| `academics` | Academics |
| `announcements` | Announcements |

## Architecture

### New / updated pieces

- `database/migrations/003_blog_posts.sql` — schema
- `app/data/blog.php` — categories, slugify, HTML sanitize allowlist, query helpers, `blog_store_cover_upload()`
- Public views: `app/views/pages/blog.php`, `app/views/pages/blog-show.php`
- Admin views: `app/views/admin/blog/index.php` + shared `app/views/admin/blog/form.php` used by create/edit routes
- Assets: blog section CSS in `public/assets/css/app.css`; admin blog JS in `public/assets/js/admin.js`
- Wire routes in `app/routes.php`; sidebar + header nav; sitemap includes published posts
- `.gitignore` — ignore uploaded files under `public/uploads/blog/*` except `.gitkeep`

### Cover storage

- Path pattern: `uploads/blog/{uniqid}.{ext}` under `public/`
- On replace/delete: remove previous file when safe
- Public URL via existing `asset()` / `base_url()` helpers as appropriate

### Publishing rules

- **Save draft:** `status = draft`; `published_at` unchanged (null until first publish)
- **Publish:** `status = published`; set `published_at = NOW()` if currently null
- **Unpublish:** `status = draft`; keep `published_at` for history
- Public routes and sitemap: `status = published` only
- Unknown or draft slug → 404

### Rich text

- TinyMCE (CDN) in admin form
- Persist sanitized HTML in `body_html`
- Allow: `p`, `br`, `h2`–`h4`, `strong`, `em`, `ul`, `ol`, `li`, `a[href]`, `blockquote`, `img[src|alt|width|height]`, `figure`, `figcaption`
- Strip scripts, event handlers, `javascript:` URLs, and unknown tags/attrs on save
- Public detail renders sanitized HTML inside a constrained `.blog-prose` stylesheet

## Admin module

| Method | Path | Action |
|--------|------|--------|
| GET | `/admin/blog` | List (DataTables) + filters |
| GET | `/admin/blog/create` | Create form |
| GET | `/admin/blog/{id}/edit` | Edit form |
| POST | `/admin/blog/save` | Create/update (draft or publish via action field) |
| POST | `/admin/blog/{id}/unpublish` | Set draft |
| POST | `/admin/blog/{id}/delete` | Delete post + cover file |

- Sidebar: **Blog** → `/admin/blog`
- List columns: cover thumb, title, category, status badge, published date, actions
- Filters: status, category
- Form fields: title, slug (auto from title, editable), excerpt, category (Select2), author name, meta description, cover (required; multipart on save with client preview), body (TinyMCE)
- Create requires a cover file; edit may keep existing cover or replace with a new upload
- Actions: Save draft, Publish, Unpublish (edit only when published), Delete
- CSRF on all mutating POSTs; Auth required
- Brand copy: **Nasra School** only (never ETNS)

## Public pages

### Listing `/blog`

- Brand-led first viewport: **Nasra School** signal + one headline + one short supporting line (no stats/cards in hero)
- Below fold: category filter chips + card grid (cover, category, date, title, excerpt, Read more)
- Empty state when no published posts
- Optional `?category=` filter (must match fixed IDs)

### Detail `/blog/{slug}`

- Full-bleed cover, title, meta row (date / category / author)
- Prose body
- Related posts strip (same category, published, exclude current, limit 3)
- Dynamic `<title>` and meta description (`meta_description` or excerpt)

### SEO

- Sitemap: static pages plus all published blog posts (`lastmod` from `updated_at`)
- Header nav: top-level **Blog**
- Footer: add Blog alongside other primary destinations if a comparable link row exists

## Security

- `Auth::requireAdmin()` on all `/admin/blog/*`
- CSRF verify on all state-changing POSTs
- Prepared statements only
- Upload: extension + MIME allowlist (`jpg`/`jpeg`/`png`/`webp`), 2MB cap, random filename, no PHP execution in uploads dir (`.htaccess` deny scripts if needed)
- HTML allowlist sanitization before store and safe assumptions on render
- Slug uniqueness enforced; on collision append `-2`, `-3`, … until unique (unless the colliding row is the post being edited)

## Out of scope (v1)

- Comments
- Multi-author accounts / RBAC
- Scheduled publish
- Free-form tags
- RSS feed
- Inline image library / media browser beyond TinyMCE image insert URL/upload minimal path
- Soft deletes

## Success criteria

- Admin can create drafts, publish, unpublish, edit, and delete posts with required cover + rich body
- `/blog` and `/blog/{slug}` match Nasra School brand and read as premium editorial pages on desktop and mobile
- Drafts never appear on public routes or sitemap
- Cover upload validates type/size; unsafe HTML is stripped on save
- Matches existing admin auth/CSRF/DataTables/Select2 patterns
