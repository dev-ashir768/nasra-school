<?php
/** @var array $post */
/** @var array $related */
$post = $post ?? [];
$related = $related ?? [];

$formatDate = static function (?string $at): string {
    if ($at === null || $at === '') {
        return '';
    }
    $ts = strtotime($at);
    return $ts !== false ? date('F j, Y', $ts) : '';
};

$date = $formatDate($post['published_at'] ?? null);
$datetime = !empty($post['published_at']) ? date('Y-m-d', strtotime($post['published_at'])) : '';
$author = trim((string) ($post['author_name'] ?? 'Nasra School'));
?>

<article class="blog-show">
    <div class="container blog-show__shell">
        <header class="blog-show__header" data-animate="fade-up">
            <h1 class="blog-show__title"><?= e($post['title']) ?></h1>
            <p class="blog-show__byline">
                Published by
                <a href="<?= e(base_url('blog?category=' . rawurlencode($post['category']))) ?>" class="blog-show__author">
                    <?= e($author) ?>
                </a>
                <?php if ($date !== ''): ?>
                    on <time datetime="<?= e($datetime) ?>"><?= e($date) ?></time>
                <?php endif; ?>
            </p>
        </header>

        <figure class="blog-show__figure" data-animate="fade-up" data-delay="80">
            <img
                src="<?= e(blog_cover_url($post['cover_path'])) ?>"
                alt=""
                class="blog-show__cover"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            >
        </figure>

        <div class="blog-prose" data-animate="fade-up" data-delay="140">
            <?= $post['body_html'] ?>
        </div>

        <p class="blog-show__back" data-animate="fade-up">
            <a href="<?= e(base_url('blog')) ?>">← Back to Articles &amp; Insights</a>
        </p>
    </div>
</article>

<?php if ($related): ?>
<section class="blog-related">
    <div class="container">
        <h2 class="blog-related__heading" data-animate="fade-up">More articles</h2>
        <div class="blog-grid blog-grid--related">
            <?php foreach ($related as $i => $item): ?>
                <?php
                $href = base_url('blog/' . $item['slug']);
                $itemDate = $formatDate($item['published_at'] ?? null);
                ?>
                <article class="blog-card" data-animate="fade-up" data-delay="<?= (int) ($i * 70) ?>">
                    <a href="<?= e($href) ?>" class="blog-card__link">
                        <span class="blog-card__cover">
                            <img src="<?= e(blog_cover_url($item['cover_path'])) ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <h3 class="blog-card__title"><?= e($item['title']) ?></h3>
                        <p class="blog-card__excerpt"><?= e($item['excerpt']) ?></p>
                        <?php if ($itemDate !== ''): ?>
                            <time class="blog-card__date" datetime="<?= e(date('Y-m-d', strtotime($item['published_at']))) ?>">
                                <?= e($itemDate) ?>
                            </time>
                        <?php endif; ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
