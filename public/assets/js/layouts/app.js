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

    // Prevent double-submission or invalid action on delete confirmation forms
    document.querySelectorAll('form[id^="formDelete"]').forEach((form) => {
        form.addEventListener('submit', function (e) {
            const action = form.getAttribute('action') || '';
            if (!action || action.endsWith('/undefined') || form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }
        });
    });
});

function openDeleteConfirmationModal(formId, modalId, fallbackBaseUrl, id) {
    const form = document.getElementById(formId);
    if (!form || !id) return;

    const baseUrl = form.dataset.baseUrl || fallbackBaseUrl;
    form.action = `${baseUrl}/${id}`;
    form.dataset.submitting = 'false';

    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = false;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById(modalId));
    modal.show();
}
