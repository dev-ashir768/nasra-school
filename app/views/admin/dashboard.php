<?php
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
?>

<div class="admin-dashboard">
    <div class="admin-stats">
        <article class="admin-stat-tile">
            <p class="admin-stat-tile__label">New contacts</p>
            <p class="admin-stat-tile__value"><?= (int) ($stats['contacts_new'] ?? 0) ?></p>
            <p class="admin-stat-tile__meta">Awaiting review</p>
        </article>
        <article class="admin-stat-tile">
            <p class="admin-stat-tile__label">Total contacts</p>
            <p class="admin-stat-tile__value"><?= (int) ($stats['contacts_total'] ?? 0) ?></p>
            <p class="admin-stat-tile__meta">All submissions</p>
        </article>
        <article class="admin-stat-tile">
            <p class="admin-stat-tile__label">New careers</p>
            <p class="admin-stat-tile__value"><?= (int) ($stats['careers_new'] ?? 0) ?></p>
            <p class="admin-stat-tile__meta">Awaiting review</p>
        </article>
        <article class="admin-stat-tile">
            <p class="admin-stat-tile__label">Total careers</p>
            <p class="admin-stat-tile__value"><?= (int) ($stats['careers_total'] ?? 0) ?></p>
            <p class="admin-stat-tile__meta">All applications</p>
        </article>
    </div>

    <div class="admin-dashboard-panels">
        <section class="admin-panel">
            <header class="admin-panel__header">
                <h2 class="admin-panel__title">Recent contacts</h2>
                <a href="<?= e(base_url('admin/contacts')) ?>" class="admin-panel__link">View all</a>
            </header>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Campus</th>
                            <th scope="col">Status</th>
                            <th scope="col">Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentContacts)): ?>
                            <tr>
                                <td colspan="5" class="admin-table__empty">No contact submissions yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentContacts as $row): ?>
                                <tr>
                                    <td><?= e($row['name']) ?></td>
                                    <td><a href="mailto:<?= e($row['email']) ?>" class="text-primary hover:underline"><?= e($row['email']) ?></a></td>
                                    <td><?= e($row['campus']) ?></td>
                                    <td><span class="badge <?= e($badgeClass($row['status'])) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                                    <td class="whitespace-nowrap text-muted"><?= e($formatWhen($row['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-panel">
            <header class="admin-panel__header">
                <h2 class="admin-panel__title">Recent careers</h2>
                <a href="<?= e(base_url('admin/careers')) ?>" class="admin-panel__link">View all</a>
            </header>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Position</th>
                            <th scope="col">Status</th>
                            <th scope="col">Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentCareers)): ?>
                            <tr>
                                <td colspan="5" class="admin-table__empty">No career applications yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentCareers as $row): ?>
                                <tr>
                                    <td><?= e($row['full_name']) ?></td>
                                    <td><a href="mailto:<?= e($row['email']) ?>" class="text-primary hover:underline"><?= e($row['email']) ?></a></td>
                                    <td><?= e($row['position']) ?></td>
                                    <td><span class="badge <?= e($badgeClass($row['status'])) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                                    <td class="whitespace-nowrap text-muted"><?= e($formatWhen($row['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>