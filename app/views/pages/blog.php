<?php
/** @var array $posts */
/** @var array $categories */
/** @var string $activeCategory */
$posts = $posts ?? [];
$categories = $categories ?? [];
$activeCategory = $activeCategory ?? '';

$formatDate = static function (?string $at): string {
    if ($at === null || $at === '') {
        return '';
    }
    $ts = strtotime($at);
    return $ts !== false ? date('F j, Y', $ts) : '';
};

$excerptPreview = static function (string $text, int $max = 140): string {
    $text = trim($text);
    if (mb_strlen($text) <= $max) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $max - 1)) . '…';
};
?>

<section class="blog-listing">
    <div class="container blog-listing__inner">
        <header class="blog-listing__header" data-animate="fade-up">
            <div class="blog-listing__heading">
                <p class="blog-listing__brand">Nasra School</p>
                <h1 class="blog-listing__title">Articles &amp; Insights</h1>
            </div>

            <form
                class="blog-filters"
                method="get"
                action="<?= e(base_url('blog')) ?>"
            >
                <label class="blog-filters__label" for="blog-topic">Topic</label>
                <select
                    id="blog-topic"
                    name="category"
                    class="js-select2 blog-filters__select"
                    data-placeholder="All topics"
                    data-blog-topic-filter
                >
                    <option value=""<?= $activeCategory === '' ? ' selected' : '' ?>>All topics</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['id']) ?>"<?= $activeCategory === $c['id'] ? ' selected' : '' ?>>
                            <?= e($c['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </header>

        <?php if (!$posts): ?>
            <div class="blog-empty" data-animate="fade-up">
                <h2 class="blog-empty__title">No stories published yet</h2>
                <p class="blog-empty__copy">Check back soon for news and updates from Nasra School.</p>
            </div>
        <?php else: ?>
            <div class="blog-grid">
                <?php foreach ($posts as $i => $post): ?>
                    <?php
                    $href = base_url('blog/' . $post['slug']);
                    $date = $formatDate($post['published_at'] ?? null);
                    $excerpt = $excerptPreview((string) ($post['excerpt'] ?? ''));
                    ?>
                    <article class="blog-card" data-animate="fade-up" data-delay="<?= (int) min($i * 70, 280) ?>">
                        <a href="<?= e($href) ?>" class="blog-card__link">
                            <span class="blog-card__cover">
                                <img
                                    src="<?= e(blog_cover_url($post['cover_path'])) ?>"
                                    alt=""
                                    loading="<?= $i < 3 ? 'eager' : 'lazy' ?>"
                                    decoding="async"
                                >
                            </span>
                            <h2 class="blog-card__title"><?= e($post['title']) ?></h2>
                            <p class="blog-card__excerpt"><?= e($excerpt) ?></p>
                            <?php if ($date !== ''): ?>
                                <time
                                    class="blog-card__date"
                                    datetime="<?= e(date('Y-m-d', strtotime($post['published_at']))) ?>"
                                ><?= e($date) ?></time>
                            <?php endif; ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
