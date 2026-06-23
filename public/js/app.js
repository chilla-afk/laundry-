// === Langkah Hijau — app.js ===

// Header scroll effect
(function () {
    const header = document.getElementById('siteHeader');
    if (!header) return;
    window.addEventListener('scroll', function () {
        header.classList.toggle('scrolled', window.scrollY > 20);
    });
})();

// Mobile nav toggle
(function () {
    const toggle = document.getElementById('navToggle');
    const nav    = document.getElementById('mainNav');
    if (!toggle || !nav) return;
    toggle.addEventListener('click', function () {
        const isOpen = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    });
    // Tutup nav jika klik di luar
    document.addEventListener('click', function (e) {
        if (!toggle.contains(e.target) && !nav.contains(e.target)) {
            nav.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    });
})();

// Admin sidebar toggle (mobile)
(function () {
    const toggle   = document.getElementById('sidebarToggle');
    const sidebar  = document.getElementById('adminSidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const closeBtn = document.getElementById('sidebarClose');
    if (!toggle || !sidebar) return;

    function openSidebar() {
        sidebar.classList.remove('admin-sidebar--hidden');
        if (overlay) overlay.classList.add('sidebar-overlay--visible');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('admin-sidebar--hidden');
        if (overlay) overlay.classList.remove('sidebar-overlay--visible');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('admin-sidebar--hidden')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Tutup dengan ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !sidebar.classList.contains('admin-sidebar--hidden')) {
            closeSidebar();
        }
    });
})();

// Auto-remove flash messages setelah 5 detik
(function () {
    document.querySelectorAll('.flash').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 5000);
    });
})();

// Animate numbers di stat cards (hero)
(function () {
    const statValues = document.querySelectorAll('.stat-card__value');
    if (!statValues.length) return;
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeUp 0.5s ease forwards';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    statValues.forEach(function (el) { observer.observe(el); });
})();

// Smooth animate quota bars
(function () {
    const bars = document.querySelectorAll('.quota-bar__fill');
    if (!bars.length) return;
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const target = entry.target;
                const width  = target.style.width;
                target.style.width = '0';
                requestAnimationFrame(function () {
                    target.style.transition = 'width 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    target.style.width = width;
                });
                observer.unobserve(target);
            }
        });
    }, { threshold: 0.1 });
    bars.forEach(function (bar) { observer.observe(bar); });
})();
