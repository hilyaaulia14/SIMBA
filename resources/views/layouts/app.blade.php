<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMBA') - Bapas Kelas I Banjarmasin</title>

    <!-- Google Fonts: Poppins (Mandatory) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --simba-navy: #0F2A4A;
            --simba-navy-hover: #193D64;
            --simba-bg: #EEF2F6;
            --simba-border: #E2E8F0;
            --simba-text: #0F2A4A;
            --simba-muted: #64748B;
            --topbar-height: 84px;
            --sidebar-width: 320px;
        }

        * {
            font-family: 'Poppins', sans-serif !important;
            box-sizing: border-box;
        }

        body {
            background-color: var(--simba-bg);
            color: var(--simba-text);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-weight: 400;
        }

        /* Tulisan umum menggunakan Poppins Reguler (400) */
        p, span, a, label, input, select, textarea, button, td, li, small, .badge, .form-control {
            font-weight: 400;
        }

        /* Header / Navbar / Nav item / Table header menggunakan medium (500) */
        .sidebar-nav-item, .sidebar-section-label, .btn-simba-primary, .table-simba thead th {
            font-weight: 500;
        }

        /* Judul tetap mempertahankan styling judul (bold) */
        h1, h2, h3, h4, h5, h6,
        .page-title-main,
        .table-card-title,
        .modal-title-figma,
        .metric-card-number {
            font-weight: 700 !important;
        }

        /* -------------------------------------------------------------
           1. Top Navbar Header (#102A45 with Rounded Bottom Corners)
           ------------------------------------------------------------- */
        #topbar-header {
            height: var(--topbar-height);
            background-color: var(--simba-navy);
            color: #FFFFFF;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            padding: 0 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
            box-shadow: none !important;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .header-brand .logos-container img {
            height: 46px;
            width: auto;
            max-width: 105px;
            object-fit: contain;
        }

        .header-brand .brand-divider {
            width: 2px;
            height: 42px;
            background-color: #FFFFFF !important;
            opacity: 1 !important;
            margin: 0 0.35rem;
        }

        .header-brand .brand-titles {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .header-brand .brand-title-main {
            font-size: 1.08rem;
            font-weight: 400 !important;
            color: #FFFFFF !important;
            letter-spacing: 0.2px;
        }

        .header-brand .brand-title-sub {
            font-size: 1.02rem;
            font-weight: 400 !important;
            color: #FFFFFF !important;
            letter-spacing: 0.2px;
        }

        .header-user-info {
            display: flex;
            align-items: center;
            gap: 1.15rem;
        }

        .header-user-details {
            text-align: right;
            line-height: 1.3;
        }

        .header-user-name {
            font-size: 0.92rem;
            font-weight: 500;
            color: #FFFFFF;
        }

        .header-user-role {
            font-size: 0.8rem;
            color: #94A3B8;
            font-weight: 500;
        }

        .header-avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #FFFFFF;
            color: var(--simba-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            text-decoration: none;
            cursor: pointer;
        }

        /* -------------------------------------------------------------
           2. Sidebar Navigation (Pill capsule buttons on #EEF2F6)
           ------------------------------------------------------------- */
        #simba-sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            bottom: 0;
            background-color: var(--simba-bg);
            padding: 2.25rem 1.5rem 1.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1040;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar-section-label {
            font-size: 0.95rem;
            font-weight: bold;
            color: var(--simba-navy);
            margin-bottom: 1.25rem;
            padding-left: 0.5rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .sidebar-nav-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 1rem 1.75rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--simba-navy);
            background-color: #FFFFFF;
            box-shadow: none !important;
            border: none !important;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .sidebar-nav-item:hover {
            color: var(--simba-navy);
            background-color: #F8FAFC;
            box-shadow: none !important;
        }

        .sidebar-nav-item.active {
            background-color: var(--simba-navy);
            color: #FFFFFF !important;
            font-weight: 500;
            box-shadow: none !important;
        }

        .sidebar-nav-item i {
            font-size: 1.15rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-icon {
            position: absolute;
            left: 1.5rem;
            width: 22px;
            height: 22px;
            object-fit: contain;
            display: inline-block;
            vertical-align: middle;
            transition: filter 0.2s ease;
        }

        .sidebar-nav-item.active i {
            color: #FFFFFF;
        }

        .sidebar-nav-item.active .sidebar-icon {
            filter: brightness(0) invert(1);
        }

        .sidebar-nav-item span {
            text-align: center;
            font-weight: 500;
        }

        .sidebar-footer {
            padding-top: 1rem;
        }

        .sidebar-logout-btn {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 54px;
            padding: 0.92rem 1.75rem;
            border-radius: 50px;
            border: none !important;
            background-color: #FFFFFF;
            color: var(--simba-navy);
            font-size: 0.92rem;
            font-weight: 500;
            box-shadow: none !important;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .sidebar-logout-btn .sidebar-icon {
            position: absolute;
            left: 1.5rem;
            width: 22px;
            height: 22px;
            object-fit: contain;
        }

        .sidebar-logout-btn:hover {
            background-color: #FEF2F2;
            color: #DC2626;
            box-shadow: none !important;
        }

        /* -------------------------------------------------------------
           3. Main Content Container
           ------------------------------------------------------------- */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 2.25rem 2.5rem;
            min-height: calc(100vh - var(--topbar-height));
            transition: margin-left 0.3s ease;
        }

        .page-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title-main {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--simba-navy);
            margin-bottom: 0.2rem;
        }

        .page-subtitle-main {
            font-size: 0.92rem;
            font-weight: normal;
            color: #0F2A4A;
            margin-bottom: 0;
        }

        .header-date-badge {
            background-color: #FFFFFF;
            border-radius: 50px;
            padding: 0.55rem 1.25rem;
            border: 1px solid var(--simba-border);
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--simba-navy);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }

        .btn-simba-primary {
            background-color: var(--simba-navy);
            color: #FFFFFF;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.65rem 1.4rem;
            border-radius: 50px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 6px rgba(16, 42, 69, 0.2);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-simba-primary:hover {
            background-color: var(--simba-navy-hover);
            color: #FFFFFF;
        }

        /* -------------------------------------------------------------
           4. Metric Cards (Figma 100% Match)
           ------------------------------------------------------------- */
        .metric-card-figma {
            background-color: #FFFFFF;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            padding: 2.25rem 1.5rem;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .metric-card-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--simba-navy);
            margin-bottom: 0.75rem;
        }

        .metric-card-number {
            font-size: 3.25rem;
            font-weight: 700;
            color: var(--simba-navy);
            line-height: 1;
        }

        /* -------------------------------------------------------------
           5. Table Card & Filter Bar (Figma Exact Style)
           ------------------------------------------------------------- */
        .table-card-figma {
            background-color: #FFFFFF;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-card-header {
            padding: 1.6rem 2.25rem 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--simba-navy);
            margin-bottom: 0.15rem;
        }

        .table-card-subtitle {
            font-size: 0.82rem;
            color: #64748B;
            margin-bottom: 0;
        }

        .table-filter-bar {
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-pill-input {
            border-radius: 50px !important;
            background-color: #FFFFFF !important;
            border: 1px solid var(--simba-border) !important;
            padding: 0.55rem 1.25rem !important;
            font-size: 0.85rem !important;
            color: #334155 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .filter-pill-input:focus {
            border-color: var(--simba-navy) !important;
            box-shadow: 0 0 0 2px rgba(16, 42, 69, 0.1) !important;
        }

        .table-simba {
            margin-bottom: 0;
            width: 100%;
            border-collapse: collapse;
        }

        .table-simba thead th {
            background-color: var(--simba-navy) !important;
            color: #FFFFFF !important;
            font-size: 0.84rem;
            font-weight: 500;
            padding: 1.15rem 1.5rem;
            border: none;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table-simba thead th:first-child,
        .table-simba tbody td:first-child {
            padding-left: 2.25rem !important;
        }

        .table-simba thead th:last-child,
        .table-simba tbody td:last-child {
            padding-right: 2.25rem !important;
        }

        .table-simba tbody td {
            padding: 1.2rem 1.5rem;
            font-size: 0.88rem;
            font-weight: 400 !important;
            color: #1E293B;
            border-top: 1px solid #F1F5F9;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
            background-color: #FFFFFF;
        }

        .table-simba tbody tr:hover td {
            background-color: #F8FAFC;
        }

        /* Action Icon Buttons */
        .btn-action-square {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            font-size: 0.95rem;
            color: var(--simba-navy);
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn-action-square:hover {
            background-color: #F8FAFC;
            border-color: #CBD5E1;
            color: var(--simba-navy);
        }

        .btn-action-square.btn-delete {
            color: #EF4444;
        }
        .btn-action-square.btn-delete:hover {
            background-color: #FEE2E2;
            border-color: #FCA5A5;
            color: #DC2626;
        }

        .btn-action-square img {
            width: 15px;
            height: 15px;
            object-fit: contain;
        }

        /* Hubungi Klien WhatsApp Pill Button (Figma Style) */
        .btn-hubungi-klien {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 13px;
            height: 34px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 50px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            font-size: 0.82rem;
            font-weight: 600;
            color: #0F2A4A;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            line-height: 1;
        }

        .btn-hubungi-klien:hover {
            background-color: #F8FAFC;
            border-color: #CBD5E1;
            color: #0F2A4A;
            box-shadow: 0 2px 6px rgba(15, 42, 74, 0.12);
            transform: translateY(-1px);
        }

        .btn-hubungi-klien:active {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn-hubungi-klien img {
            width: 15px;
            height: 14px;
            object-fit: contain;
        }

        /* Status Pills (Exact Figma) */
        .status-pill-hadir {
            background-color: #DCFCE7;
            color: #16A34A;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .status-pill-terjadwal {
            background-color: #DBEAFE;
            color: #2563EB;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .status-pill-tidak-hadir {
            background-color: #FEE2E2;
            color: #DC2626;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .status-pill-dijadwalkan-ulang {
            background-color: #FFEDD5;
            color: #EA580C;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        /* -------------------------------------------------------------
           6. Modals (Clean Figma Style)
           ------------------------------------------------------------- */
        .modal-content-figma {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            padding: 0.5rem;
        }

        .modal-header-figma {
            padding: 1.5rem 2rem 1rem;
            background-color: #FFFFFF;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .modal-title-figma {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--simba-navy);
            margin-bottom: 0.2rem;
        }

        .modal-subtitle-figma {
            font-size: 0.84rem;
            color: #64748B;
            margin-bottom: 0;
        }

        .form-label-figma {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--simba-navy);
            margin-bottom: 0.4rem;
        }

        .form-control-figma {
            border-radius: 8px !important;
            border: 1px solid #CBD5E1 !important;
            padding: 0.65rem 1rem !important;
            font-size: 0.88rem !important;
            color: #1E293B !important;
        }

        .form-control-figma:focus {
            border-color: var(--simba-navy) !important;
            box-shadow: 0 0 0 2px rgba(16, 42, 69, 0.1) !important;
        }

        .upload-dropzone-figma {
            border: 1.5px solid #CBD5E1;
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.25rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .upload-dropzone-figma:hover {
            border-color: var(--simba-navy);
            background-color: #F8FAFC;
        }

        .modal-footer-figma {
            padding: 1.25rem 2rem;
            background-color: #FFFFFF;
            border-top: 1px solid #F1F5F9;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .btn-figma-cancel {
            background-color: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--simba-navy);
            border-radius: 8px;
            padding: 0.6rem 1.85rem;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .btn-figma-save {
            background-color: var(--simba-navy);
            border: none;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 0.6rem 1.85rem;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .btn-figma-save:hover {
            background-color: var(--simba-navy-hover);
            color: #FFFFFF;
        }

        /* Tombol Preview & Unduh Berkas Sesuai Figma (PreviewDanUnduh.png) */
        .btn-preview-figma {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background-color: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            color: #0F2A4A;
            border-radius: 8px;
            padding: 0.45rem 1.15rem;
            font-size: 0.86rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: none;
        }
        .btn-preview-figma:hover {
            background-color: #F8FAFC;
            border-color: #94A3B8;
            color: #0F2A4A;
        }

        .btn-unduh-figma {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background-color: #0F2A4A;
            border: 1.5px solid #0F2A4A;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 0.45rem 1.15rem;
            font-size: 0.86rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: none;
        }
        .btn-unduh-figma:hover {
            background-color: #193D64;
            border-color: #193D64;
            color: #FFFFFF;
        }

        /* Delete Confirmation Dialog */
        .delete-dialog-badge {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background-color: #FEE2E2;
            color: #EF4444;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.25rem;
            margin-bottom: 1.25rem;
        }

        .delete-dialog-badge img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        /* -------------------------------------------------------------
           7. Pagination Styling (Bootstrap 5 Clean Pill/Button Match)
           ------------------------------------------------------------- */
        .pagination {
            margin-bottom: 0;
            gap: 6px;
            display: inline-flex;
            align-items: center;
        }
        .page-item .page-link {
            color: var(--simba-navy);
            border-radius: 8px !important;
            border: 1px solid #E2E8F0;
            font-size: 0.85rem;
            font-weight: 500;
            min-width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 0.5rem;
            background-color: #FFFFFF;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            text-decoration: none;
        }
        .page-item .page-link:hover {
            background-color: #F8FAFC;
            color: var(--simba-navy);
            border-color: #CBD5E1;
        }
        .page-item.active .page-link {
            background-color: var(--simba-navy) !important;
            border-color: var(--simba-navy) !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 6px rgba(16, 42, 69, 0.25);
            font-weight: 600;
        }
        .page-item.disabled .page-link {
            color: #94A3B8 !important;
            background-color: #FFFFFF !important;
            border-color: #E2E8F0 !important;
            opacity: 0.5;
            cursor: not-allowed;
            box-shadow: none;
        }
        .page-item .page-link i {
            font-size: 0.75rem;
            font-weight: bold;
            -webkit-text-stroke: 0.4px;
        }
        /* Strict constraint on any SVGs inside pagination to prevent giant icons */
        nav svg,
        .pagination svg {
            max-width: 14px !important;
            max-height: 14px !important;
            width: 14px !important;
            height: 14px !important;
            vertical-align: middle;
            display: inline-block;
        }

        /* Mobile & Tablet View (Android, iOS, Tablet - without changing desktop >= 992px) */
        .sidebar-backdrop {
            display: none;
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

            #topbar-header {
                height: calc(72px + env(safe-area-inset-top));
                padding: env(safe-area-inset-top) 1.5rem 0;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
            }

            .header-left-group {
                min-width: 0;
                flex: 1 1 auto;
            }

            .header-brand {
                gap: 0.85rem;
                min-width: 0;
            }

            .header-brand .brand-titles {
                min-width: 0;
            }

            .header-brand .logos-container img,
            .header-brand .brand-logo {
                height: 38px !important;
                max-width: 82px !important;
                width: auto !important;
            }

            .header-brand .brand-divider {
                height: 34px;
                margin: 0 0.15rem;
                flex-shrink: 0;
            }

            .header-brand .brand-title-main {
                font-size: 0.96rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .header-brand .brand-title-sub {
                font-size: 0.9rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .header-user-info {
                flex-shrink: 0;
                gap: 0.85rem;
            }

            .header-avatar-circle {
                width: 42px;
                height: 42px;
                font-size: 0.92rem;
            }

            #simba-sidebar {
                top: calc(72px + env(safe-area-inset-top));
                width: 290px;
                max-width: 84vw;
                padding: 1.5rem 1.15rem calc(1.5rem + env(safe-area-inset-bottom));
                transform: translateX(-100%);
                box-shadow: none;
            }

            #simba-sidebar.show {
                transform: translateX(0);
                box-shadow: 12px 0 32px rgba(15, 42, 74, 0.18);
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background-color: rgba(15, 42, 74, 0.45);
                backdrop-filter: blur(2px);
                -webkit-backdrop-filter: blur(2px);
                z-index: 1035;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.25s ease;
                display: block;
            }

            .sidebar-backdrop.show {
                opacity: 1;
                pointer-events: auto;
            }

            .sidebar-nav-item {
                padding: 0.88rem 1.4rem;
                min-height: 48px;
                font-size: 0.9rem;
            }

            .sidebar-logout-btn {
                min-height: 48px;
                padding: 0.85rem 1.4rem;
                font-size: 0.9rem;
            }

            #content-wrapper {
                margin-left: 0;
                margin-top: calc(72px + env(safe-area-inset-top));
                padding: 1.5rem 1.35rem calc(1.75rem + env(safe-area-inset-bottom));
                min-height: calc(100vh - 72px);
                min-height: calc(100dvh - 72px);
            }

            /* Prevent iOS Safari auto-zoom on form controls */
            input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
            select,
            textarea,
            .form-control-figma,
            .filter-pill-input {
                font-size: 16px !important;
            }

            input[type="date"],
            input[type="time"] {
                min-height: 42px;
                -webkit-appearance: none;
                appearance: none;
            }

            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }

            .simba-filter-toolbar {
                gap: 0.75rem !important;
            }

            .simba-filter-search {
                width: auto !important;
                max-width: none !important;
                flex: 1 1 220px;
            }

            .simba-filter-date,
            .simba-filter-select {
                width: auto !important;
                flex: 1 1 160px;
                min-width: 150px;
            }
        }

        @media (max-width: 767.98px) {
            #topbar-header {
                height: calc(64px + env(safe-area-inset-top));
                padding: env(safe-area-inset-top) 1rem 0;
                border-bottom-left-radius: 16px;
                border-bottom-right-radius: 16px;
            }

            .header-left-group {
                gap: 0.65rem !important;
            }

            .header-brand {
                gap: 0.6rem;
            }

            .header-brand .logos-container img,
            .header-brand .brand-logo {
                height: 32px !important;
                max-width: 70px !important;
            }

            .header-brand .brand-divider {
                height: 28px;
                margin: 0 0.05rem;
            }

            .header-brand .brand-title-main {
                font-size: 0.84rem;
            }

            .header-brand .brand-title-sub {
                font-size: 0.78rem;
            }

            .header-avatar-circle {
                width: 38px;
                height: 38px;
                font-size: 0.85rem;
            }

            #simba-sidebar {
                top: calc(64px + env(safe-area-inset-top));
            }

            #content-wrapper {
                margin-top: calc(64px + env(safe-area-inset-top));
                padding: 1.15rem 0.95rem calc(1.5rem + env(safe-area-inset-bottom));
                min-height: calc(100vh - 64px);
                min-height: calc(100dvh - 64px);
            }

            .page-header-row {
                margin-bottom: 1.25rem !important;
                gap: 0.75rem;
            }

            .page-title-main {
                font-size: 1.45rem;
            }

            .page-subtitle-main {
                font-size: 0.84rem;
            }

            .header-date-badge {
                padding: 0.42rem 0.95rem;
                font-size: 0.8rem;
            }

            .btn-simba-primary {
                padding: 0.58rem 1.15rem;
                font-size: 0.84rem;
            }

            .metric-card-figma {
                padding: 1.35rem 1rem;
                border-radius: 14px;
            }

            .metric-card-label {
                font-size: 0.92rem;
                margin-bottom: 0.45rem;
            }

            .metric-card-number {
                font-size: 2.35rem;
            }

            .table-card-figma {
                border-radius: 14px;
                margin-bottom: 1.25rem;
            }

            .table-card-header {
                padding: 1.1rem 1.15rem 0.95rem;
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .table-card-title {
                font-size: 1.02rem;
            }

            .table-card-subtitle {
                font-size: 0.78rem;
            }

            .table-simba thead th {
                padding: 0.85rem 0.85rem;
                font-size: 0.78rem;
            }

            .table-simba tbody td {
                padding: 0.85rem 0.85rem;
                font-size: 0.82rem;
            }

            .table-simba thead th:first-child,
            .table-simba tbody td:first-child {
                padding-left: 1rem !important;
            }

            .table-simba thead th:last-child,
            .table-simba tbody td:last-child {
                padding-right: 1rem !important;
            }

            .simba-filter-form {
                width: 100%;
            }

            .simba-filter-search {
                flex: 1 1 100%;
                width: 100% !important;
            }

            .simba-filter-date,
            .simba-filter-select {
                flex: 1 1 calc(50% - 0.25rem);
                min-width: 130px;
            }

            .simba-filter-action {
                width: 100%;
            }

            .simba-filter-action .btn-simba-primary {
                width: 100%;
                justify-content: center;
            }

            .modal-header-figma {
                padding: 1.1rem 1.2rem 0.85rem;
            }

            .modal-title-figma {
                font-size: 1.15rem;
            }

            .modal-body.p-4 {
                padding: 1.15rem !important;
            }

            .modal-footer-figma {
                padding: 0.9rem 1.2rem;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .upload-dropzone-figma {
                padding: 1.4rem 1rem;
            }

            .simba-doc-header {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .simba-doc-info {
                width: 100%;
                min-width: 0;
            }

            .simba-doc-filename {
                max-width: 100% !important;
            }

            .simba-doc-actions {
                width: 100%;
                display: flex;
                gap: 0.5rem;
            }

            .simba-doc-actions .btn-preview-figma,
            .simba-doc-actions .btn-unduh-figma {
                flex: 1;
            }

            .simba-pdf-preview-box {
                height: 240px !important;
            }

            .simba-camera-header {
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .simba-camera-stage {
                width: 100% !important;
                height: 220px !important;
            }

            .simba-camera-controls,
            .simba-camera-controls > div {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .simba-filter-form > .btn-outline-secondary {
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .simba-profile-avatar-card {
                min-height: auto !important;
                padding: 1.5rem 1.25rem !important;
            }

            .simba-profile-info-card {
                padding: 1.35rem 1.2rem !important;
            }
        }

        @media (max-width: 575.98px) {
            #topbar-header .dropdown-menu {
                max-width: calc(100vw - 2rem);
            }

            .simba-camera-header .btn-group {
                width: 100%;
                display: flex;
            }

            .simba-camera-header .btn-group .btn {
                flex: 1 1 0;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
                font-size: 0.74rem !important;
                white-space: nowrap;
            }

            .modal-body .row.g-4 {
                --bs-gutter-y: 1rem;
            }

            .simba-btn-submit-mobile {
                width: 100%;
            }
            .modal-dialog {
                margin: 0.65rem auto;
                max-width: calc(100vw - 1.3rem) !important;
            }

            .modal-content-figma {
                padding: 0.2rem;
                border-radius: 14px;
            }

            .simba-pagination-footer {
                flex-direction: column !important;
                align-items: center !important;
                text-align: center;
                gap: 0.75rem !important;
                padding: 0.9rem 1rem !important;
            }

            .simba-modal-footer-split {
                flex-direction: column-reverse;
                align-items: stretch !important;
            }

            .simba-modal-footer-split > div {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .simba-modal-footer-split > div > button,
            .simba-modal-footer-split > div > a {
                flex: 1 1 auto;
                justify-content: center;
            }

            .simba-modal-footer-actions {
                flex-wrap: wrap;
            }

            .simba-modal-footer-actions .btn-figma-cancel,
            .simba-modal-footer-actions .btn-figma-save {
                flex: 1 1 0;
                min-width: 0 !important;
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        @media (max-width: 380px) {
            .header-brand {
                gap: 0.45rem;
            }

            .header-brand .logos-container img,
            .header-brand .brand-logo {
                height: 28px !important;
                max-width: 60px !important;
            }

            .header-brand .brand-divider {
                height: 24px;
                margin: 0;
            }

            .header-brand .brand-title-main {
                font-size: 0.76rem;
            }

            .header-brand .brand-title-sub {
                font-size: 0.7rem;
            }
        }
    </style>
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

    <script>
        // Mobile Sidebar Toggle & Backdrop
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

        if (sidebarToggleBtn) {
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

        // Auto-dismiss Alerts otomatis menghilang sendiri setelah 3.5 detik (tidak perlu menunggu ditutup manual)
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
    @yield('scripts')
</body>
</html>
