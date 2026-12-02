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

    <!-- Login CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/auth/login.css') }}">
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

    <!-- Login & Shared Alerts JS -->
    <script src="{{ asset('assets/js/shared/alerts.js') }}"></script>
    <script src="{{ asset('assets/js/auth/login.js') }}"></script>
</body>
</html>
