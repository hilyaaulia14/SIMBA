function setRole(role) {
    document.getElementById('role_target').value = role;
    if (role === 'admin') {
        document.getElementById('role-btn-admin').classList.add('active');
        document.getElementById('role-btn-pk').classList.remove('active');
    } else {
        document.getElementById('role-btn-pk').classList.add('active');
        document.getElementById('role-btn-admin').classList.remove('active');
    }
}

// Fitur Lihat / Sembunyikan Password
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    const toggleBtn = document.getElementById('togglePasswordBtn');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
        toggleIcon.style.color = 'var(--simba-navy)';
        toggleBtn.title = 'Sembunyikan kata sandi';
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
        toggleIcon.style.color = '#64748B';
        toggleBtn.title = 'Lihat kata sandi';
    }
}
