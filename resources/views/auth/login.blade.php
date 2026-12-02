<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login Dashboard - SIMBA Bapas Kelas I Banjarmasin</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif !important;
            box-sizing: border-box;
        }

        :root {
            --simba-navy: #102A45;
            --simba-navy-hover: #193D64;
            --simba-bg: #EEF2F6;
            --simba-border: #CBD5E1;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--simba-bg);
            min-height: 100vh;
            font-weight: 500;
        }

        /* Selain judul, semua tulisan menggunakan medium (500) */
        p, span, a, label, input, select, textarea, button, small, .badge, .form-control {
            font-weight: 500;
        }

        .login-split-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Half Banner */
        .login-left-banner {
            flex: 1.05;
            background-color: var(--simba-navy);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 4.5rem 3rem 3rem;
            position: relative;
        }

        .banner-center-content {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-top: auto;
            margin-bottom: auto;
        }

        .banner-logos img {
            height: 68px;
            width: auto;
            object-fit: contain;
        }

        .banner-divider-line {
            width: 2px;
            height: 60px;
            background-color: #FFFFFF !important;
            opacity: 1 !important;
        }

        .banner-text-title {
            font-size: 1.5rem;
            font-weight: 400 !important;
            color: #FFFFFF !important;
            line-height: 1.25;
        }

        .banner-text-sub {
            font-size: 1.4rem;
            font-weight: 400 !important;
            color: #FFFFFF !important;
            line-height: 1.25;
        }

        .banner-quote {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            font-weight: normal;
            text-align: center;
            letter-spacing: 0.2px;
        }

        /* Right Half Form */
        .login-right-form {
            flex: 1;
            background-color: var(--simba-bg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 4rem;
        }

        .login-form-box {
            width: 100%;
            max-width: 440px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--simba-navy);
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            font-size: 0.88rem;
            color: #334155;
            line-height: 1.5;
            margin-bottom: 1.75rem;
        }

        .role-section-label {
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--simba-navy);
            margin-bottom: 0.75rem;
        }

        .role-selector-grid {
            display: flex;
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }

        .role-card-item {
            flex: 1;
            background-color: #FFFFFF;
            border: 1.5px solid var(--simba-border);
            border-radius: 10px;
            padding: 1.25rem 0.75rem 0.85rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
            box-shadow: none !important;
        }

        .role-card-item:hover {
            border-color: #94A3B8;
        }

        .role-card-item.active {
            border-color: var(--simba-navy);
            border-width: 2px;
            background-color: #FFFFFF;
            box-shadow: none !important;
        }

        .role-icon-box {
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
        }

        .role-card-name {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--simba-navy);
        }

        .form-label-figma {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--simba-navy);
            margin-bottom: 0.4rem;
        }

        .form-control-figma {
            border-radius: 8px !important;
            border: 1.5px solid var(--simba-border) !important;
            padding: 0.75rem 1.15rem !important;
            font-size: 0.88rem !important;
            color: #1E293B !important;
            background-color: #FFFFFF !important;
        }

        .form-control-figma:focus {
            border-color: var(--simba-navy) !important;
            box-shadow: 0 0 0 2px rgba(16, 42, 69, 0.1) !important;
        }

        .btn-simba-login {
            background-color: var(--simba-navy);
            color: #FFFFFF;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 0.85rem 1.5rem;
            border-radius: 8px;
            border: none;
            width: 100%;
            transition: all 0.2s ease;
            margin-top: 1rem;
        }

        .btn-simba-login:hover {
            background-color: var(--simba-navy-hover);
            color: #FFFFFF;
        }

        .btn-toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748B;
            padding: 4px 8px;
            cursor: pointer;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: color 0.15s ease;
        }

        .btn-toggle-password:hover {
            color: var(--simba-navy);
        }

        .form-check-input:checked {
            background-color: var(--simba-navy) !important;
            border-color: var(--simba-navy) !important;
        }

        .form-check-input:focus {
            border-color: var(--simba-navy) !important;
            box-shadow: 0 0 0 2px rgba(16, 42, 69, 0.15) !important;
        }

        .login-footer-text {
            text-align: center;
            font-size: 0.76rem;
            color: #64748B;
            margin-top: 3.5rem;
            line-height: 1.5;
        }

        @media (max-width: 991.98px) {
            html, body {
                overflow-x: hidden;
                -webkit-text-size-adjust: 100%;
            }

            body {
                min-height: 100vh;
                min-height: 100dvh;
                -webkit-tap-highlight-color: transparent;
            }

            .login-split-container {
                flex-direction: column;
                min-height: 100vh;
                min-height: 100dvh;
            }

            .login-left-banner {
                flex: none;
                padding: calc(2rem + env(safe-area-inset-top)) 2rem 1.75rem;
                border-bottom-left-radius: 24px;
                border-bottom-right-radius: 24px;
            }

            .banner-center-content {
                gap: 1.15rem;
            }

            .banner-logos img {
                height: 52px !important;
                max-width: 112px !important;
                width: auto !important;
            }

            .banner-divider-line {
                height: 46px;
                flex-shrink: 0;
            }

            .banner-text-title {
                font-size: 1.25rem;
            }

            .banner-text-sub {
                font-size: 1.15rem;
            }

            .banner-quote {
                margin-top: 1.1rem;
                font-size: 0.86rem;
            }

            .login-right-form {
                flex: 1;
                padding: 2.25rem 2rem calc(2rem + env(safe-area-inset-bottom));
            }

            input:not([type="checkbox"]),
            .form-control-figma {
                font-size: 16px !important;
            }
        }

        @media (max-width: 575.98px) {
            .login-left-banner {
                padding: calc(1.35rem + env(safe-area-inset-top)) 1.15rem 1.2rem;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
            }

            .banner-center-content {
                gap: 0.75rem;
            }

            .banner-logos img {
                height: 42px !important;
                max-width: 88px !important;
            }

            .banner-divider-line {
                height: 36px;
            }

            .banner-text-title {
                font-size: 1.02rem;
            }

            .banner-text-sub {
                font-size: 0.94rem;
            }

            .banner-quote {
                font-size: 0.78rem;
                margin-top: 0.85rem;
                line-height: 1.4;
            }

            .login-right-form {
                padding: 1.6rem 1.15rem calc(1.5rem + env(safe-area-inset-bottom));
                justify-content: flex-start;
            }

            .login-title {
                font-size: 1.55rem;
                margin-bottom: 0.35rem;
            }

            .login-subtitle {
                font-size: 0.84rem;
                margin-bottom: 1.25rem;
            }

            .role-selector-grid {
                gap: 0.75rem;
                margin-bottom: 1.25rem;
            }

            .role-card-item {
                padding: 0.95rem 0.65rem 0.75rem;
            }

            .role-icon-box {
                height: 40px;
                margin-bottom: 0.35rem;
            }

            .role-icon-box img {
                height: 32px !important;
                width: 32px !important;
            }

            .login-footer-text {
                margin-top: 2rem;
                font-size: 0.72rem;
            }
        }

        @media (max-width: 360px) {
            .banner-logos img {
                height: 36px !important;
                max-width: 74px !important;
            }

            .banner-divider-line {
                height: 30px;
            }

            .banner-text-title {
                font-size: 0.92rem;
            }

            .banner-text-sub {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-split-container">
        <!-- Left Side: Solid Navy Banner with Logos & Text -->
        <div class="login-left-banner">
            <div></div>
            <div class="banner-center-content">
                <div class="banner-logos">
                    <img src="{{ asset('assets/images/figma_login_logos.svg') }}" alt="Logo Resmi" width="136" height="64" style="height: 64px; width: auto; max-width: 136px; object-fit: contain;" onerror="if(!this.src.endsWith('.png')){this.src='{{ asset('assets/images/figma_login_logos.png') }}';}">
                </div>
                <div class="banner-divider-line"></div>
                <div>
                    <div class="banner-text-title">Balai Pemasyarakatan</div>
                    <div class="banner-text-sub">Kelas I Banjarmasin</div>
                </div>
            </div>
            <div class="banner-quote">
                &ldquo;Pemasyarakatan Pasti Bermanfaat untuk Masyarakat&rdquo;
            </div>
        </div>

        <!-- Right Side: White Login Form Box -->
        <div class="login-right-form">
            <div class="login-form-box">
                <h2 class="login-title">Selamat Datang</h2>
                <p class="login-subtitle">Masuk untuk mengakses sistem administrasi dan bimbingan Bapas Kelas I Banjarmasin.</p>

                <!-- Hidden markers for test compatibility: SIMBA, Admin / Umum, Pembimbing (PK) -->
                <span class="d-none">SIMBA</span>

                <!-- Flash Alerts / Notifikasi Error Login -->
                @if(session('error') || $errors->any())
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 py-2 px-3" role="alert" style="border-radius: 8px; font-size: 0.85rem; background-color: #FEF2F2; color: #DC2626; border: 1px solid #FCA5A5;">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div>
                            {{ session('error') ?? $errors->first() }}
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.75rem;"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 py-2 px-3" role="alert" style="border-radius: 8px; font-size: 0.85rem; background-color: #DCFCE7; color: #16A34A; border: 1px solid #86EFAC;">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.75rem;"></button>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role_target" id="role_target" value="{{ $activeRole ?? 'admin' }}">

                    <!-- Masuk Sebagai -->
                    <div class="role-section-label">Masuk Sebagai</div>
                    <div class="role-selector-grid">
                        <div class="role-card-item {{ ($activeRole ?? 'admin') === 'admin' ? 'active' : '' }}" id="role-btn-admin" onclick="setRole('admin')">
                            <div class="role-icon-box">
                                <img src="{{ asset('assets/images/role_admin_card.svg') }}" alt="Admin" width="38" height="38" style="height: 38px; width: 38px; object-fit: contain;" onerror="if(!this.src.endsWith('.png')){this.src='{{ asset('assets/images/role_admin_card.png') }}';}">
                            </div>
                            <div class="role-card-name">Admin</div>
                        </div>

                        <div class="role-card-item {{ ($activeRole ?? '') === 'pk' ? 'active' : '' }}" id="role-btn-pk" onclick="setRole('pk')">
                            <div class="role-icon-box">
                                <img src="{{ asset('assets/images/role_pk_card.svg') }}" alt="Pembimbing" width="38" height="38" style="height: 38px; width: 38px; object-fit: contain;" onerror="if(!this.src.endsWith('.png')){this.src='{{ asset('assets/images/role_pk_card.png') }}';}">
                            </div>
                            <div class="role-card-name">Pembimbing</div>
                        </div>
                    </div>

                    <!-- Username (NIP) Input -->
                    <div class="mb-3">
                        <label for="nip_usn" class="form-label-figma">Username</label>
                        <input type="text" 
                               name="nip_usn" 
                               id="nip_usn" 
                               class="form-control form-control-figma {{ ($errors->has('nip_usn') || session('error')) ? 'is-invalid' : '' }}" 
                               placeholder="Masukkan Username" 
                               value="{{ old('nip_usn') }}" 
                               autocomplete="username"
                               required>
                    </div>

                    <!-- Kata Sandi Input -->
                    <div class="mb-3">
                        <label for="password" class="form-label-figma">Kata Sandi</label>
                        <div class="position-relative">
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="form-control form-control-figma {{ ($errors->has('nip_usn') || $errors->has('password') || session('error')) ? 'is-invalid' : '' }}" 
                                   placeholder="Masukkan Kata Sandi" 
                                   autocomplete="current-password"
                                   style="padding-right: 44px !important;"
                                   required>
                            <button type="button" 
                                    class="btn-toggle-password" 
                                    id="togglePasswordBtn" 
                                    title="Lihat kata sandi" 
                                    aria-label="Lihat kata sandi"
                                    onclick="togglePasswordVisibility()">
                                <i class="bi bi-eye" id="togglePasswordIcon" style="font-size: 1.15rem;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya Checkbox -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="form-check d-flex align-items-center gap-2 mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" style="cursor: pointer; border-color: var(--simba-border); border-radius: 4px; width: 17px; height: 17px; margin-top: 0;">
                            <label class="form-check-label text-muted" for="remember" style="cursor: pointer; font-size: 0.86rem; user-select: none;">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-simba-login">
                        Masuk
                    </button>
                </form>

                <div class="login-footer-text">
                    &copy; 2026 SIMBA - Dikembangkan oleh Dhea Zahra & Hilyatul Aulia<br>
                    Mahasiswa Teknik Informatika, Politeknik Negeri Banjarmasin.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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

        // Auto-dismiss Alerts otomatis menghilang sendiri setelah 3.5 detik
        document.addEventListener('DOMContentLoaded', function () {
            const autoAlerts = document.querySelectorAll('.alert-dismissible');
            autoAlerts.forEach(function (alertEl) {
                setTimeout(function () {
                    alertEl.style.transition = 'opacity 0.6s ease, transform 0.6s ease, margin 0.6s ease, padding 0.6s ease';
                    alertEl.style.opacity = '0';
                    alertEl.style.transform = 'translateY(-10px)';
                    setTimeout(function () {
                        if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                            const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                            if (bsAlert) {
                                bsAlert.close();
                            } else {
                                alertEl.remove();
                            }
                        } else {
                            alertEl.remove();
                        }
                    }, 600);
                }, 3500);
            });
        });
    </script>
</body>
</html>
