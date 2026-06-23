<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Langkah Hijau') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="shortcut icon" href="<?= base_url('favicon.svg') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->include('components/header') ?>

    <main class="main-content">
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

        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('components/footer') ?>

    <script src="<?= base_url('js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
