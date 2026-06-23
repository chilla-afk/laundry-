<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>

<div class="page-heading">
    <h1 class="page-heading__title">Kelola Anggota</h1>
    <p class="page-heading__sub">Daftar seluruh anggota komunitas Langkah Hijau.</p>
</div>

<div class="admin-card">
    <div class="admin-card__header">
        <h2 class="admin-card__title">Data Anggota</h2>
        <span class="badge"><?= count($members) ?> anggota</span>
    </div>
    <div class="admin-card__body">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bergabung</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $i => $m): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div class="table-member">
                                <div class="member-avatar member-avatar--sm"><?= esc(substr($m['name'], 0, 1)) ?></div>
                                <?= esc($m['name']) ?>
                            </div>
                        </td>
                        <td><?= esc($m['email']) ?></td>
                        <td><span class="role-badge role-badge--<?= strtolower($m['role']) ?>"><?= esc($m['role']) ?></span></td>
                        <td><?= esc($m['joined']) ?></td>
                        <td>
                            <span class="status-badge status-badge--<?= $m['status'] === 'Aktif' ? 'active' : 'inactive' ?>">
                                <?= esc($m['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
