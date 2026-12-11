<?php
$pageTitle = e(($title ?? 'Admin') . ' | Nasra School');
$adminUser = $admin ?? Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?></title>
    <meta name="theme-color" content="#004D26">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('images/branding/favicon-32.png') ?>">
    <link rel="apple-touch-icon" href="<?= asset('images/branding/apple-touch-icon.png') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://code.jquery.com">

    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Montserrat:wght@700;800;900&family=Source+Sans+3:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Montserrat:wght@700;800;900&family=Source+Sans+3:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    </noscript>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= e(asset('js/tailwind-config.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <?php partial('styles'); ?>
    <!-- DataTables after Tailwind so theme wins over CDN preflight -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="min-h-screen bg-surface-soft font-sans text-ink antialiased" data-base-url="<?= e(rtrim(base_url(), '/')) ?>">
    <div class="admin-shell" id="admin-shell">
        <?php partial('admin-sidebar'); ?>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar__start">
                    <button type="button" class="admin-sidebar-toggle" id="admin-sidebar-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="admin-sidebar">
                        <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    </button>
                    <h1 class="admin-topbar__title"><?= e($title ?? 'Admin') ?></h1>
                </div>
                <div class="admin-topbar__end">
                    <?php if ($adminUser): ?>
                        <span class="admin-topbar__user hidden text-sm text-muted sm:inline">
                            <i class="fa-regular fa-user mr-1" aria-hidden="true"></i>
                            <?= e($adminUser['name']) ?>
                        </span>
                    <?php endif; ?>
                    <form method="post" action="<?= e(base_url('admin/logout')) ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="admin-logout-btn">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                <?= $content ?>
            </main>
        </div>
    </div>

    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script defer src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/moment@2.30.1/moment.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <?php if (!empty($loadTinyMce)): ?>
    <script defer src="https://cdn.jsdelivr.net/npm/tinymce@7.6.0/tinymce.min.js" referrerpolicy="origin"></script>
    <?php endif; ?>
    <script defer src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>