<?php
/**
 * Seed calendar_events from the sample JSON (idempotent: skips if table already has rows).
 *
 * Usage (Docker): docker compose exec web php database/seed_calendar_events.php
 * Usage (local):  php database/seed_calendar_events.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/app/bootstrap.php';

$jsonPath = $root . '/public/assets/data/activities-calendar-2026-27.json';
if (!is_file($jsonPath)) {
    fwrite(STDERR, "JSON not found: {$jsonPath}\n");
    exit(1);
}

$data = json_decode((string) file_get_contents($jsonPath), true);
if (!is_array($data) || empty($data['events']) || !is_array($data['events'])) {
    fwrite(STDERR, "Invalid calendar JSON\n");
    exit(1);
}

$pdo = Database::pdo();
$count = (int) $pdo->query('SELECT COUNT(*) FROM calendar_events')->fetchColumn();
if ($count > 0) {
    echo "calendar_events already has {$count} rows — skip seed.\n";
    exit(0);
}

$year = (string) ($data['academicYear'] ?? '2026–2027');
$sql = 'INSERT INTO calendar_events
    (title, start_date, end_date, category, campus, blurb, academic_year, sort_order)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
$stmt = $pdo->prepare($sql);

$i = 0;
foreach ($data['events'] as $ev) {
    $title = trim((string) ($ev['title'] ?? ''));
    $date  = trim((string) ($ev['date'] ?? ''));
    if ($title === '' || $date === '') {
        continue;
    }
    $end = $ev['endDate'] ?? null;
    if ($end === '' || $end === null) {
        $end = null;
    }
    $stmt->execute([
        $title,
        $date,
        $end,
        trim((string) ($ev['category'] ?? 'academic')),
        trim((string) ($ev['campus'] ?? 'All campuses')),
        trim((string) ($ev['blurb'] ?? '')),
        $year,
        $i++,
    ]);
}

echo "Seeded {$i} calendar events for {$year}.\n";
