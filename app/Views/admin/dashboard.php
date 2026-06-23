<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>

<div class="page-heading">
    <h1 class="page-heading__title">Dashboard</h1>
    <p class="page-heading__sub">Ringkasan order dan aktivitas Admin Laundry Hijau.</p>
</div>

<!-- Stats Cards -->
<div class="admin-stats-grid">
    <?php foreach ($stats as $s): ?>
    <div class="admin-stat-card" style="--accent: <?= esc($s['color']) ?>">
        <div class="admin-stat-card__icon"><?= $s['icon'] ?></div>
        <div class="admin-stat-card__info">
            <div class="admin-stat-card__value"><?= esc($s['value']) ?></div>
            <div class="admin-stat-card__label"><?= esc($s['label']) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Recent Members -->
<div class="admin-card">
    <div class="admin-card__header">
        <h2 class="admin-card__title">Pelanggan Terbaru</h2>
        <a href="<?= base_url('admin/members') ?>" class="btn btn--sm btn--outline">Lihat Semua</a>
    </div>
    <div class="admin-card__body">
        <ul class="member-list">
            <?php foreach ($recent_members as $m): ?>
            <li class="member-list__item">
                <div class="member-avatar"><?= esc($m['initial']) ?></div>
                <div class="member-info">
                    <span class="member-info__name"><?= esc($m['name']) ?></span>
                    <span class="member-info__time"><?= esc($m['joined']) ?></span>
                </div>
                <span class="member-badge">Baru</span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- Quick Links -->
<div class="admin-quick-links">
    <a href="<?= base_url('admin/members') ?>" class="quick-link">
        <span>👥</span> Kelola Anggota
    </a>
    <a href="<?= base_url('admin/activities') ?>" class="quick-link">
        <span>📋</span> Log Aktivitas
    </a>
    <a href="<?= base_url('admin/settings') ?>" class="quick-link">
        <span>⚙️</span> Pengaturan
    </a>
    <a href="<?= base_url('/') ?>" class="quick-link" target="_blank">
        <span>🌐</span> Lihat Website
    </a>
</div>

<?= $this->endSection() ?>
