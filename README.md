# Nasra School

PHP + HTML + jQuery + Tailwind CSS (CDN) website. No Node / build step needed.

## Structure

```
nasraschool/
├── .htaccess              # Routes all requests into /public
├── app/                   # Not web-accessible (deny-all .htaccess)
│   ├── bootstrap.php      # Constants, config, errors, autoload, session
│   ├── routes.php         # URL → page mapping
│   ├── config/config.php  # App settings
│   ├── core/              # Router, helpers
│   └── views/
│       ├── layouts/       # Page shell (main.php) - loads Tailwind CDN + jQuery
│       ├── partials/      # header, footer, styles (Tailwind @apply components)
│       └── pages/         # One file per page
├── public/                # Web root
│   ├── .htaccess          # Front controller, security headers, caching
│   ├── index.php          # Front controller
│   └── assets/
│       ├── css/app.css            # Plain custom CSS
│       ├── js/tailwind-config.js  # Tailwind theme (colours, fonts)
│       ├── js/app.js              # jQuery code
│       └── images/, fonts/
└── storage/logs/          # PHP error log (not web-accessible)
```

## Setup

1. Put the folder in your web server (XAMPP `htdocs`, Laragon `www`, etc.) with `mod_rewrite` enabled and `AllowOverride All`.
2. Edit `app/config/config.php` (site URL, set `debug` to `false` in production).

Without Apache you can use PHP's built-in server: `php -S localhost:8000 -t public`.

## Admin panel (Docker MySQL)

1. `docker compose up -d --build`
2. First boot runs `database/migrations/*.sql` into MySQL.
3. Site: http://localhost:8080 — Admin: http://localhost:8080/admin/login
4. Login: `admin@nasraschool.edu.pk` / `Admin@2$$6`
5. MySQL from host: `127.0.0.1:3307` user `nasra` / `nasra_secret` db `nasraschool`

If you wipe the volume (`docker compose down -v`), migrations re-run on next up.

## Deploying to Hostinger (cPanel)

No Node.js is needed - plain PHP; Tailwind, jQuery and fonts load from CDNs.

### 1. PHP version
hPanel → **Advanced** → **PHP Configuration** (or MultiPHP) → PHP **8.1+** (8.2 preferred). Enable extension **pdo_mysql**.

### 2. Create / confirm MySQL database
hPanel → **Databases** → **MySQL**. Note database name, user, password. From the website PHP, host is almost always `localhost`.

### 3. Import migration
phpMyAdmin → select your database → **Import** → upload `database/migrations/001_admin_forms.sql` → Go.  
This creates tables and seeds admin `admin@nasraschool.edu.pk` / `Admin@2$$6`.

### 4. Upload files
Zip and upload into `public_html` (or the domain folder):

- `app/`
- `public/`
- `storage/`
- `database/` (optional after import, safe to include)
- root `.htaccess`
- `.env` (create on server from `.env.example` — **do not skip**)

Do **not** upload `.git`, `docs/`, `.superpowers/`, or Docker files.

Root `.htaccess` routes into `/public`. `app/` and `storage/` stay blocked.

### 5. `.env` on the server
Copy `.env.example` → `.env` and set:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://nasraschool.edu.pk
DB_HOST=localhost
DB_PORT=3306
DB_NAME=your_db_name
DB_USER=your_db_user
DB_PASSWORD=your_db_password
```

### 6. HTTPS + permissions
- SSL: hPanel → SSL → enable (AutoSSL / Let's Encrypt).
- Uncomment the **Force HTTPS** lines in `public/.htaccess`.
- `storage/logs` writable (755 or 775).

### 7. Smoke test
1. `https://nasraschool.edu.pk/` loads
2. Submit Contact / Careers once
3. `https://nasraschool.edu.pk/admin/login` → login with seeded credentials
4. Dashboard shows the new rows

### 8. SEO
Submit `https://nasraschool.edu.pk/sitemap.xml` in Google Search Console.

## Styling

- Use Tailwind classes directly in the PHP views.
- Brand colours / fonts: `public/assets/js/tailwind-config.js`
- Reusable classes (`.btn`, `.form-input`, ...): `app/views/partials/styles.php`

## Adding a page

1. Create `app/views/pages/gallery.php`
2. Add a route in `app/routes.php`: `$router->get('/gallery', fn() => view('gallery', ['title' => 'Gallery']));`
3. Add it to `$navLinks` in `app/views/partials/header.php`
