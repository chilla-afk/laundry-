<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>


<section class="hero">
    <div class="container">
        <div class="hero__content">
            <h1 class="hero__title">Laundry Hijau untuk <span>Cuci Bersih & Wangi Tahan Lama</span></h1>
            <p class="hero__subtitle">Cuci kiloan, setrika finishing, express, hingga dry clean—hasil rapi, cepat, dan sesuai kebutuhan Anda.</p>
            <div class="hero__actions">
                <a href="/programs" class="btn btn--primary btn--lg">Lihat Layanan</a>
                <a href="/about" class="btn btn--outline btn--lg">Tentang Laundry Hijau</a>
            </div>
        </div>
    </div>
</section>

<section class="stats section">
    <div class="container">
        <h2 class="section__title">Keunggulan Kami</h2>
        <div class="stats__grid">
            <?php foreach ($stats as $stat): ?>
                <div class="stat">
                    <div class="stat__icon"><?= $stat['icon'] ?></div>
                    <div class="stat__value"><?= $stat['value'] ?></div>
                    <div class="stat__label"><?= $stat['label'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features section">
    <div class="container">
        <h2 class="section__title">Layanan & Finishing</h2>
        <div class="features__grid">
            <?php foreach ($features as $feature): ?>
                <div class="feature">
                    <div class="feature__icon"><?= $feature['icon'] ?></div>
                    <h3 class="feature__title"><?= esc($feature['title']) ?></h3>
                    <p class="feature__desc"><?= esc($feature['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
