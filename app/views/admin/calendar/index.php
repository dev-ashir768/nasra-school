<?php
/** @var array $rows */
/** @var array $categories */
/** @var array $campusOptions */
/** @var array $filters */
$filters = $filters ?? ['category' => '', 'academic_year' => ''];
$categories = $categories ?? [];
$campusOptions = $campusOptions ?? [];
$academicYears = $academicYears ?? [calendar_default_year()];

$formatRange = static function (array $row): string {
    $start = $row['start_date'] ?? '';
    $end = $row['end_date'] ?? null;
    $ts = $start ? strtotime($start) : false;
    $startLabel = $ts !== false ? date('M j, Y', $ts) : (string) $start;
    if ($end) {
        $ets = strtotime($end);
        $endLabel = $ets !== false ? date('M j, Y', $ets) : (string) $end;
        return $startLabel . ' – ' . $endLabel;
    }
    return $startLabel;
};

$catLabel = static function (string $id) use ($categories): string {
    foreach ($categories as $c) {
        if (($c['id'] ?? '') === $id) {
            return (string) ($c['label'] ?? $id);
        }
    }
    return $id;
};
?>

<input type="hidden" id="admin-csrf" value="<?= e(csrf_token()) ?>">

<section class="admin-panel admin-calendar" data-admin-calendar>
    <header class="admin-panel__header">
        <h2 class="admin-panel__title">Activities Calendar</h2>
        <button type="button" class="admin-btn admin-btn--primary js-calendar-add">
            <i class="fa-solid fa-plus mr-1" aria-hidden="true"></i>Add activity
        </button>
    </header>

    <form method="get" action="<?= e(base_url('admin/calendar')) ?>" class="admin-contacts-filters">
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="calendar-filter-category">Category</label>
            <select id="calendar-filter-category" name="category" class="js-select2 admin-contacts-filters__select" data-placeholder="All categories">
                <option value=""></option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['id']) ?>"<?= ($filters['category'] ?? '') === $c['id'] ? ' selected' : '' ?>>
                        <?= e($c['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="calendar-filter-year">Academic year</label>
            <select id="calendar-filter-year" name="academic_year" class="js-select2 admin-contacts-filters__select" data-placeholder="All years">
                <option value=""></option>
                <?php foreach ($academicYears as $y): ?>
                    <option value="<?= e($y) ?>"<?= ($filters['academic_year'] ?? '') === $y ? ' selected' : '' ?>>
                        <?= e($y) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-contacts-filters__actions">
            <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
            <a href="<?= e(base_url('admin/calendar')) ?>" class="admin-btn admin-btn--ghost">Clear</a>
        </div>
    </form>

    <div class="admin-table-wrap">
        <table id="calendar-table" class="admin-table" style="width:100%">
            <thead>
                <tr>
                    <th scope="col">Dates</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Campus</th>
                    <th scope="col">Year</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows ?? [] as $row): ?>
                    <tr data-id="<?= (int) $row['id'] ?>">
                        <td data-order="<?= e($row['start_date']) ?>" class="whitespace-nowrap text-muted">
                            <?= e($formatRange($row)) ?>
                        </td>
                        <td><?= e($row['title']) ?></td>
                        <td><?= e($catLabel((string) $row['category'])) ?></td>
                        <td><?= e($row['campus']) ?></td>
                        <td class="whitespace-nowrap"><?= e($row['academic_year']) ?></td>
                        <td class="admin-contacts-actions">
                            <button type="button" class="admin-btn admin-btn--sm js-calendar-edit" data-id="<?= (int) $row['id'] ?>">
                                Edit
                            </button>
                            <button type="button" class="admin-btn admin-btn--sm admin-btn--danger js-calendar-delete" data-id="<?= (int) $row['id'] ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div id="calendar-modal" class="admin-modal" hidden aria-hidden="true">
    <div class="admin-modal__backdrop js-modal-close" tabindex="-1"></div>
    <div class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="calendar-modal-title">
        <header class="admin-modal__header">
            <h2 id="calendar-modal-title" class="admin-modal__title">Add activity</h2>
            <button type="button" class="admin-modal__close js-modal-close" aria-label="Close">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </header>
        <form id="calendar-form" class="admin-modal__body admin-calendar-form" novalidate>
            <input type="hidden" name="id" id="calendar-field-id" value="">

            <label class="admin-calendar-form__field">
                <span>Title</span>
                <input type="text" name="title" id="calendar-field-title" required maxlength="200" autocomplete="off">
            </label>

            <div class="admin-calendar-form__row">
                <label class="admin-calendar-form__field">
                    <span>Start date</span>
                    <input type="text" name="start_date" id="calendar-field-start" class="js-flatpickr" required placeholder="Select date" autocomplete="off">
                </label>
                <label class="admin-calendar-form__field">
                    <span>End date <span class="text-muted font-normal">(optional)</span></span>
                    <input type="text" name="end_date" id="calendar-field-end" class="js-flatpickr" placeholder="Same day if empty" autocomplete="off">
                </label>
            </div>

            <div class="admin-calendar-form__row">
                <div class="admin-calendar-form__field">
                    <label for="calendar-field-category">Category</label>
                    <select name="category" id="calendar-field-category" class="js-select2 js-calendar-select" data-placeholder="Category" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['id']) ?>"><?= e($c['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="admin-calendar-form__field">
                    <label for="calendar-field-campus">Campus</label>
                    <select name="campus" id="calendar-field-campus" class="js-select2 js-calendar-select" data-placeholder="Campus" required>
                        <?php foreach ($campusOptions as $campus): ?>
                            <option value="<?= e($campus) ?>"><?= e($campus) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label class="admin-calendar-form__field">
                <span>Academic year</span>
                <input type="text" name="academic_year" id="calendar-field-year" value="<?= e(calendar_default_year()) ?>" maxlength="20" required>
            </label>

            <label class="admin-calendar-form__field">
                <span>Blurb</span>
                <textarea name="blurb" id="calendar-field-blurb" rows="3" maxlength="2000" placeholder="Short description shown on the public calendar"></textarea>
            </label>

            <p class="admin-calendar-form__error text-red-700 text-sm" id="calendar-form-error" hidden></p>
        </form>
        <footer class="admin-modal__footer">
            <button type="button" class="admin-btn admin-btn--ghost js-modal-close">Cancel</button>
            <button type="submit" form="calendar-form" class="admin-btn admin-btn--primary js-calendar-save">Save activity</button>
        </footer>
    </div>
</div>
