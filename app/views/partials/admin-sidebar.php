<?php
$nav = [
    ['path' => 'admin', 'label' => 'Dashboard', 'icon' => 'fa-gauge-high'],
    ['path' => 'admin/contacts', 'label' => 'Contacts', 'icon' => 'fa-envelope'],
    ['path' => 'admin/careers', 'label' => 'Careers', 'icon' => 'fa-briefcase'],
    ['path' => 'admin/calendar', 'label' => 'Activities Calendar', 'icon' => 'fa-calendar-days'],
    ['path' => 'admin/blog', 'label' => 'Blog', 'icon' => 'fa-newspaper'],
    ['path' => 'admin/alumni', 'label' => 'Alumni', 'icon' => 'fa-graduation-cap'],
    ['path' => 'admin/giving', 'label' => 'Giving', 'icon' => 'fa-hand-holding-heart'],
];
?>
<aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">
    <div class="admin-sidebar__brand">
        <a href="<?= e(base_url('admin')) ?>" class="admin-sidebar__brand-link">
            <img
                src="<?= asset('images/branding/logo.webp') ?>"
                alt=""
                width="40"
                height="40"
                class="admin-sidebar__logo"
            >
            <span class="admin-sidebar__brand-text">
                <span class="admin-sidebar__school">Nasra School</span>
                <span class="admin-sidebar__badge">Admin</span>
            </span>
        </a>
    </div>

    <nav class="admin-sidebar__nav">
        <ul class="admin-sidebar__list">
            <?php foreach ($nav as $item): ?>
                <?php
                $itemPath = '/' . trim($item['path'], '/');
                $current = Router::currentPath();
                $active = is_active($item['path'])
                    || ($itemPath !== '/admin' && strpos($current, $itemPath . '/') === 0);
                ?>
                <li>
                    <a
                        href="<?= e(base_url($item['path'])) ?>"
                        class="admin-sidebar__link<?= $active ? ' is-active' : '' ?>"
                        <?= $active ? ' aria-current="page"' : '' ?>
                    >
                        <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="admin-sidebar__footer">
        <a href="<?= e(base_url()) ?>" class="admin-sidebar__ext-link" target="_blank" rel="noopener noreferrer">
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            View site
        </a>
    </div>
</aside>