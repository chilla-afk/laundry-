<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>

<section class="page-header">
    <div class="container">
        <p class="section-tag">Blog</p>
        <h1 class="page-header__title">Artikel</h1>
        <p class="page-header__desc">Baca cerita lengkap dan insight dari tim Langkah Hijau.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-card">
            <h2 class="admin-card__title">Artikel ID: <?= esc($id) ?></h2>
            <p class="section-desc">Detail artikel akan ditampilkan di sini. Untuk sekarang, ini adalah halaman dummy berdasarkan ID artikel.</p>
            <a href="<?= base_url('blog') ?>" class="btn btn--outline btn--sm">Kembali ke Blog</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>