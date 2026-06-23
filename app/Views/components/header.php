<header class="site-header" id="siteHeader">
    <div class="container">
        <a href="<?= base_url('/') ?>" class="logo">
            <span class="logo__icon">
                <img src="<?= base_url('logo.svg') ?>" alt="Langkah Hijau Logo" width="32" height="32">
            </span>
            <span class="logo__text">Laundry <strong>Hijau</strong></span>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?= base_url('/') ?>" class="nav-link <?= ($page ?? '') === 'home' ? 'nav-link--active' : '' ?>">Beranda</a>
            <a href="<?= base_url('/about') ?>" class="nav-link <?= ($page ?? '') === 'about' ? 'nav-link--active' : '' ?>">Tentang</a>
            <a href="<?= base_url('/programs') ?>" class="nav-link <?= ($page ?? '') === 'programs' ? 'nav-link--active' : '' ?>">Layanan</a>
            <a href="<?= base_url('/blog') ?>" class="nav-link <?= ($page ?? '') === 'blog' ? 'nav-link--active' : '' ?>">Tips Laundry</a>
            <a href="<?= base_url('/login') ?>" class="btn btn--outline btn--sm">Login Admin</a>
        </nav>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
