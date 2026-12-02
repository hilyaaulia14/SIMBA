// Mobile Sidebar Toggle & Backdrop
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('simba-sidebar');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function setSidebarOpen(isOpen) {
        if (!sidebar) return;
        sidebar.classList.toggle('show', isOpen);
        if (sidebarBackdrop) {
            sidebarBackdrop.classList.toggle('show', isOpen);
        }
        if (sidebarToggleBtn) {
            sidebarToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
        document.body.style.overflow = (isOpen && window.innerWidth < 992) ? 'hidden' : '';
    }

    if (sidebarToggleBtn && sidebar) {
        sidebarToggleBtn.addEventListener('click', () => {
            setSidebarOpen(!sidebar.classList.contains('show'));
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false));
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
            setSidebarOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992 && sidebar && sidebar.classList.contains('show')) {
            setSidebarOpen(false);
        }
    });

    if (sidebar) {
        sidebar.querySelectorAll('.sidebar-nav-item').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    setSidebarOpen(false);
                }
            });
        });
    }
});
