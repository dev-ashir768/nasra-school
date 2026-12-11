<?php
/** @var array|null $post */
/** @var array $categories */
/** @var string|null $error */
$post = $post ?? null;
$categories = $categories ?? [];
$error = $error ?? null;
$isEdit = !empty($post['id']);
$mode = $isEdit ? 'edit' : 'create';
$status = (string) ($post['status'] ?? 'draft');
$coverPath = (string) ($post['cover_path'] ?? '');
?>

<input type="hidden" id="admin-csrf" value="<?= e(csrf_token()) ?>">

<section
    class="admin-panel admin-blog-form"
    data-admin-blog-form
    data-mode="<?= e($mode) ?>"
>
    <header class="admin-panel__header">
        <h2 class="admin-panel__title"><?= $isEdit ? 'Edit post' : 'New post' ?></h2>
        <a href="<?= e(base_url('admin/blog')) ?>" class="admin-btn admin-btn--ghost">Back to list</a>
    </header>

    <?php if ($error): ?>
        <p class="admin-form-error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($isEdit && $status === 'published'): ?>
        <p class="admin-blog-form__status">
            <span class="badge badge-replied">Published</span>
            <?php if (!empty($post['published_at'])): ?>
                <span class="text-sm text-muted">
                    <?= e(date('M j, Y g:i A', strtotime($post['published_at']))) ?>
                </span>
            <?php endif; ?>
        </p>
    <?php elseif ($isEdit): ?>
        <p class="admin-blog-form__status">
            <span class="badge badge-new">Draft</span>
        </p>
    <?php endif; ?>

    <form
        method="post"
        action="<?= e(base_url('admin/blog/save')) ?>"
        enctype="multipart/form-data"
        class="admin-blog-form__fields admin-calendar-form"
        novalidate
    >
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $isEdit ? (int) $post['id'] : '' ?>">

        <label class="admin-calendar-form__field">
            <span>Title</span>
            <input
                type="text"
                id="blog-field-title"
                name="title"
                maxlength="200"
                required
                autocomplete="off"
                value="<?= e($post['title'] ?? '') ?>"
            >
        </label>

        <label class="admin-calendar-form__field">
            <span>Slug</span>
            <input
                type="text"
                id="blog-field-slug"
                name="slug"
                maxlength="220"
                autocomplete="off"
                value="<?= e($post['slug'] ?? '') ?>"
                <?= $isEdit ? 'data-manual="1"' : '' ?>
            >
            <span class="admin-form-hint">URL under /blog/ — auto-filled from title on create.</span>
        </label>

        <label class="admin-calendar-form__field">
            <span>Excerpt</span>
            <textarea
                id="blog-field-excerpt"
                name="excerpt"
                rows="3"
                maxlength="500"
                required
            ><?= e($post['excerpt'] ?? '') ?></textarea>
        </label>

        <div class="admin-calendar-form__row">
            <div class="admin-calendar-form__field">
                <label for="blog-field-category">Category</label>
                <select id="blog-field-category" name="category" class="js-select2" data-placeholder="Select category" required>
                    <option value=""></option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['id']) ?>"<?= ($post['category'] ?? '') === $c['id'] ? ' selected' : '' ?>>
                            <?= e($c['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <label class="admin-calendar-form__field">
                <span>Author</span>
                <input
                    type="text"
                    id="blog-field-author"
                    name="author_name"
                    maxlength="120"
                    value="<?= e($post['author_name'] ?? 'Nasra School') ?>"
                >
            </label>
        </div>

        <label class="admin-calendar-form__field">
            <span>Meta description <span class="font-normal text-muted">(optional)</span></span>
            <input
                type="text"
                id="blog-field-meta"
                name="meta_description"
                maxlength="300"
                value="<?= e($post['meta_description'] ?? '') ?>"
            >
        </label>

        <label class="admin-calendar-form__field">
            <span>Cover image<?= $isEdit ? '' : ' (required)' ?></span>
            <input
                type="file"
                id="blog-field-cover"
                name="cover"
                accept="image/jpeg,image/png,image/webp"
                <?= $isEdit ? '' : 'required' ?>
            >
            <span class="admin-form-hint">JPEG, PNG, or WebP · max 2MB</span>
            <img
                id="blog-cover-preview"
                class="admin-blog-cover-preview"
                src="<?= $coverPath !== '' ? e(blog_cover_url($coverPath)) : '' ?>"
                alt=""
                <?= $coverPath !== '' ? '' : 'hidden' ?>
            >
        </label>

        <label class="admin-calendar-form__field">
            <span>Body</span>
            <textarea id="blog-body" name="body_html" rows="16"><?= e($post['body_html'] ?? '') ?></textarea>
        </label>

        <div class="admin-blog-form__actions">
            <button type="submit" name="action" value="draft" class="admin-btn admin-btn--ghost">Save draft</button>
            <button type="submit" name="action" value="publish" class="admin-btn admin-btn--primary">Publish</button>
        </div>
    </form>

    <?php if ($isEdit && $status === 'published'): ?>
        <form method="post" action="<?= e(base_url('admin/blog/' . (int) $post['id'] . '/unpublish')) ?>" class="admin-blog-form__unpublish">
            <?= csrf_field() ?>
            <button type="submit" class="admin-btn admin-btn--ghost">Unpublish</button>
        </form>
    <?php endif; ?>
</section>
