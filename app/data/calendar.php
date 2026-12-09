<?php
/**
 * Activities calendar helpers — DB ↔ public payload.
 */

function calendar_categories(): array
{
    static $cats;
    if ($cats === null) {
        $cats = require __DIR__ . '/calendar-categories.php';
    }
    return $cats;
}

function calendar_category_ids(): array
{
    return array_column(calendar_categories(), 'id');
}

function calendar_campus_options(): array
{
    return [
        'All campuses',
        'Saddar',
        'Malir',
        'Korangi',
        'North Karachi',
        'Super Highway',
        'Saddar & Malir',
        'School closed',
    ];
}

function calendar_default_year(): string
{
    return '2026-2027';
}

/** Normalize en/em dashes so DB and UI year labels always match. */
function calendar_normalize_year(string $year): string
{
    return str_replace(["\u{2013}", "\u{2014}", '–', '—'], '-', trim($year));
}

/** Public-facing year label (en dash). */
function calendar_display_year(?string $year = null): string
{
    $y = calendar_normalize_year($year ?: calendar_default_year());
    return preg_replace('/^(\d{4})-(\d{4})$/', '$1–$2', $y) ?: $y;
}

function calendar_default_note(): string
{
    return 'Dates are provisional and may shift. Islamic observances are subject to moon sighting.';
}

/**
 * Map a DB row to the public calendar event shape.
 */
function calendar_event_to_public(array $row): array
{
    $end = $row['end_date'] ?? null;
    if ($end === '' || $end === '0000-00-00') {
        $end = null;
    }

    return [
        'id'       => (string) ($row['id'] ?? ''),
        'title'    => (string) ($row['title'] ?? ''),
        'date'     => (string) ($row['start_date'] ?? ''),
        'endDate'  => $end,
        'category' => (string) ($row['category'] ?? ''),
        'campus'   => (string) ($row['campus'] ?? 'All campuses'),
        'blurb'    => (string) ($row['blurb'] ?? ''),
    ];
}

/**
 * Load public calendar payload for an academic year.
 */
function calendar_public_payload(?string $academicYear = null): array
{
    $year = calendar_normalize_year($academicYear ?: calendar_default_year());
    $categories = calendar_categories();
    $events = [];

    try {
        // Match both "2026-2027" and "2026–2027" stored values
        $stmt = Database::pdo()->prepare(
            "SELECT id, title, start_date, end_date, category, campus, blurb
             FROM calendar_events
             WHERE REPLACE(REPLACE(academic_year, '–', '-'), '—', '-') = ?
             ORDER BY start_date ASC, sort_order ASC, id ASC"
        );
        $stmt->execute([$year]);
        foreach ($stmt->fetchAll() as $row) {
            $events[] = calendar_event_to_public($row);
        }
    } catch (Throwable $e) {
        error_log('calendar_public_payload: ' . $e->getMessage());
    }

    return [
        'academicYear' => calendar_display_year($year),
        'note'         => calendar_default_note(),
        'categories'   => $categories,
        'events'       => $events,
    ];
}
