<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>

<div class="page-heading">
    <h1 class="page-heading__title">Pengaturan</h1>
    <p class="page-heading__sub">Konfigurasi sistem dan profil admin.</p>
</div>

<div class="admin-card">
    <div class="admin-card__header">
        <h2 class="admin-card__title">Informasi Akun</h2>
    </div>
    <div class="admin-card__body">
        <div class="settings-info">
            <div class="settings-avatar"><?= esc(session()->get('avatar') ?? 'A') ?></div>
            <div class="settings-detail">
                <div class="settings-detail__row">
                    <span class="settings-detail__label">Nama</span>
                    <span class="settings-detail__value"><?= esc(session()->get('name') ?? '-') ?></span>
                </div>
                <div class="settings-detail__row">
                    <span class="settings-detail__label">Username</span>
                    <span class="settings-detail__value"><?= esc(session()->get('username') ?? '-') ?></span>
                </div>
                <div class="settings-detail__row">
                    <span class="settings-detail__label">Role</span>
                    <span class="settings-detail__value"><?= esc(session()->get('role') ?? '-') ?></span>
                </div>
                <div class="settings-detail__row">
                    <span class="settings-detail__label">Sumber Data</span>
                    <span class="settings-detail__value">Data Statis (file PHP)</span>
                </div>
            </div>
        </div>
        <div class="settings-note">
            <strong>Catatan:</strong> Data login bersumber dari file <code>AuthController.php</code> secara statis, tanpa koneksi database.
        </div>
    </div>
</div>

<?= $this->endSection() ?>
