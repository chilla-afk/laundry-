<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>

<section class="page-header">
    <div class="container">
        <p class="section-tag">Tentang</p>
        <h1 class="page-header__title">Laundry Hijau: Bersih, Rapi, dan Tahan Lama</h1>
        <p class="page-header__desc">Kami membantu Anda merawat pakaian dengan proses yang rapi, hasil bersih, dan wangi yang lebih tahan lama.</p>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-header">
            <p class="section-tag">Misi</p>
            <h2 class="section-title">Layanan Laundry yang Rapi & Memuaskan</h2>
            <p class="section-desc">Kami fokus pada kualitas proses, kerapian finishing, dan kenyamanan layanan—untuk hasil yang membuat Anda percaya.</p>
        </div>


        <div class="about-story">
            <div class="about-story__text">
                <p>Kami percaya pakaian yang dirawat dengan benar akan lebih awet, lebih nyaman dipakai, dan tetap tampak rapi.</p>
                <p>Karena itu kami menghadirkan proses cuci yang bersih, finishing yang rapi, serta opsi express dan dry clean untuk berbagai kebutuhan.</p>
                <div class="about-values">
                    <div class="value-item">Kualitas Proses</div>
                    <div class="value-item">Finishing Rapi</div>
                    <div class="value-item">Hasil Bersih & Wangi</div>
                    <div class="value-item">Layanan Cepat & Tepat</div>
                </div>
            </div>
            <div class="about-visual-card">
                <div class="about-visual-card__year">2024</div>
                <p class="about-visual-card__text">Sejak awal berdiri, Langkah Hijau terus memperluas jangkauan program dan mengajak lebih banyak generasi muda untuk menjaga lingkungan.</p>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-item__year">2022</div>
                        <div class="timeline-item__text">Pendiri komunitas, peluncuran ekspedisi pertamanya dan program konservasi lokal.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-item__year">2023</div>
                        <div class="timeline-item__text">Perluasan kegiatan ke perlindungan hutan dan edukasi lingkungan di sekolah-sekolah.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-item__year">2024</div>
                        <div class="timeline-item__text">Penguatan komunitas dan kolaborasi program nasional untuk penanaman pohon.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-tag">Tim Kami</p>
            <h2 class="section-title">Penggerak di Balik Langkah Hijau</h2>
        </div>

        <div class="team-grid">
            <?php foreach ($team as $member): ?>
            <div class="team-card">
                <div class="team-card__avatar" style="background: <?= esc($member['color']) ?>;"><?= esc($member['initial']) ?></div>
                <div class="team-card__name"><?= esc($member['name']) ?></div>
                <div class="team-card__role"><?= esc($member['role']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>