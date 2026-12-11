<?php
/**
 * Global helper functions
 */

/** Read a config value using dot notation, e.g. config('app.name') */
function config(string $key, $default = null)
{
    global $config;
    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape output for HTML */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Whether the current request arrived over HTTPS (direct or via trusted proxy header). */
function request_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
        return $proto === 'https';
    }

    return false;
}

/** Base URL of the site (no trailing slash) */
function base_url(string $path = ''): string
{
    $base = rtrim((string) config('app.url'), '/');
    if ($base === '') {
        $scheme = request_is_https() ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base   = $scheme . '://' . $host . Router::basePath();
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Prefix dangerous leading characters so CSV cells cannot be interpreted as formulas.
 */
function csv_sanitize_cell($value): string
{
    $s = (string) $value;
    if ($s === '') {
        return $s;
    }
    $first = $s[0];
    if ($first === '=' || $first === '+' || $first === '-' || $first === '@' || $first === "\t" || $first === "\r") {
        return "'" . $s;
    }

    return $s;
}

/** URL to a file in public/assets (host-relative so local Docker works when APP_URL is remote) */
function asset(string $path): string
{
    $rel  = 'assets/' . ltrim($path, '/');
    $base = rtrim(Router::basePath(), '/');
    $url  = ($base !== '' ? $base : '') . '/' . $rel;
    $file = PUBLIC_PATH . '/' . $rel;
    // Cache-busting by file modification time
    return is_file($file) ? $url . '?v=' . filemtime($file) : $url;
}

/**
 * <img> for a file in public/assets/images. If the file doesn't exist yet,
 * outputs a branded placeholder box (showing the expected filename) instead.
 */
function photo(string $path, string $alt, string $class = '', bool $eager = false): string
{
    $file = PUBLIC_PATH . '/assets/images/' . ltrim($path, '/');
    if (is_file($file)) {
        // Above-the-fold images load immediately; everything else lazy-loads
        $loading = $eager
            ? 'loading="eager" fetchpriority="high"'
            : 'loading="lazy" fetchpriority="low"';
        $dims = '';
        $size = @getimagesize($file);
        if (is_array($size) && !empty($size[0]) && !empty($size[1])) {
            $dims = ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
        }
        return '<img src="' . e(asset('images/' . $path)) . '" alt="' . e($alt) . '" class="object-cover ' . e($class) . '"' . $dims . ' ' . $loading . ' decoding="async">';
    }
    return '<div class="flex flex-col items-center justify-center gap-2 bg-primary/10 text-center text-xs text-primary-dark/60 ' . e($class) . '">'
        . '<i class="fa-regular fa-image text-2xl"></i><span class="px-2">images/' . e($path) . '</span></div>';
}

/** Is the given path the current page? (for active nav links) */
function is_active(string $path): bool
{
    return Router::currentPath() === '/' . trim($path, '/');
}

/** Render a view inside a layout */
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

/** Include a partial view */
function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require VIEW_PATH . '/partials/' . $name . '.php';
}

/** Redirect to a path */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/** CSRF token for forms */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    return isset($_POST['_csrf']) && hash_equals(csrf_token(), (string) $_POST['_csrf']);
}

/** Send a JSON response (for jQuery AJAX calls) */
function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
