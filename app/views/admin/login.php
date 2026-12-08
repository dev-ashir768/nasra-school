<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="admin-login-card w-full max-w-md rounded-2xl border border-primary/10 bg-white p-8 shadow-lg sm:p-10">
        <div class="text-center">
            <img
                src="<?= asset('images/branding/logo.webp') ?>"
                alt="Nasra School"
                width="72"
                height="72"
                class="mx-auto h-[4.5rem] w-[4.5rem] rounded-full object-cover"
            >
            <h1 class="mt-6 font-display text-2xl font-bold tracking-tight text-primary">Nasra School Admin</h1>
            <p class="mt-2 text-sm text-ink-muted">Sign in to manage form submissions</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-5" method="post" action="<?= e(base_url('admin/login')) ?>" novalidate>
            <?= csrf_field() ?>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input"
                    autocomplete="username"
                    required
                    value="<?= e($email ?? '') ?>"
                >
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-full justify-center">Sign in</button>
        </form>
    </div>
</div>