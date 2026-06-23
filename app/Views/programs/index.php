<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>

<section class="page-header">
    <div class="container">
        <p class="section-tag">Layanan</p>
        <h1 class="page-header__title">Layanan Laundry Hijau</h1>
        <p class="page-header__desc">Pilih layanan yang sesuai kebutuhan Anda: cuci kiloan, setrika finishing, express, dan dry clean.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="programs-grid">
            <?php foreach ($programs as $program): ?>
                <article class="program-card">
                    <div class="program-card__header">
                        <span class="program-badge program-badge--<?= strtolower(str_replace(' ', '-', $program['category'])) ?>"><?= esc($program['category']) ?></span>
                        <span><?= esc($program['date']) ?></span>
                    </div>
                    <h2 class="program-card__title"><?= esc($program['title']) ?></h2>
                    <p class="program-card__desc"><?= esc($program['desc']) ?></p>
                    <div class="program-card__meta">
                        <span>Kuota: <?= esc($program['quota']) ?></span>
                        <span>Terisi: <?= esc($program['filled']) ?></span>
                        <span><?= esc($program['badge']) ?></span>
                    </div>
                    <div class="program-card__footer">
                        <a href="<?= base_url('blog') ?>" class="btn btn--outline btn--sm">Lihat Detail</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?= $this->endSection() ?>

