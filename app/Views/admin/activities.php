<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>

<div class="page-heading">
    <h1 class="page-heading__title">Log Aktivitas</h1>
    <p class="page-heading__sub">Rekam jejak aktivitas di panel admin.</p>
</div>

<div class="admin-card">
    <div class="admin-card__header">
        <h2 class="admin-card__title">Aktivitas Terbaru</h2>
    </div>
    <div class="admin-card__body">
        <ul class="activity-log">
            <?php foreach ($logs as $log): ?>
            <li class="activity-log__item">
                <div class="activity-log__time"><?= esc($log['time']) ?></div>
                <div class="activity-log__content">
                    <span class="activity-log__user"><?= esc($log['user']) ?></span>
                    <span class="activity-log__action"><?= esc($log['action']) ?></span>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?= $this->endSection() ?>
