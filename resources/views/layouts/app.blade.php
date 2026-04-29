<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sistem Logistik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Script untuk Mencegah Kedipan Tema (FOUC) -->
    <script>
        const storedTheme = localStorage.getItem('theme');
        const getPreferredTheme = () => {
            if (storedTheme) { return storedTheme; }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        document.documentElement.setAttribute('data-bs-theme', getPreferredTheme());
    </script>

    <!-- Google Fonts: Ubuntu -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* CSS Variables - Tema Terang (Light Mode Default) */
        :root {
            --app-bg: #f2edf3;
            --sidebar-bg: #ffffff;
            --sidebar-text: #3e4b5b;
            --sidebar-hover: #fcfcfc;
            --sidebar-active-bg: rgba(218, 140, 255, 0.1); /* light purple bg for active menu */
            --sidebar-active-text: #b66dff;
            --sidebar-border: #ebedf2;
            --navbar-bg: rgba(255, 255, 255, 0.9);
            --navbar-text: #1f2937;
            --card-bg: #ffffff;
            --card-border: transparent;
            --header-font: 'Ubuntu', sans-serif;
            --primary-purple: #b66dff;
            --primary-gradient: linear-gradient(to right, #da8cff, #9a55ff);
            --primary-gradient-hover: linear-gradient(to right, #cf77ff, #893bff);
            --soft-shadow: 0px 4px 15px rgba(0, 0, 0, 0.05);
            --soft-shadow-hover: 0px 8px 25px rgba(154, 85, 255, 0.2);
        }

        /* CSS Variables - Tema Gelap (Dark Mode) */
        [data-bs-theme="dark"] {
            --app-bg: #1c1c1f;
            --sidebar-bg: #27272b;
            --sidebar-text: #c0c0c0;
            --sidebar-hover: #313136;
            --sidebar-active-bg: rgba(182, 109, 255, 0.15);
            --sidebar-active-text: #d4a3ff;
            --sidebar-border: #313136;
            --navbar-bg: rgba(39, 39, 43, 0.95);
            --navbar-text: #ffffff;
            --card-bg: #27272b;
            --card-border: transparent;
            --primary-gradient: linear-gradient(to right, #b46bda, #7d3fdb); /* Slightly dimmer for dark mode */
            --primary-gradient-hover: linear-gradient(to right, #c17ce8, #884beb);
            --soft-shadow: 0px 4px 15px rgba(0, 0, 0, 0.3);
            --soft-shadow-hover: 0px 8px 25px rgba(182, 109, 255, 0.3);
        }

        /* Global Typography & Body */
        body {
            font-family: var(--header-font);
            background-color: var(--app-bg);
            color: var(--navbar-text);
            transition: background-color 0.3s ease, color 0.3s ease;
            -webkit-font-smoothing: antialiased;
        }

        /* Override Bootstrap Primary Colors Globally */
        .btn-primary, .bg-primary {
            background: var(--primary-gradient) !important;
            border: none !important;
            color: white !important;
        }
        .btn-primary:hover {
            background: var(--primary-gradient-hover) !important;
            transform: translateY(-1px);
            box-shadow: var(--soft-shadow-hover);
        }
        .text-primary {
            color: var(--primary-purple) !important;
        }
        .border-primary {
            border-color: var(--primary-purple) !important;
        }
        .badge.bg-primary {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
        }
        .table-primary {
            background-color: var(--sidebar-active-bg) !important;
        }

        /* Aesthetics Khusus Card & Elemen Form */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border) !important;
            border-radius: 15px; /* Lebih membulat */
            box-shadow: var(--soft-shadow) !important;
            transition: all 0.3s ease;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1.5rem 1.5rem 1rem 1.5rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            border: 1px solid var(--sidebar-border);
            background-color: var(--card-bg);
            color: var(--navbar-text);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(182, 109, 255, 0.25);
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            transition: all 0.3s ease;
        }

        /* Navbar Glassmorphism */
        .navbar-custom {
            background-color: var(--navbar-bg) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--sidebar-border);
            color: var(--navbar-text);
            box-shadow: 0px 2px 10px rgba(0,0,0,0.02);
            padding-top: 15px;
            padding-bottom: 15px;
        }
        .navbar-custom .navbar-brand {
            color: var(--primary-purple) !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .navbar-custom .nav-link, .navbar-custom .navbar-toggler-icon {
            color: var(--navbar-text) !important;
        }

        /* Sidebar Modern Styling */
        .sidebar-container {
            background-color: var(--sidebar-bg) !important;
            color: var(--sidebar-text);
            border-right: 1px solid var(--sidebar-border);
            min-height: 100vh;
            font-size: 0.95rem;
        }
        
        /* Hilangkan dark background reset bootstrap di sidebar */
        .text-bg-dark {
            background-color: var(--sidebar-bg) !important;
            color: var(--sidebar-text) !important;
        }
        
        .sidebar-container .offcanvas-header {
            border-bottom: 1px solid var(--sidebar-border) !important;
        }

        .sidebar-container a {
            color: var(--sidebar-text);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 15px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar-container h6 {
            color: #bba8bf;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
            padding-left: 15px;
        }

        .sidebar-container a:hover {
            color: var(--primary-purple) !important;
        }

        /* State Active untuk Menu */
        .sidebar-container a.active, 
        .sidebar-container a.active-menu {
            background: var(--primary-gradient) !important;
            color: white !important;
            font-weight: 600 !important;
            box-shadow: var(--soft-shadow-hover);
        }

        /* Collapsible Menu Styles */
        .sidebar-container a:not(.collapsed) .bi-chevron-down {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
        }
        .sidebar-container a.collapsed .bi-chevron-down {
            transform: rotate(0deg);
            transition: transform 0.3s ease;
        }
        .custom-collapse-menu a {
            padding: 8px 16px;
            font-size: 0.9em;
            margin: 2px 16px;
            background-color: transparent !important;
            box-shadow: none !important;
            color: var(--sidebar-text) !important;
            font-weight: 400 !important;
        }
        .custom-collapse-menu a:hover {
            color: var(--primary-purple) !important;
            transform: translateX(4px);
        }
        .custom-collapse-menu a.active-submenu {
            color: var(--primary-purple) !important;
            font-weight: 600 !important;
            position: relative;
        }
        .custom-collapse-menu a.active-submenu::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--primary-purple);
        }

        .content {
            padding: 30px;
            width: 100%;
        }

        @media (min-width: 992px) {
            .app-wrapper {
                display: flex;
                flex-wrap: nowrap;
            }
            .sidebar-container {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
            }
            .main-content-wrapper {
                flex-grow: 1;
                min-width: 0;
            }
        }

        /* Khusus DataTables agar menyatu dengan border-radius baru */
        .table {
            color: var(--navbar-text);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none;
            border-radius: 5px;
        }
        table.dataTable tbody tr {
            background-color: transparent;
        }

        /* Mode Cetak (Print) */
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; }
            .btn-primary, .bg-primary { background: #000 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>

<body>

<div class="app-wrapper">
    <!-- SIDEBAR (Offcanvas untuk Mobile, Block untuk Desktop) -->
    <div class="offcanvas-lg offcanvas-start sidebar-container d-print-none" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" style="width: 250px;">
        <div class="offcanvas-header border-bottom border-secondary d-lg-none">
            <h5 class="offcanvas-title fw-bold" id="sidebarMenuLabel">LogistikPro</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-0 pt-lg-3">
            
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active-menu' : 'fs-5' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>

            @if(auth()->user() && auth()->user()->isAdmin())
            <a data-bs-toggle="collapse" href="#collapseMaster" role="button" aria-expanded="{{ request()->routeIs('proyeks.*', 'lokasi-proyeks.*', 'proyek-lokasis.*', 'lokasi-kuaris.*', 'jenis-jasas.*', 'grup-mobils.*') ? 'true' : 'false' }}" aria-controls="collapseMaster" class="d-flex justify-content-between align-items-center mt-3 {{ request()->routeIs('proyeks.*', 'lokasi-proyeks.*', 'proyek-lokasis.*', 'lokasi-kuaris.*', 'jenis-jasas.*', 'grup-mobils.*') ? '' : 'collapsed' }}">
                <span><i class="bi bi-database me-2"></i> Master Data</span>
                <i class="bi bi-chevron-down text-muted"></i>
            </a>
            <div class="collapse {{ request()->routeIs('proyeks.*', 'lokasi-proyeks.*', 'proyek-lokasis.*', 'lokasi-kuaris.*', 'jenis-jasas.*', 'grup-mobils.*') ? 'show' : '' }}" id="collapseMaster">
                <div class="ps-3 ms-3 border-start custom-collapse-menu">
                    <a href="{{ route('proyeks.index') }}" class="{{ request()->routeIs('proyeks.*') ? 'active-submenu' : 'text-muted' }}">Proyek</a>
                    <a href="{{ route('lokasi-proyeks.index') }}" class="{{ request()->routeIs('lokasi-proyeks.*') ? 'active-submenu' : 'text-muted' }}">Lokasi Proyek</a>
                    <a href="{{ route('proyek-lokasis.index') }}" class="{{ request()->routeIs('proyek-lokasis.*') ? 'active-submenu' : 'text-muted' }}">Proyek Lokasi</a>
                    <a href="{{ route('lokasi-kuaris.index') }}" class="{{ request()->routeIs('lokasi-kuaris.*') ? 'active-submenu' : 'text-muted' }}">Lokasi Kuari</a>
                    <a href="{{ route('jenis-jasas.index') }}" class="{{ request()->routeIs('jenis-jasas.*') ? 'active-submenu' : 'text-muted' }}">Jenis Jasa</a>
                    <a href="{{ route('grup-mobils.index') }}" class="{{ request()->routeIs('grup-mobils.*') ? 'active-submenu' : 'text-muted' }}">Vendor Vendor Mobil</a>
                </div>
            </div>
            @endif

            <a data-bs-toggle="collapse" href="#collapseTransaksi" role="button" aria-expanded="{{ request()->routeIs('trips.*', 'invoices.*') ? 'true' : 'false' }}" aria-controls="collapseTransaksi" class="d-flex justify-content-between align-items-center mt-2 {{ request()->routeIs('trips.*', 'invoices.*') ? '' : 'collapsed' }}">
                <span><i class="bi bi-cart-check me-2"></i> Transaksi</span>
                <i class="bi bi-chevron-down text-muted"></i>
            </a>
            <div class="collapse {{ request()->routeIs('trips.*', 'invoices.*') ? 'show' : '' }}" id="collapseTransaksi">
                <div class="ps-3 ms-3 border-start custom-collapse-menu">
                    <a href="{{ route('trips.index') }}" class="{{ request()->routeIs('trips.index') ? 'active-submenu' : 'text-muted' }}">Riwayat Trip</a>
                    <a href="{{ route('trips.mass.create') }}" class="{{ request()->routeIs('trips.mass.create') ? 'active-submenu' : 'text-muted' }}">Mass Input Trip</a>
                    @if(auth()->user() && (auth()->user()->isAdmin() || auth()->user()->isFinance()))
                    <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.*') ? 'active-submenu' : 'text-muted' }}">Invoice Tagihan</a>
                    @endif
                </div>
            </div>
            
            @if(auth()->user() && (auth()->user()->isAdmin() || auth()->user()->isFinance()))
            <a data-bs-toggle="collapse" href="#collapseKeuangan" role="button" aria-expanded="{{ request()->routeIs('hutang-kuari.*', 'kasbon-grups.*', 'kas.*', 'slip-pembayarans.*') ? 'true' : 'false' }}" aria-controls="collapseKeuangan" class="d-flex justify-content-between align-items-center mt-2 {{ request()->routeIs('hutang-kuari.*', 'kasbon-grups.*', 'kas.*', 'slip-pembayarans.*') ? '' : 'collapsed' }}">
                <span><i class="bi bi-wallet2 me-2"></i> Finansial & Vendor</span>
                <i class="bi bi-chevron-down text-muted"></i>
            </a>
            <div class="collapse {{ request()->routeIs('hutang-kuari.*', 'kasbon-grups.*', 'kas.*', 'slip-pembayarans.*') ? 'show' : '' }}" id="collapseKeuangan">
                <div class="ps-3 ms-3 border-start custom-collapse-menu">
                    <a href="{{ route('hutang-kuari.index') }}" class="{{ request()->routeIs('hutang-kuari.*') ? 'active-submenu' : 'text-muted' }}">Hutang Material</a>
                    <a href="{{ route('kasbon-grups.index') }}" class="{{ request()->routeIs('kasbon-grups.*') ? 'active-submenu' : 'text-muted' }}">Kas Bon Vendor</a>
                    <a href="{{ route('kas.index') }}" class="{{ request()->routeIs('kas.*') ? 'active-submenu' : 'text-muted' }}">Data Kas Umum</a>
                    <a href="{{ route('slip-pembayarans.index') }}" class="{{ request()->routeIs('slip-pembayarans.*') ? 'active-submenu' : 'text-muted' }}">Slip Payout Vendor</a>
                </div>
            </div>
            @endif

            @if(auth()->user() && auth()->user()->isAdmin())
            <hr class="mx-3 mt-4 mb-2 opacity-25">
            <a data-bs-toggle="collapse" href="#collapsePengaturan" role="button" aria-expanded="{{ request()->routeIs('owners.*', 'users.*') ? 'true' : 'false' }}" aria-controls="collapsePengaturan" class="d-flex justify-content-between align-items-center {{ request()->routeIs('owners.*', 'users.*') ? '' : 'collapsed' }}">
                <span><i class="bi bi-gear me-2"></i> Pengaturan</span>
                <i class="bi bi-chevron-down text-muted"></i>
            </a>
            <div class="collapse {{ request()->routeIs('owners.*', 'users.*') ? 'show' : '' }}" id="collapsePengaturan">
                <div class="ps-3 ms-3 border-start custom-collapse-menu">
                    <a href="{{ route('owners.index') }}" class="{{ request()->routeIs('owners.*') ? 'active-submenu' : 'text-muted' }}">Profil Perusahaan</a>
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active-submenu' : 'text-muted' }}">Manajemen User</a>
                </div>
            </div>
            @endif

        </div>
    </div>

    <!-- MAIN CONTENT AREA -->
    <div class="main-content-wrapper w-100">
        <!-- TOP NAVBAR (Dengan Tombol Hamburger & Glassmorphism) -->
        <nav class="navbar navbar-custom sticky-top d-print-none px-3 py-2">
            <div class="d-flex align-items-center">
                <!-- Tombol pemanggil Sidebar di Mode Layar Kecil -->
                <button class="navbar-toggler d-lg-none me-3 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle Sidebar Menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand mb-0 h5 fw-bold" href="{{ route('dashboard') }}">LogistikPro</a>
            </div>
            
            <!-- Navbar Kanan (Tema, Jam, User Menu) -->
            <div class="d-flex align-items-center gap-3">
                
                @if(auth()->check())
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-6"></i>
                        <span class="d-none d-md-inline fw-medium">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                        <li><h6 class="dropdown-header">Role: <span class="badge bg-primary text-uppercase">{{ auth()->user()->role }}</span></h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endif

                <!-- Tombol Toggle Gelap/Terang -->
                <button id="themeToggleBtn" aria-label="Toggle Tema Gelap Terang" class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" title="Ganti Tema">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>

                <div class="d-none d-lg-block text-muted small fw-medium bg-light bg-opacity-10 px-3 py-1 rounded-pill border">
                    <i class="bi bi-clock me-1"></i> <span id="realtime-clock">Memuat Waktu...</span> WIB
                </div>
            </div>
        </nav>

        <!-- KONTEN INTI / HALAMAN -->
        <main id="main-content" role="main" class="content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Jam Real-Time Berdetak -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const clockElement = document.getElementById('realtime-clock');
        if (!clockElement) return;

        function updateClock() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' };
            clockElement.textContent = new Intl.DateTimeFormat('id-ID', options).format(now);
        }

        updateClock();
        setInterval(updateClock, 1000); // DOM direference secara aman
    });
</script>

<!-- JQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Script Logic untuk Dark/Light Mode Switcher -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;

        // Fungsi mengecek & mengganti ikon
        const updateIcon = (theme) => {
            if (theme === 'dark') {
                themeIcon.classList.remove('bi-moon-stars-fill');
                themeIcon.classList.add('bi-sun-fill');
                themeIcon.style.color = '#fbbf24'; // warna kuning mathari
            } else {
                themeIcon.classList.remove('bi-sun-fill');
                themeIcon.classList.add('bi-moon-stars-fill');
                themeIcon.style.color = 'inherit';
            }
        };

        // Inisialisasi awal ikon berdasarkan tema yg sedang aktif
        const currentTheme = htmlElement.getAttribute('data-bs-theme');
        updateIcon(currentTheme);

        // Event Listener ketika tombol ditekan
        themeBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });
    });
</script>

<!-- Stack area khusus halaman anak untuk meletakkan script datatables -->
@stack('scripts')

</body>
</html>