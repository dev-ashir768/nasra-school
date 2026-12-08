<?php
$heading = $heading ?? 'Coming soon';
$message = $message ?? '';
?>

<section class="admin-panel admin-coming-soon">
    <div class="admin-coming-soon__inner">
        <p class="admin-coming-soon__icon" aria-hidden="true">
            <i class="fa-regular fa-folder-open"></i>
        </p>
        <h2 class="admin-coming-soon__heading"><?= e($heading) ?></h2>
        <?php if ($message !== ''): ?>
            <p class="admin-coming-soon__message"><?= e($message) ?></p>
        <?php endif; ?>
    </div>
</section>