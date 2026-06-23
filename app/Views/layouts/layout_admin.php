<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Langkah Hijau') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="shortcut icon" href="<?= base_url('favicon.svg') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body class="body--admin">
    <div class="admin-wrapper">
        <?= $this->include('components/sidebar') ?>

        <div class="admin-main">
            <!-- Top bar -->
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <span></span><span></span><span></span>
                </button>
                <div class="admin-topbar__right">
                    <a href="<?= base_url('/') ?>" class="topbar-link" target="_blank">🌐 Lihat Website</a>
                    <div class="topbar-avatar">
                        <?= esc(session()->get('avatar') ?? 'A') ?>
                    </div>
                    <span class="topbar-name"><?= esc(session()->get('name') ?? 'Admin') ?></span>
                    <a href="<?= base_url('logout') ?>" class="topbar-logout">Keluar</a>
                </div>
            </header>

            <!-- Flash messages -->
            <div class="admin-flash-area">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="flash flash--success">
                        <span>✓</span> <?= session()->getFlashdata('success') ?>
                        <button class="flash__close" onclick="this.parentElement.remove()">×</button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="flash flash--error">
                        <span>⚠</span> <?= session()->getFlashdata('error') ?>
                        <button class="flash__close" onclick="this.parentElement.remove()">×</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Content area -->
            <div class="admin-content">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="<?= base_url('js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
