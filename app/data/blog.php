<?php
declare(strict_types=1);

function blog_categories(): array
{
    return [
        ['id' => 'news', 'label' => 'News'],
        ['id' => 'events', 'label' => 'Events'],
        ['id' => 'campus-life', 'label' => 'Campus Life'],
        ['id' => 'academics', 'label' => 'Academics'],
        ['id' => 'announcements', 'label' => 'Announcements'],
    ];
}

function blog_category_ids(): array
{
    return array_column(blog_categories(), 'id');
}

function blog_category_label(string $id): string
{
    foreach (blog_categories() as $c) {
        if ($c['id'] === $id) {
            return $c['label'];
        }
    }
    return $id;
}

function blog_slugify(string $title): string
{
    $s = strtolower(trim($title));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    $s = trim($s, '-');
    return $s !== '' ? $s : 'post';
}

function blog_unique_slug(PDO $pdo, string $slug, ?int $excludeId = null): string
{
    $base = blog_slugify($slug);
    $candidate = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT id FROM blog_posts WHERE slug = ?';
        $params = [$candidate];
        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $candidate;
        }
        $candidate = $base . '-' . $n;
        $n++;
    }
}

function blog_sanitize_html(string $html): string
{
    $allowed = [
        'p' => [],
        'br' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'strong' => [],
        'em' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'blockquote' => [],
        'figure' => [],
        'figcaption' => [],
        'a' => ['href'],
        'img' => ['src', 'alt', 'width', 'height'],
    ];
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $wrapped = '<div id="ns-root">' . $html . '</div>';
    $doc->loadHTML('<?xml encoding="utf-8">' . $wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $root = $doc->getElementById('ns-root');
    if (!$root) {
        return '';
    }

    $walk = function (DOMNode $node) use (&$walk, $allowed): void {
        if ($node->nodeType === XML_ELEMENT_NODE) {
            /** @var DOMElement $node */
            $tag = strtolower($node->nodeName);
            if (!isset($allowed[$tag])) {
                $parent = $node->parentNode;
                if ($parent) {
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                }
                return;
            }
            if ($node->hasAttributes()) {
                $remove = [];
                foreach (iterator_to_array($node->attributes) as $attr) {
                    $name = strtolower($attr->name);
                    if (!in_array($name, $allowed[$tag], true)) {
                        $remove[] = $attr->name;
                        continue;
                    }
                    if ($name === 'href' || $name === 'src') {
                        $val = trim($attr->value);
                        if (preg_match('#^\s*javascript:#i', $val) || preg_match('#^\s*data:#i', $val)) {
                            $remove[] = $attr->name;
                        }
                    }
                }
                foreach ($remove as $r) {
                    $node->removeAttribute($r);
                }
            }
        }
        foreach (iterator_to_array($node->childNodes) as $child) {
            $walk($child);
        }
    };

    foreach (iterator_to_array($root->childNodes) as $child) {
        $walk($child);
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return $out;
}

function blog_store_cover_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Cover image upload failed.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Cover image must be 2MB or smaller.');
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        throw new InvalidArgumentException('Invalid cover upload.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp) ?: '';
    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($map[$mime])) {
        throw new InvalidArgumentException('Cover must be JPEG, PNG, or WebP.');
    }
    $ext = $map[$mime];
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    $dir = PUBLIC_PATH . '/uploads/blog';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Unable to create uploads directory.');
    }
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($tmp, $dest)) {
        throw new RuntimeException('Unable to save cover image.');
    }
    return 'uploads/blog/' . $name;
}

function blog_delete_cover_file(?string $relativePath): void
{
    if ($relativePath === null || $relativePath === '') {
        return;
    }
    if (!preg_match('#^uploads/blog/[a-zA-Z0-9._-]+$#', $relativePath)) {
        return;
    }
    $full = PUBLIC_PATH . '/' . $relativePath;
    if (is_file($full)) {
        @unlink($full);
    }
}

function blog_cover_url(string $relativePath): string
{
    // Host-relative so local uploads work even when APP_URL points elsewhere
    $path = ltrim($relativePath, '/');
    $base = rtrim(Router::basePath(), '/');
    return ($base !== '' ? $base : '') . '/' . $path;
}

function blog_fetch_published(?string $category = null): array
{
    $sql = "SELECT * FROM blog_posts WHERE status = 'published'";
    $params = [];
    if ($category !== null && $category !== '' && in_array($category, blog_category_ids(), true)) {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY published_at DESC, id DESC';
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function blog_fetch_by_slug(string $slug, bool $publishedOnly = true): ?array
{
    $sql = 'SELECT * FROM blog_posts WHERE slug = ?';
    $params = [$slug];
    if ($publishedOnly) {
        $sql .= " AND status = 'published'";
    }
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function blog_fetch_related(string $category, int $excludeId, int $limit = 3): array
{
    $limit = max(1, min(12, $limit));
    $stmt = Database::pdo()->prepare(
        "SELECT id, title, slug, excerpt, cover_path, category, published_at
         FROM blog_posts
         WHERE status = 'published' AND category = ? AND id <> ?
         ORDER BY published_at DESC
         LIMIT {$limit}"
    );
    $stmt->execute([$category, $excludeId]);
    return $stmt->fetchAll();
}

function blog_fetch_admin_list(?string $status = null, ?string $category = null): array
{
    $sql = 'SELECT id, title, slug, cover_path, category, status, published_at, updated_at FROM blog_posts WHERE 1=1';
    $params = [];
    if ($status !== null && in_array($status, ['draft', 'published'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($category !== null && $category !== '' && in_array($category, blog_category_ids(), true)) {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY updated_at DESC, id DESC';
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function blog_fetch_by_id(int $id): ?array
{
    $stmt = Database::pdo()->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}
