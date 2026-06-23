<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <span class="sidebar-logo__icon">🌿</span>
            <span class="sidebar-logo__text">Langkah Hijau</span>
        </div>
        <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <span>×</span>
        </button>
    </div>

    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin') ?>" class="sidebar-link <?= ($page ?? '') === 'dashboard' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">📊</span>
                    <span class="sidebar-link__text">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin/members') ?>" class="sidebar-link <?= ($page ?? '') === 'members' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">👥</span>
                    <span class="sidebar-link__text">Anggota</span>
                </a>
            </li>
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin/activities') ?>" class="sidebar-link <?= ($page ?? '') === 'activities' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">📅</span>
                    <span class="sidebar-link__text">Aktivitas</span>
                </a>
            </li>
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin/programs') ?>" class="sidebar-link <?= ($page ?? '') === 'programs' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">🌿</span>
                    <span class="sidebar-link__text">Program</span>
                </a>
            </li>
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin/blog') ?>" class="sidebar-link <?= ($page ?? '') === 'blog' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">📝</span>
                    <span class="sidebar-link__text">Blog</span>
                </a>
            </li>
            <li class="sidebar-menu__item">
                <a href="<?= base_url('admin/settings') ?>" class="sidebar-link <?= ($page ?? '') === 'settings' ? 'sidebar-link--active' : '' ?>">
                    <span class="sidebar-link__icon">⚙️</span>
                    <span class="sidebar-link__text">Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user__avatar">
                <?= esc(session()->get('avatar') ?? 'A') ?>
            </div>
            <div class="sidebar-user__info">
                <div class="sidebar-user__name"><?= esc(session()->get('name') ?? 'Admin') ?></div>
                <div class="sidebar-user__role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>