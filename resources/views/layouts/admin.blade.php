<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - AutoCare')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-bg: #f1f5f9;
            --sidebar-bg: #0f172a; 
            --sidebar-hover: #1e293b;
            --accent-color: #3b82f6; 
            --text-main: #334155;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-main);
        }

        /* --- FIX UNTUK IKON RAKSASA --- */
        .opacity-10 { opacity: 0.05 !important; }
        .pointer-events-none { pointer-events: none !important; }

        /* --- SIDEBAR STYLING --- */
        .sidebar {
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            width: 270px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 4px 0 24px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            padding: 2rem 1.5rem;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar .brand i {
            color: var(--accent-color);
            font-size: 1.75rem;
        }
        .nav-section-title {
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin: 1.5rem 1.5rem 0.5rem 1.5rem;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.875rem 1.25rem;
            margin: 0.25rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: var(--sidebar-hover);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: var(--accent-color);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
            transition: transform 0.2s;
        }
        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        /* --- MAIN CONTENT & TOPBAR --- */
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0; 
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .topbar .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: background 0.2s;
        }
        .user-profile:hover {
            background: #f1f5f9;
        }
        .avatar {
            width: 36px;
            height: 36px;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .user-info-text {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.2;
        }
        .user-role {
            font-size: 0.75rem;
            color: #64748b;
        }

        /* --- CONTENT AREA & CARDS --- */
        .content-area {
            flex: 1;
            padding: 2rem;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            background: #fff;
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            font-size: 1.1rem;
        }
        .card-body {
            padding: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-car-front-fill"></i>
            <span>AutoCare</span>
        </div>
        
        <div class="nav-section-title">Menu Utama</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="nav-section-title mt-3">Manajemen</div>
            <a class="nav-link {{ request()->routeIs('admin.master-layanan.*') ? 'active' : '' }}" href="{{ route('admin.master-layanan.index') }}">
                <i class="bi bi-tools"></i>
                <span>Master Layanan</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}" href="{{ route('admin.pelanggan.index') }}">
                <i class="bi bi-people-fill"></i>
                <span>Data Pelanggan</span>
            </a>
            
            <div class="nav-section-title mt-3">Operasional</div>
            <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                <i class="bi bi-receipt"></i>
                <span>Transaksi Servis</span>
            </a>
        </nav>

        <div class="mt-auto p-3">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0" style="background: rgba(220, 38, 38, 0.1); color: #ef4444;">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="page-title">@yield('page-title', 'Overview')</div>
            
            <div class="user-profile">
                <div class="avatar">{{ substr(auth()->user()?->name ?? 'A', 0, 1) }}</div>
                <div class="user-info-text d-none d-md-flex">
                    <span class="user-name">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                    <span class="user-role">Super Admin</span>
                </div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success border-0 bg-success text-white alert-dismissible fade show rounded-4" style="box-shadow: 0 4px 12px rgba(25, 135, 84, 0.2);" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 bg-danger text-white alert-dismissible fade show rounded-4" style="box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>