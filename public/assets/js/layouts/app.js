// Mobile Sidebar Toggle
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('simba-sidebar');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');

    if (sidebarToggleBtn && sidebar) {
        sidebarToggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }
});
