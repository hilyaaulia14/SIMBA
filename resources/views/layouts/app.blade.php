<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#102A45">
    <title>@yield('title', 'SIMBA') - Bapas Kelas I Banjarmasin</title>

    <!-- Google Fonts: Poppins (Mandatory) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SIMBA Layout CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/layouts/app.css') }}">
    @yield('styles')
</head>
<body>

    <!-- 1. Top Navbar Header -->
    <header id="topbar-header">
        <div class="d-flex align-items-center gap-3 header-left-group">
            <button class="btn btn-sm text-white d-lg-none p-0" id="sidebarToggleBtn" aria-label="Toggle Menu" aria-expanded="false">
                <i class="bi bi-list fs-3"></i>
            </button>
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('pk.dashboard') }}" class="header-brand">
                <div class="logos-container">
                    <img src="{{ asset('assets/images/figma_login_logos.svg') }}" alt="Logo Resmi" class="brand-logo" width="90" height="42" style="height: 42px; width: auto; max-width: 95px; object-fit: contain;" onerror="if(!this.src.endsWith('.png')){this.src='{{ asset('assets/images/figma_login_logos.png') }}';}">
                </div>
                <div class="brand-divider"></div>
                <div class="brand-titles">
                    <span class="brand-title-main">Balai Pemasyarakatan</span>
                    <span class="brand-title-sub">Kelas I Banjarmasin</span>
                </div>
            </a>
        </div>

        <div class="header-user-info">
            <div class="header-user-details d-none d-sm-block">
                <div class="header-user-name">
                    {{ Auth::user()->nama_pegawai }}
                </div>
                <div class="header-user-role">
                    {{ Auth::user()->role->nama_role ?? (Auth::user()->isAdmin() ? 'Admin' : 'Pembimbing Kemasyarakatan') }}
                </div>
            </div>
            <div class="dropdown">
                <button class="btn p-0 border-0" data-bs-toggle="dropdown" aria-expanded="false">
                    @if(Auth::user()->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists(Auth::user()->foto))
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Avatar" class="header-avatar-circle" style="object-fit: cover;">
                    @else
                        <div class="header-avatar-circle">
                            {{ Auth::user()->initials }}
                        </div>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="border-radius: 12px; font-size: 0.85rem;">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark">{{ Auth::user()->nama_pegawai }}</div>
                            <small class="text-muted">NIP: {{ Auth::user()->nip_usn }}</small>
                        </div>
                    </li>
                    <li>
                        @if(Auth::user()->isAdmin())
                            <a class="dropdown-item py-2" href="{{ route('admin.profile.index') }}">
                                <i class="bi bi-person me-2 text-primary"></i> Profil Saya
                            </a>
                        @else
                            <a class="dropdown-item py-2" href="{{ route('pk.profile.index') }}">
                                <i class="bi bi-person me-2 text-primary"></i> Profil Saya
                            </a>
                        @endif
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar Sistem
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- 2. Sidebar Navigation -->
    <aside id="simba-sidebar">
        <div>
            <div class="sidebar-section-label">Menu Utama</div>
            <nav class="sidebar-nav">
                @if(Auth::user()->isAdmin())
                    <!-- Admin Menu Items -->
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/dashboard.svg') }}" class="sidebar-icon" alt="Dashboard" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.surat-masuk.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.surat-masuk.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/surat_masuk.svg') }}" class="sidebar-icon" alt="Surat Masuk" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Surat Masuk</span>
                    </a>
                    <a href="{{ route('admin.surat-keluar.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.surat-keluar.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/surat_keluar.svg') }}" class="sidebar-icon" alt="Surat Keluar" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Surat Keluar</span>
                    </a>
                    <a href="{{ route('admin.profile.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/profil.svg') }}" class="sidebar-icon" alt="Profil" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Profil</span>
                    </a>
                @else
                    <!-- PK Menu Items -->
                    <a href="{{ route('pk.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('pk.dashboard') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/dashboard.svg') }}" class="sidebar-icon" alt="Dashboard" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('pk.klien.index') }}" class="sidebar-nav-item {{ request()->routeIs('pk.klien.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/data_klien.svg') }}" class="sidebar-icon" alt="Data Klien" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Data Klien</span>
                    </a>
                    <a href="{{ route('pk.atur-jadwal.index') }}" class="sidebar-nav-item {{ request()->routeIs('pk.atur-jadwal.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/jam.svg') }}" class="sidebar-icon" alt="Buat Jadwal" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Buat Jadwal</span>
                    </a>
                    <a href="{{ route('pk.jadwal.index') }}" class="sidebar-nav-item {{ request()->routeIs('pk.jadwal.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/jadwal_bimbingan.svg') }}" class="sidebar-icon" alt="Jadwal Bimbingan" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Jadwal Bimbingan</span>
                    </a>
                    <a href="{{ route('pk.kehadiran.index') }}" class="sidebar-nav-item {{ request()->routeIs('pk.kehadiran.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/kehadiran.svg') }}" class="sidebar-icon" alt="Bukti Kehadiran" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Bukti Kehadiran</span>
                    </a>
                    <a href="{{ route('pk.profile.index') }}" class="sidebar-nav-item {{ request()->routeIs('pk.profile.*') ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/profil.svg') }}" class="sidebar-icon" alt="Profil" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                        <span>Profil</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <img src="{{ asset('assets/images/logout.svg') }}" class="sidebar-icon" alt="Keluar" width="22" height="22" onerror="if(!this.src.endsWith('.png')){this.src=this.src.replace('.svg', '.png');}">
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>
    <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

    <!-- 3. Main Content Container -->
    <main id="content-wrapper">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="border-radius: 12px; font-size: 0.86rem; background-color: #DCFCE7; color: #16A34A;">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="border-radius: 12px; font-size: 0.86rem; background-color: #FEE2E2; color: #DC2626;">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; font-size: 0.86rem; background-color: #FEE2E2; color: #DC2626;">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span class="fw-semibold">Terdapat kesalahan pada input:</span>
                </div>
                <ul class="mb-0 ps-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SIMBA Core & Shared JS -->
    <script src="{{ asset('assets/js/shared/alerts.js') }}"></script>
    <script src="{{ asset('assets/js/layouts/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
