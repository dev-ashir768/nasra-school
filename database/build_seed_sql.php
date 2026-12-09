<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$jsonPath = $root . '/public/assets/data/activities-calendar-2026-27.json';
$outPath = $root . '/database/seed_calendar_events.sql';

$data = json_decode((string) file_get_contents($jsonPath), true);
if (!is_array($data)) {
    fwrite(STDERR, "Invalid JSON\n");
    exit(1);
}

$year = (string) ($data['academicYear'] ?? '2026-2027');
// ASCII hyphen for phpMyAdmin safety; app default still accepts en-dash years
$yearSql = str_replace("\u{2013}", '-', $year);

$esc = static function (string $s): string {
    return str_replace(["\\", "'"], ["\\\\", "''"], $s);
};

$rows = [];
$i = 0;
foreach (($data['events'] ?? []) as $ev) {
    $title = trim((string) ($ev['title'] ?? ''));
    $date = trim((string) ($ev['date'] ?? ''));
    if ($title === '' || $date === '') {
        continue;
    }
    $end = $ev['endDate'] ?? null;
    $endSql = ($end === null || $end === '') ? 'NULL' : "'" . $esc((string) $end) . "'";
    $rows[] = sprintf(
        "('%s', '%s', %s, '%s', '%s', '%s', '%s', %d)",
        $esc($title),
        $esc($date),
        $endSql,
        $esc(trim((string) ($ev['category'] ?? 'academic'))),
        $esc(trim((string) ($ev['campus'] ?? 'All campuses'))),
        $esc(trim((string) ($ev['blurb'] ?? ''))),
        $esc($yearSql),
        $i
    );
    $i++;
}

$sql = "SET NAMES utf8mb4;\n\n";
$sql .= "INSERT INTO calendar_events\n";
$sql .= "  (title, start_date, end_date, category, campus, blurb, academic_year, sort_order)\n";
$sql .= "VALUES\n";
$sql .= implode(",\n", $rows) . ";\n";

file_put_contents($outPath, $sql);
echo "Wrote {$i} rows to {$outPath}\n";
