# Admin Panel — Form Submissions Design

**Date:** 2026-12-08  
**Status:** Approved for planning  
**Stack:** Existing plain PHP + jQuery + Tailwind CDN + MySQL (Docker)

## Goal

Build a professional admin panel that stores and manages all public form submissions in MySQL. Contact and Careers are live first; Alumni and Giving get empty stub tables/nav for later. UI matches Nasra School brand and uses DataTables + Select2 like the public site.

## Scope

### In scope
- Docker Compose MySQL 8 service
- SQL migration file with schema + seeded admin
- Persist Contact and Careers form posts to MySQL
- Session-based admin auth
- Dashboard, list/detail, status updates, delete, CSV export
- Brand-aligned admin UI (sidebar layout)
- Extensible stubs for alumni / giving

### Out of scope
- Multi-admin roles / RBAC
- Email notifications
- File uploads (CV already emailed separately)
- Full CMS / page editing
- Soft deletes

## Approach

Extend the existing PHP app with `/admin` routes (same Router, helpers, config). Add a PDO `Database` class. No new framework.

## Database

### Docker
- Service `mysql:8` with named volume
- Credentials via Compose env (dev defaults documented in README)
- Web container connects with host `mysql`
- `web` depends on `mysql` healthy

### Migration
File: `database/migrations/001_admin_forms.sql`

#### `admins`
| Column | Type | Notes |
|--------|------|--------|
| id | BIGINT UNSIGNED PK AI | |
| name | VARCHAR(120) | |
| email | VARCHAR(190) UNIQUE | |
| password | VARCHAR(255) | bcrypt |
| created_at / updated_at | TIMESTAMP | |

Seed: `admin@nasraschool.edu.pk` / `Admin@2$$6` (bcrypt hash in migration or one-time seed via PHP CLI that writes the hash).

#### `contact_submissions`
| Column | Type | Notes |
|--------|------|--------|
| id | BIGINT UNSIGNED PK AI | |
| name | VARCHAR(120) | |
| email | VARCHAR(190) | |
| phone | VARCHAR(40) NULL | |
| campus | VARCHAR(120) | default General / Head Office |
| message | TEXT | |
| status | ENUM('new','read','replied') | default `new` |
| ip_address | VARCHAR(45) NULL | |
| created_at / updated_at | TIMESTAMP | |

Indexes: `status`, `created_at`, `email`

#### `career_applications`
| Column | Type | Notes |
|--------|------|--------|
| id | BIGINT UNSIGNED PK AI | |
| full_name | VARCHAR(120) | |
| email | VARCHAR(190) | |
| phone | VARCHAR(40) | |
| city | VARCHAR(80) | |
| position | VARCHAR(120) | |
| campus | VARCHAR(120) | |
| proficiency | VARCHAR(80) | |
| experience | VARCHAR(40) | |
| message | TEXT | |
| status | ENUM('new','read','replied') | default `new` |
| ip_address | VARCHAR(45) NULL | |
| created_at / updated_at | TIMESTAMP | |

Indexes: `status`, `created_at`, `email`, `position`, `campus`

#### Stub tables (empty structure)
- `alumni_interests`: name, email, phone, graduation_year, campus, message, status, timestamps
- `giving_inquiries`: name, email, phone, interest_type, message, status, timestamps

## Architecture

### New / updated pieces
- `app/core/Database.php` — PDO singleton
- `app/config/config.php` — `db` connection block
- `app/core/Auth.php` (or helpers) — login, logout, `require_admin()`
- Admin views under `app/views/admin/`
- Admin layout: `app/views/layouts/admin.php`
- Assets: `public/assets/js/admin.js`, `public/assets/css/admin.css`
- Wire `POST /contact` and `POST /careers` to INSERT (keep CSRF + validation; include `city` for careers)

### Admin routes
| Method | Path | Action |
|--------|------|--------|
| GET/POST | `/admin/login` | Login form / authenticate |
| POST | `/admin/logout` | Logout |
| GET | `/admin` | Dashboard |
| GET | `/admin/contacts` | List (DataTables) |
| GET | `/admin/contacts/{id}` | Detail (JSON or HTML fragment) |
| POST | `/admin/contacts/{id}/status` | Update status |
| POST | `/admin/contacts/{id}/delete` | Delete |
| GET | `/admin/contacts/export` | CSV export (respects filters) |
| GET | `/admin/careers` | List |
| GET | `/admin/careers/{id}` | Detail |
| POST | `/admin/careers/{id}/status` | Update status |
| POST | `/admin/careers/{id}/delete` | Delete |
| GET | `/admin/careers/export` | CSV export |
| GET | `/admin/alumni`, `/admin/giving` | Coming-soon empty states |

All `/admin/*` except login require an authenticated session. All POST endpoints verify CSRF.

## UI

### Visual language
Reuse Nasra brand tokens from `tailwind-config.js` (primary `#004D26`, accent `#FFCC00`, Montserrat / Source Sans 3). Reuse `.btn`, `.form-input`, `.form-select` patterns. Do not use the public site header/footer; use a sidebar + top bar shell.

### Screens
1. **Login** — centered card with logo, email, password
2. **Dashboard** — four stats (new/total contacts, new/total careers) + recent five of each
3. **Contacts / Careers lists** — DataTables (search, sort, pagination); Select2 filters for status and campus (careers also position); row actions view / change status / delete; Export CSV
4. **Detail** — modal or slide-over with full fields, status Select2, timestamps
5. **Alumni / Giving** — sidebar entries with empty “Coming soon” state

### Front-end libs (CDN)
jQuery (already), Select2 (already on public), DataTables (+ CSS). Admin-specific init in `admin.js`.

### Responsive
Collapsible sidebar on small screens; horizontal scroll for tables.

## Data flow

```
Public form → CSRF + validate → PDO INSERT → JSON success
Admin login → bcrypt verify → session → dashboard/lists
List page → server-rendered rows OR AJAX DataTables → filters via Select2
Status/delete → CSRF POST → update/delete → refresh
Export → filtered SELECT → CSV download
```

## Error handling & security
- Prepared statements only
- Password bcrypt; never store plaintext
- CSRF on every state-changing request
- Session regeneration on login
- Admin routes redirect guests to `/admin/login`
- Rate-limit login lightly if easy (optional; not required for v1)
- Do not expose raw SQL errors to the browser in production (`debug` false)

## Testing (manual)
- `docker compose up` brings MySQL + web; migration applies
- Login with seeded credentials
- Submit Contact and Careers from public site; rows appear in admin
- Filters, status change, delete, CSV export work
- Logged-out access to `/admin` redirects to login
- Alumni/Giving show empty state

## Success criteria
- All Contact and Careers submissions persist in MySQL
- Admin can manage them with DataTables + Select2 in brand UI
- Migration is reproducible from a clean DB
- Extensible path for future form types without schema redesign
