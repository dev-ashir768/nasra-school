<?php
/** @var array $rows */
/** @var array $categories */
/** @var array $filters */
$filters = $filters ?? ['status' => '', 'category' => ''];
$categories = $categories ?? [];

$formatWhen = static function (?string $at): string {
    if ($at === null || $at === '') {
        return '—';
    }
    $ts = strtotime($at);
    return $ts !== false ? date('M j, Y', $ts) : (string) $at;
};

$statusBadge = static function (string $status): string {
    return $status === 'published' ? 'badge-replied' : 'badge-new';
};
?>

<input type="hidden" id="admin-csrf" value="<?= e(csrf_token()) ?>">

<section class="admin-panel admin-blog" data-admin-blog-list>
    <header class="admin-panel__header">
        <h2 class="admin-panel__title">Blog</h2>
        <a href="<?= e(base_url('admin/blog/create')) ?>" class="admin-btn admin-btn--primary">
            <i class="fa-solid fa-plus mr-1" aria-hidden="true"></i>New post
        </a>
    </header>

    <form method="get" action="<?= e(base_url('admin/blog')) ?>" class="admin-contacts-filters">
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="blog-filter-status">Status</label>
            <select id="blog-filter-status" name="status" class="js-select2 admin-contacts-filters__select" data-placeholder="All statuses">
                <option value=""></option>
                <option value="draft"<?= ($filters['status'] ?? '') === 'draft' ? ' selected' : '' ?>>Draft</option>
                <option value="published"<?= ($filters['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option>
            </select>
        </div>
        <div class="admin-contacts-filters__field">
            <label class="admin-contacts-filters__label" for="blog-filter-category">Category</label>
            <select id="blog-filter-category" name="category" class="js-select2 admin-contacts-filters__select" data-placeholder="All categories">
                <option value=""></option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['id']) ?>"<?= ($filters['category'] ?? '') === $c['id'] ? ' selected' : '' ?>>
                        <?= e($c['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-contacts-filters__actions">
            <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
            <a href="<?= e(base_url('admin/blog')) ?>" class="admin-btn admin-btn--ghost">Clear</a>
        </div>
    </form>

    <div class="admin-table-wrap">
        <table id="blog-table" class="admin-table" style="width:100%">
            <thead>
                <tr>
                    <th scope="col">Cover</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                    <th scope="col">Published</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows ?? [] as $row): ?>
                    <tr data-id="<?= (int) $row['id'] ?>">
                        <td>
                            <img
                                src="<?= e(blog_cover_url($row['cover_path'])) ?>"
                                alt=""
                                width="40"
                                height="40"
                                class="admin-blog-thumb"
                                loading="lazy"
                            >
                        </td>
                        <td><?= e($row['title']) ?></td>
                        <td><?= e(blog_category_label($row['category'])) ?></td>
                        <td>
                            <span class="badge <?= e($statusBadge($row['status'])) ?>">
                                <?= e(ucfirst($row['status'])) ?>
                            </span>
                        </td>
                        <td data-order="<?= e($row['published_at'] ?? '') ?>" class="whitespace-nowrap text-muted">
                            <?= e($formatWhen($row['published_at'] ?? null)) ?>
                        </td>
                        <td class="admin-contacts-actions">
                            <a href="<?= e(base_url('admin/blog/' . (int) $row['id'] . '/edit')) ?>" class="admin-btn admin-btn--sm">
                                Edit
                            </a>
                            <button type="button" class="admin-btn admin-btn--sm admin-btn--danger js-blog-delete" data-id="<?= (int) $row['id'] ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
