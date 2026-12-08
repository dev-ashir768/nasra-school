# Admin Panel Form Submissions Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** MySQL-backed admin panel that stores Contact and Careers submissions, with login, dashboard, DataTables + Select2 lists, status/delete/CSV, and empty Alumni/Giving stubs — brand-matched to Nasra School.

**Architecture:** Extend the existing plain PHP Router app with a PDO `Database` singleton, session `Auth`, `/admin/*` routes, and an admin layout (sidebar). Public form POSTs INSERT into MySQL. Docker Compose adds `mysql:8`; schema lives in one SQL migration.

**Tech Stack:** PHP 8.2, PDO/MySQL 8, jQuery, Select2, DataTables (CDN), Tailwind CDN, Docker Compose.

## Global Constraints

- Brand copy: always **Nasra School** (never ETNS) in UI.
- Admin login: `admin@nasraschool.edu.pk` / `Admin@2$$6` (bcrypt only).
- Status enum: `new` | `read` | `replied`.
- CSRF on every state-changing POST; prepared statements only.
- Reuse brand tokens from `public/assets/js/tailwind-config.js` (`primary` `#004D26`, accent `#FFCC00`).
- No Laravel/Composer frameworks; no soft deletes; no email sending in v1.
- Spec: `docs/superpowers/specs/2026-12-08-admin-panel-forms-design.md`

## File Structure

| Path | Responsibility |
|------|----------------|
| `docker-compose.yml` | `web` + `mysql` services, healthcheck, volume |
| `Dockerfile` | Enable `pdo_mysql` |
| `app/config/config.php` | `db` connection settings |
| `app/core/Database.php` | PDO singleton |
| `app/core/Auth.php` | login / logout / requireAdmin / currentAdmin |
| `app/core/helpers.php` | Extend `view()` to resolve `admin/*` views |
| `database/migrations/001_admin_forms.sql` | Schema + seed admin |
| `app/routes.php` | Public form persistence + all `/admin` routes |
| `app/views/layouts/admin.php` | Admin shell (sidebar, CDN libs) |
| `app/views/layouts/admin-auth.php` | Login-only layout (no sidebar) |
| `app/views/admin/login.php` | Login form |
| `app/views/admin/dashboard.php` | Stats + recent rows |
| `app/views/admin/contacts/index.php` | Contacts DataTable |
| `app/views/admin/careers/index.php` | Careers DataTable |
| `app/views/admin/coming-soon.php` | Alumni / Giving empty state |
| `app/views/partials/admin-sidebar.php` | Nav links |
| `public/assets/css/admin.css` | Admin layout chrome |
| `public/assets/js/admin.js` | DataTables, Select2, modal, AJAX actions |
| `README.md` | Docker MySQL + migrate + admin URL notes |

---

### Task 1: Docker MySQL, config, Database, migration

**Files:**
- Modify: `docker-compose.yml`
- Modify: `Dockerfile`
- Modify: `app/config/config.php`
- Create: `app/core/Database.php`
- Create: `database/migrations/001_admin_forms.sql`
- Modify: `README.md` (Setup / Docker DB section)

**Interfaces:**
- Consumes: existing `config()` helper
- Produces: `Database::pdo(): PDO`; config keys `db.host`, `db.port`, `db.name`, `db.user`, `db.pass`, `db.charset`

- [ ] **Step 1: Update Dockerfile to install pdo_mysql**

Replace `Dockerfile` contents with:

```dockerfile
FROM php:8.2-apache

RUN a2enmod rewrite headers expires deflate \
    && docker-php-ext-install pdo pdo_mysql \
    && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html

RUN mkdir -p storage/logs \
    && chown -R www-data:www-data storage \
    && chmod -R 775 storage

EXPOSE 80
```

- [ ] **Step 2: Add MySQL service to docker-compose.yml**

Replace `docker-compose.yml` with:

```yaml
services:
  web:
    build: .
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
    environment:
      - APACHE_DOCUMENT_ROOT=/var/www/html/public
      - DB_HOST=mysql
      - DB_PORT=3306
      - DB_NAME=nasraschool
      - DB_USER=nasra
      - DB_PASS=nasra_secret
    depends_on:
      mysql:
        condition: service_healthy

  mysql:
    image: mysql:8.0
    ports:
      - "3307:3306"
    environment:
      MYSQL_DATABASE: nasraschool
      MYSQL_USER: nasra
      MYSQL_PASSWORD: nasra_secret
      MYSQL_ROOT_PASSWORD: root_secret
    volumes:
      - nasra_mysql_data:/var/lib/mysql
      - ./database/migrations:/docker-entrypoint-initdb.d:ro
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "127.0.0.1", "-uroot", "-proot_secret"]
      interval: 5s
      timeout: 5s
      retries: 20

volumes:
  nasra_mysql_data:
```

- [ ] **Step 3: Generate bcrypt hash for the seed password**

Run (PowerShell-safe):

```powershell
php -r "echo password_hash('Admin@2`$`$6', PASSWORD_BCRYPT), PHP_EOL;"
```

Expected: one line starting with `$2y$`. Copy the full hash for Step 4.

- [ ] **Step 4: Write migration SQL**

Create `database/migrations/001_admin_forms.sql`. Substitute `YOUR_BCRYPT_HASH` with the hash from Step 3:

```sql
SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS admins (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY admins_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_submissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  campus VARCHAR(120) NOT NULL DEFAULT 'General / Head Office',
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY contact_submissions_status_index (status),
  KEY contact_submissions_created_at_index (created_at),
  KEY contact_submissions_email_index (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS career_applications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  city VARCHAR(80) NOT NULL,
  position VARCHAR(120) NOT NULL,
  campus VARCHAR(120) NOT NULL,
  proficiency VARCHAR(80) NOT NULL,
  experience VARCHAR(40) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY career_applications_status_index (status),
  KEY career_applications_created_at_index (created_at),
  KEY career_applications_email_index (email),
  KEY career_applications_position_index (position),
  KEY career_applications_campus_index (campus)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS alumni_interests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  graduation_year VARCHAR(10) NULL,
  campus VARCHAR(120) NULL,
  message TEXT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY alumni_interests_status_index (status),
  KEY alumni_interests_created_at_index (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS giving_inquiries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  interest_type VARCHAR(120) NULL,
  message TEXT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY giving_inquiries_status_index (status),
  KEY giving_inquiries_created_at_index (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admins (name, email, password)
VALUES ('Nasra School Admin', 'admin@nasraschool.edu.pk', 'YOUR_BCRYPT_HASH')
ON DUPLICATE KEY UPDATE email = email;
```

- [ ] **Step 5: Add db config**

In `app/config/config.php`, before the closing `];`, add:

```php
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'port'    => getenv('DB_PORT') ?: '3307',
        'name'    => getenv('DB_NAME') ?: 'nasraschool',
        'user'    => getenv('DB_USER') ?: 'nasra',
        'pass'    => getenv('DB_PASS') ?: 'nasra_secret',
        'charset' => 'utf8mb4',
    ],
```

Note: host default `127.0.0.1` + port `3307` for host-machine PHP against Docker MySQL; inside Compose, env sets host `mysql` and port `3306`.

- [ ] **Step 6: Create Database.php**

Create `app/core/Database.php`:

```php
<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = (string) config('db.host');
        $port = (string) config('db.port');
        $name = (string) config('db.name');
        $user = (string) config('db.user');
        $pass = (string) config('db.pass');
        $charset = (string) config('db.charset', 'utf8mb4');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        self::$pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        return self::$pdo;
    }
}
```

- [ ] **Step 7: Document in README**

Append under Setup in `README.md`:

```markdown
## Admin panel (Docker MySQL)

1. `docker compose up -d --build`
2. First boot runs `database/migrations/*.sql` into MySQL.
3. Site: http://localhost:8080 — Admin: http://localhost:8080/admin/login
4. Login: `admin@nasraschool.edu.pk` / `Admin@2$$6`
5. MySQL from host: `127.0.0.1:3307` user `nasra` / `nasra_secret` db `nasraschool`

If you wipe the volume (`docker compose down -v`), migrations re-run on next up.
```

- [ ] **Step 8: Verify**

Run:

```powershell
docker compose up -d --build
docker compose exec mysql mysql -unasra -pnasra_secret nasraschool -e "SHOW TABLES; SELECT email FROM admins;"
```

Expected: tables `admins`, `contact_submissions`, `career_applications`, `alumni_interests`, `giving_inquiries`; one admin email row.

- [ ] **Step 9: Commit**

```powershell
git add Dockerfile docker-compose.yml app/config/config.php app/core/Database.php database/migrations/001_admin_forms.sql README.md
git commit -m "feat: add MySQL docker service, PDO layer, and admin forms migration"
```

---

### Task 2: Auth + login/logout + view resolver

**Files:**
- Create: `app/core/Auth.php`
- Modify: `app/core/helpers.php` (`view()` resolution)
- Create: `app/views/layouts/admin-auth.php`
- Create: `app/views/admin/login.php`
- Modify: `app/routes.php` (login/logout routes only)

**Interfaces:**
- Consumes: `Database::pdo()`, `csrf_*`, `redirect`, `view`, `e`, `base_url`
- Produces:
  - `Auth::attempt(string $email, string $password): bool`
  - `Auth::logout(): void`
  - `Auth::check(): bool`
  - `Auth::user(): ?array` (`id`, `name`, `email`)
  - `Auth::requireAdmin(): void` (redirects to `/admin/login` if guest)
  - `view('admin/login', [...], 'admin-auth')` resolves `app/views/admin/login.php`

- [ ] **Step 1: Extend view() to resolve admin paths**

In `app/core/helpers.php`, replace the `view()` function with:

```php
function view(string $view, array $data = [], string $layout = 'main'): void
{
    $candidates = [
        VIEW_PATH . '/pages/' . $view . '.php',
        VIEW_PATH . '/' . $view . '.php',
    ];

    $viewFile = null;
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $viewFile = $candidate;
            break;
        }
    }

    if ($viewFile === null) {
        throw new RuntimeException("View not found: {$view}");
    }

    extract($data, EXTR_SKIP);

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    require VIEW_PATH . '/layouts/' . $layout . '.php';
}
```

- [ ] **Step 2: Create Auth.php**

Create `app/core/Auth.php`:

```php
<?php

class Auth
{
    private const SESSION_KEY = 'admin_user';

    public static function attempt(string $email, string $password): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, name, email, password FROM admins WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = [
            'id'    => (int) $row['id'],
            'name'  => $row['name'],
            'email' => $row['email'],
        ];

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]['id']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION[self::SESSION_KEY] : null;
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            redirect('admin/login');
        }
    }
}
```

- [ ] **Step 3: Create admin-auth layout**

Create `app/views/layouts/admin-auth.php` — minimal HTML shell with Tailwind config, fonts, Font Awesome, jQuery, Select2, brand favicon, `$content` in a centered full-height surface. No public header/footer. Include `asset('css/app.css')` and later `admin.css` if present. Title: `<?= e(($title ?? 'Admin') . ' | Nasra School') ?>`.

Key structure:

```php
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($title ?? 'Admin') . ' | Nasra School') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="<?= e(asset('js/tailwind-config.js')) ?>"></script>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
  <?php partial('styles'); ?>
</head>
<body class="min-h-screen bg-surface-soft font-sans text-ink antialiased">
  <?= $content ?>
</body>
</html>
```

(Add the same Google fonts / FA links used in `main.php` for consistency.)

- [ ] **Step 4: Create login view**

Create `app/views/admin/login.php` with logo, heading “Nasra School Admin”, email + password fields (`form-input`), CSRF, POST to `admin/login`, show `$error` if set. Use `.btn.btn-primary`.

- [ ] **Step 5: Create empty admin.css stub**

Create `public/assets/css/admin.css` with:

```css
/* Admin panel chrome — expanded in later tasks */
.admin-login-card {
  box-shadow: 0 12px 40px rgba(0, 77, 38, 0.08);
}
```

- [ ] **Step 6: Wire login/logout routes**

Append to `app/routes.php`:

```php
$router->get('/admin/login', function () {
    if (Auth::check()) {
        redirect('admin');
    }
    view('admin/login', ['title' => 'Admin Login'], 'admin-auth');
});

$router->post('/admin/login', function () {
    if (!csrf_verify()) {
        view('admin/login', [
            'title' => 'Admin Login',
            'error' => 'Invalid session, please reload the page.',
        ], 'admin-auth');
        return;
    }

    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '' || !Auth::attempt($email, $password)) {
        view('admin/login', [
            'title' => 'Admin Login',
            'error' => 'Invalid email or password.',
            'email' => $email,
        ], 'admin-auth');
        return;
    }

    redirect('admin');
});

$router->post('/admin/logout', function () {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        redirect('admin');
    }
    Auth::logout();
    redirect('admin/login');
});
```

- [ ] **Step 7: Verify login**

1. Open http://localhost:8080/admin/login  
2. Wrong password → error message  
3. `admin@nasraschool.edu.pk` / `Admin@2$$6` → redirects to `/admin` (404 until Task 4 — that is OK; confirm `$_SESSION` has admin via temporary debug OR confirm redirect Location header)

Run:

```powershell
curl -i -c cookies.txt -b cookies.txt http://localhost:8080/admin/login
```

Expected: 200 and login form HTML.

- [ ] **Step 8: Commit**

```powershell
git add app/core/Auth.php app/core/helpers.php app/views/layouts/admin-auth.php app/views/admin/login.php public/assets/css/admin.css app/routes.php
git commit -m "feat: add admin auth login and logout"
```

---

### Task 3: Persist Contact and Careers submissions

**Files:**
- Modify: `app/routes.php` (`POST /contact`, `POST /careers`)

**Interfaces:**
- Consumes: `Database::pdo()`, existing validation
- Produces: rows in `contact_submissions` and `career_applications` with `status='new'` and `ip_address`

- [ ] **Step 1: Update POST /contact handler**

Replace the contact POST body after validation so it inserts instead of TODO. Keep existing validation. Include phone/campus. Example insert:

```php
    $campus = $campus !== '' ? $campus : 'General / Head Office';
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    try {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO contact_submissions (name, email, phone, campus, message, ip_address)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $name,
            $email,
            $phone !== '' ? $phone : null,
            $campus,
            $message,
            $ip,
        ]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        json_response(['ok' => false, 'message' => 'Unable to save your message. Please try again.'], 500);
    }

    json_response(['ok' => true, 'message' => 'Thank you! We will get back to you soon.']);
```

- [ ] **Step 2: Update POST /careers handler**

Read `city` from POST (already on the form). After validation, insert:

```php
    $city = trim($_POST['city'] ?? '');
    if ($city === '') {
        json_response(['ok' => false, 'message' => 'Please complete all required fields with a valid email.'], 422);
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    try {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO career_applications
             (full_name, email, phone, city, position, campus, proficiency, experience, message, ip_address)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $fullName, $email, $phone, $city, $position, $campus,
            $proficiency, $experience, $message, $ip,
        ]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        json_response(['ok' => false, 'message' => 'Unable to save your application. Please try again.'], 500);
    }

    json_response([
        'ok'      => true,
        'message' => 'Application received. Please email your completed employment form and CV to careers@nasraschool.edu.pk to finish Step 2.',
    ]);
```

Ensure `$city` is included in the earlier required-fields check (add to the `if` condition).

- [ ] **Step 3: Verify inserts**

Submit Contact and Careers via the site UI (or curl with CSRF from a session). Then:

```powershell
docker compose exec mysql mysql -unasra -pnasra_secret nasraschool -e "SELECT id,name,email,status FROM contact_submissions; SELECT id,full_name,email,city,status FROM career_applications;"
```

Expected: at least one row each with `status=new`.

- [ ] **Step 4: Commit**

```powershell
git add app/routes.php
git commit -m "feat: persist contact and careers form submissions to MySQL"
```

---

### Task 4: Admin layout, sidebar, dashboard

**Files:**
- Create: `app/views/layouts/admin.php`
- Create: `app/views/partials/admin-sidebar.php`
- Create: `app/views/admin/dashboard.php`
- Modify: `public/assets/css/admin.css`
- Modify: `app/routes.php` (`GET /admin`)

**Interfaces:**
- Consumes: `Auth::requireAdmin()`, `Auth::user()`, `Database::pdo()`
- Produces: dashboard with four counts + recent 5 contacts + recent 5 careers

- [ ] **Step 1: Build admin layout**

Create `app/views/layouts/admin.php`:
- Head: Tailwind CDN + `tailwind-config.js`, fonts, FA, jQuery, Select2, DataTables CSS/JS (CDN 1.13.x), `app.css`, `admin.css`, `partial('styles')`, `admin.js` defer
- Body: sidebar + main column with top bar (page title + logged-in name + logout form with CSRF)
- Echo `$content`

DataTables CDN (jsDelivr):
- CSS: `https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css`
- JS: `https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js`

- [ ] **Step 2: Sidebar partial**

Create `app/views/partials/admin-sidebar.php` with links:
- Dashboard → `admin`
- Contacts → `admin/contacts`
- Careers → `admin/careers`
- Alumni → `admin/alumni` (label only / available)
- Giving → `admin/giving`

Highlight active via `is_active('admin')` etc. Brand mark: “Nasra School” + “Admin”.

- [ ] **Step 3: Dashboard view + route**

Create `app/views/admin/dashboard.php` with four stat tiles and two “Recent” tables (plain HTML tables with class `admin-table`, DataTables optional here).

Route:

```php
$router->get('/admin', function () {
    Auth::requireAdmin();
    $pdo = Database::pdo();

    $stats = [
        'contacts_new'   => (int) $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'")->fetchColumn(),
        'contacts_total' => (int) $pdo->query('SELECT COUNT(*) FROM contact_submissions')->fetchColumn(),
        'careers_new'    => (int) $pdo->query("SELECT COUNT(*) FROM career_applications WHERE status = 'new'")->fetchColumn(),
        'careers_total'  => (int) $pdo->query('SELECT COUNT(*) FROM career_applications')->fetchColumn(),
    ];

    $recentContacts = $pdo->query(
        'SELECT id, name, email, campus, status, created_at FROM contact_submissions ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    $recentCareers = $pdo->query(
        'SELECT id, full_name, email, position, status, created_at FROM career_applications ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    view('admin/dashboard', [
        'title'          => 'Dashboard',
        'stats'          => $stats,
        'recentContacts' => $recentContacts,
        'recentCareers'  => $recentCareers,
        'admin'          => Auth::user(),
    ], 'admin');
});
```

- [ ] **Step 4: Expand admin.css**

Add sidebar width, sticky top bar, stat tile, table, badge (`.badge-new`, `.badge-read`, `.badge-replied`), responsive collapse (`.admin-shell`, `.admin-sidebar`, `.admin-main`).

- [ ] **Step 5: Verify**

Login → http://localhost:8080/admin shows stats matching DB counts and recent rows.

- [ ] **Step 6: Commit**

```powershell
git add app/views/layouts/admin.php app/views/partials/admin-sidebar.php app/views/admin/dashboard.php public/assets/css/admin.css app/routes.php
git commit -m "feat: add admin dashboard layout and stats"
```

---

### Task 5: Contacts list, detail, status, delete, CSV

**Files:**
- Create: `app/views/admin/contacts/index.php`
- Modify: `public/assets/js/admin.js`
- Modify: `app/routes.php` (contacts routes)
- Modify: `public/assets/css/admin.css` (modal) if needed

**Interfaces:**
- Consumes: `Auth::requireAdmin()`, CSRF, PDO
- Produces: contacts management UI + JSON detail endpoint

- [ ] **Step 1: Contacts index route (server-rendered rows)**

```php
$router->get('/admin/contacts', function () {
    Auth::requireAdmin();
    $status = trim($_GET['status'] ?? '');
    $campus = trim($_GET['campus'] ?? '');

    $sql = 'SELECT id, name, email, phone, campus, message, status, created_at FROM contact_submissions WHERE 1=1';
    $params = [];
    if (in_array($status, ['new', 'read', 'replied'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($campus !== '') {
        $sql .= ' AND campus = ?';
        $params[] = $campus;
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $campuses = Database::pdo()->query(
        'SELECT DISTINCT campus FROM contact_submissions ORDER BY campus'
    )->fetchAll(PDO::FETCH_COLUMN);

    view('admin/contacts/index', [
        'title'    => 'Contacts',
        'rows'     => $rows,
        'campuses' => $campuses,
        'filters'  => ['status' => $status, 'campus' => $campus],
        'admin'    => Auth::user(),
    ], 'admin');
});
```

- [ ] **Step 2: Contacts view**

Create `app/views/admin/contacts/index.php`:
- Select2 filters: status, campus (class `js-select2`), Apply + Export link
- Table `#contacts-table` with columns: Date, Name, Email, Campus, Status badge, Actions
- Actions: View (data-id), status Select2 per row or in modal, Delete button
- Hidden CSRF input `#admin-csrf` for JS
- Empty modal container `#submission-modal`

Export link: `base_url('admin/contacts/export?' . http_build_query($filters))`

- [ ] **Step 3: Detail / status / delete / export routes**

```php
$router->get('/admin/contacts/export', function () {
    Auth::requireAdmin();
    // same filters as list; stream CSV headers + rows; exit
});

$router->get('/admin/contacts/{id}', function ($id) {
    Auth::requireAdmin();
    $stmt = Database::pdo()->prepare('SELECT * FROM contact_submissions WHERE id = ?');
    $stmt->execute([(int) $id]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(['ok' => false, 'message' => 'Not found'], 404);
    }
    json_response(['ok' => true, 'data' => $row]);
});

$router->post('/admin/contacts/{id}/status', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $status = trim($_POST['status'] ?? '');
    if (!in_array($status, ['new', 'read', 'replied'], true)) {
        json_response(['ok' => false, 'message' => 'Invalid status'], 422);
    }
    $stmt = Database::pdo()->prepare('UPDATE contact_submissions SET status = ? WHERE id = ?');
    $stmt->execute([$status, (int) $id]);
    json_response(['ok' => true, 'message' => 'Status updated']);
});

$router->post('/admin/contacts/{id}/delete', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $stmt = Database::pdo()->prepare('DELETE FROM contact_submissions WHERE id = ?');
    $stmt->execute([(int) $id]);
    json_response(['ok' => true, 'message' => 'Deleted']);
});
```

CSV export must set:

```php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="contact-submissions.csv"');
```

Columns: id, name, email, phone, campus, message, status, ip_address, created_at.

**Route order note:** Register `/admin/contacts/export` BEFORE `/admin/contacts/{id}` so `export` is not captured as an id.

- [ ] **Step 4: admin.js contacts behavior**

Create/update `public/assets/js/admin.js`:
- Init DataTables on `#contacts-table` (pageLength 25, order by date desc)
- Init Select2 on `.js-select2`
- View click → GET JSON → fill modal → open
- Status change → POST with `_csrf` → reload or update badge
- Delete → confirm → POST → row remove / reload

Use `base_url` from a `data-base-url` attribute on `<body>` set in admin layout: `data-base-url="<?= e(rtrim(base_url(), '/')) ?>"`.

- [ ] **Step 5: Verify**

Open Contacts: table lists DB rows; filter by status; open detail; change status; export CSV downloads; delete removes row.

- [ ] **Step 6: Commit**

```powershell
git add app/views/admin/contacts/index.php public/assets/js/admin.js public/assets/css/admin.css app/routes.php
git commit -m "feat: add admin contacts management with DataTables and CSV export"
```

---

### Task 6: Careers management + Alumni/Giving stubs

**Files:**
- Create: `app/views/admin/careers/index.php`
- Create: `app/views/admin/coming-soon.php`
- Modify: `app/routes.php`
- Modify: `public/assets/js/admin.js` (mirror careers selectors)

**Interfaces:**
- Same patterns as Task 5 for `career_applications`
- Stub pages for alumni/giving

- [ ] **Step 1: Careers list/detail/status/delete/export routes**

Mirror Task 5 against `career_applications`. Filters: `status`, `campus`, `position`. Distinct queries for campus and position filter options. Export filename `career-applications.csv`. Register `export` before `{id}`.

- [ ] **Step 2: Careers index view**

Same UX as contacts; columns: Date, Name, Email, Position, Campus, Status, Actions. Extra Select2 filter for position.

- [ ] **Step 3: Extend admin.js for careers**

Reuse the same modal/AJAX helpers with table id `#careers-table` and endpoints under `/admin/careers/`.

- [ ] **Step 4: Coming soon stubs**

```php
$router->get('/admin/alumni', function () {
    Auth::requireAdmin();
    view('admin/coming-soon', [
        'title'   => 'Alumni Interests',
        'heading' => 'Alumni interests',
        'message' => 'This section is ready in the database and will collect alumni interest forms in a future update.',
        'admin'   => Auth::user(),
    ], 'admin');
});

$router->get('/admin/giving', function () {
    Auth::requireAdmin();
    view('admin/coming-soon', [
        'title'   => 'Giving Inquiries',
        'heading' => 'Giving inquiries',
        'message' => 'This section is ready in the database and will collect giving inquiries in a future update.',
        'admin'   => Auth::user(),
    ], 'admin');
});
```

Create `app/views/admin/coming-soon.php` with heading + message + muted empty illustration (FA icon), no fake cards clutter.

- [ ] **Step 5: End-to-end verify**

Checklist:
- [ ] Login works with seeded credentials
- [ ] Dashboard counts match
- [ ] Contact + Careers public forms insert and show in admin
- [ ] Filters + Select2 + DataTables work on both lists
- [ ] Status update + delete + CSV on both
- [ ] Alumni / Giving show empty state
- [ ] Logged-out `/admin` redirects to login
- [ ] Guest cannot hit `/admin/contacts`

- [ ] **Step 6: Commit**

```powershell
git add app/views/admin/careers/index.php app/views/admin/coming-soon.php public/assets/js/admin.js app/routes.php
git commit -m "feat: add careers admin management and alumni/giving stubs"
```

---

## Spec coverage (self-review)

| Spec item | Task |
|-----------|------|
| Docker MySQL + volume + health | Task 1 |
| Migration + seed admin | Task 1 |
| PDO Database | Task 1 |
| Session auth + bcrypt | Task 2 |
| Persist contact + careers (+ city) | Task 3 |
| Dashboard stats + recent | Task 4 |
| Brand admin UI sidebar | Task 4 |
| DataTables + Select2 lists | Tasks 5–6 |
| Status / delete / CSV | Tasks 5–6 |
| Alumni / Giving stubs | Task 6 |
| CSRF / prepared statements | Tasks 2–6 |

No placeholders left; route order for `export` vs `{id}` called out; password hash generated at implement time (not hardcoded plaintext).
