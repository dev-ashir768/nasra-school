<?php
$filters = $filters ?? ['status' => '', 'campus' => '', 'position' => ''];

$badgeClass = static function (string $status): string {
    return match ($status) {
        'read' => 'badge-read',
        'replied' => 'badge-replied',
        default => 'badge-new',
    };
};

$formatWhen = static function (?string $at): string {
    if ($at === null || $at === '') {
        return '—';
    }
    $ts = strtotime($at);
    return $ts !== false ? date('M j, Y g:i A', $ts) : (string) $at;
};

$exportQuery = http_build_query(array_filter($filters, static fn ($v) => $v !== ''));
$exportHref = base_url('admin/careers/export' . ($exportQuery !== '' ? '?' . $exportQuery : ''));
?>

<input type="hidden" id="admin-csrf" value="<?= e(csrf_token()) ?>">

<section class="admin-panel admin-careers">
    <header class="admin-panel__header">
        <h2 class="admin-panel__title">Career applications</h2>
        <a href="<?= e($exportHref) ?>" class="admin-panel__link">
            <i class="fa-solid fa-download mr-1" aria-hidden="true"></i>Export CSV
        </a>
    </header>

    <form method="get" action="<?= e(base_url('admin/careers')) ?>" class="admin-contacts-filters">
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="careers-filter-status">Status</label>
            <select id="careers-filter-status" name="status" class="js-select2 admin-contacts-filters__select" data-placeholder="All statuses">
                <option value=""></option>
                <option value="new"<?= $filters['status'] === 'new' ? ' selected' : '' ?>>New</option>
                <option value="read"<?= $filters['status'] === 'read' ? ' selected' : '' ?>>Read</option>
                <option value="replied"<?= $filters['status'] === 'replied' ? ' selected' : '' ?>>Replied</option>
            </select>
        </div>
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="careers-filter-campus">Campus</label>
            <select id="careers-filter-campus" name="campus" class="js-select2 admin-contacts-filters__select" data-placeholder="All campuses">
                <option value=""></option>
                <?php foreach ($campuses as $c): ?>
                    <option value="<?= e($c) ?>"<?= $filters['campus'] === $c ? ' selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="careers-filter-position">Position</label>
            <select id="careers-filter-position" name="position" class="js-select2 admin-contacts-filters__select" data-placeholder="All positions">
                <option value=""></option>
                <?php foreach ($positions as $p): ?>
                    <option value="<?= e($p) ?>"<?= $filters['position'] === $p ? ' selected' : '' ?>><?= e($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-contacts-filters__actions">
            <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
            <a href="<?= e(base_url('admin/careers')) ?>" class="admin-btn admin-btn--ghost">Clear</a>
        </div>
    </form>

    <div class="admin-table-wrap">
        <table id="careers-table" class="admin-table" style="width:100%">
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Position</th>
                    <th scope="col">Campus</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows ?? [] as $row): ?>
                    <tr data-id="<?= (int) $row['id'] ?>">
                        <td data-order="<?= e($row['created_at']) ?>" class="whitespace-nowrap text-muted">
                            <?= e($formatWhen($row['created_at'])) ?>
                        </td>
                        <td><?= e($row['full_name']) ?></td>
                        <td>
                            <a href="mailto:<?= e($row['email']) ?>" class="text-primary hover:underline"><?= e($row['email']) ?></a>
                        </td>
                        <td><?= e($row['position']) ?></td>
                        <td><?= e($row['campus']) ?></td>
                        <td>
                            <span class="badge js-career-badge <?= e($badgeClass($row['status'])) ?>"><?= e(ucfirst($row['status'])) ?></span>
                        </td>
                        <td class="admin-contacts-actions">
                            <button type="button" class="admin-btn admin-btn--sm js-career-view" data-id="<?= (int) $row['id'] ?>">
                                View
                            </button>
                            <button type="button" class="admin-btn admin-btn--sm admin-btn--danger js-career-delete" data-id="<?= (int) $row['id'] ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div id="submission-modal" class="admin-modal" hidden aria-hidden="true">
    <div class="admin-modal__backdrop js-modal-close" tabindex="-1"></div>
    <div class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="submission-modal-title">
        <header class="admin-modal__header">
            <h2 id="submission-modal-title" class="admin-modal__title">Application detail</h2>
            <button type="button" class="admin-modal__close js-modal-close" aria-label="Close">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </header>
        <div class="admin-modal__body js-submission-modal-body">
            <p class="text-muted text-sm">Loading…</p>
        </div>
        <footer class="admin-modal__footer">
            <label class="admin-modal__status-label">
                <span>Status</span>
                <select id="submission-modal-status" class="js-select2 js-modal-status-select" data-placeholder="Status">
                    <option value="new">New</option>
                    <option value="read">Read</option>
                    <option value="replied">Replied</option>
                </select>
            </label>
            <button type="button" class="admin-btn admin-btn--primary js-modal-save-status" disabled>Save status</button>
        </footer>
    </div>
</div>