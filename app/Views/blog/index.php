<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>

<section class="page-header">
    <div class="container">
        <p class="section-tag">Tips Laundry</p>
        <h1 class="page-header__title">Artikel & Tips Laundry Hijau</h1>
        <p class="page-header__desc">Panduan perawatan pakaian, finishing rapi, dan cara memilih layanan yang tepat.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="blog-grid">
            <?php foreach ($articles as $article): ?>
                <article class="blog-card">
                    <div class="blog-card__image">📷</div>
                    <div class="blog-card__content">
                        <h2 class="blog-card__title"><?= esc($article['title']) ?></h2>
                        <p class="blog-card__excerpt"><?= esc($article['excerpt']) ?></p>
                        <div class="blog-card__meta">
                            <span><?= esc($article['author']) ?></span>
                            <span><?= esc($article['date']) ?></span>
                            <span><?= esc($article['read']) ?></span>
                        </div>
                        <a href="<?= base_url('blog/' . $article['id']) ?>" class="btn btn--outline btn--sm">Baca Selengkapnya</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>