<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Relux Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --gold: #E5A100;
            --gold-dark: #CC8800;
            --gold-light: #FFF3D6;
            --green: #00875A;
            --dark: #1A1A2E;
            --sidebar-w: 260px;
        }
        body { font-family: 'Inter', -apple-system, sans-serif; background: #F0F2F5; }
        .sidebar {
            width: var(--sidebar-w); height: 100vh; position: fixed; left: 0; top: 0;
            background: var(--dark); color: #fff; z-index: 100; transition: .3s;
            display: flex; flex-direction: column;
        }
        .sidebar-brand {
            padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand .logo-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, #FFD700, #E5A100);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff;
        }
        .sidebar-brand h5 { margin: 0; font-weight: 700; font-size: 20px; color: #FFD700; font-style: italic; }
        .sidebar-brand small { color: rgba(255,255,255,.5); font-size: 11px; }
        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .sidebar-nav .nav-label {
            font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px;
            color: rgba(255,255,255,.35); padding: 16px 12px 8px; font-weight: 600;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px;
            color: rgba(255,255,255,.65); text-decoration: none; border-radius: 10px;
            font-size: 14px; font-weight: 500; transition: .2s; margin-bottom: 2px;
        }
        .sidebar-nav a:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar-nav a.active { background: var(--gold); color: #fff; font-weight: 600; }
        .sidebar-nav a i { font-size: 18px; width: 22px; text-align: center; }
        .sidebar-nav a .badge-count {
            margin-left: auto; background: #E63946; color: #fff; font-size: 11px;
            padding: 2px 8px; border-radius: 10px; font-weight: 600;
        }
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; }
        .top-bar {
            background: #fff; padding: 16px 28px; border-bottom: 1px solid #E9ECEF;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .top-bar h4 { margin: 0; font-weight: 700; font-size: 20px; color: var(--dark); }
        .top-bar .user-info { display: flex; align-items: center; gap: 10px; }
        .top-bar .user-avatar {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, #FFD700, #E5A100);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 14px;
        }
        .page-content { padding: 28px; }
        .stat-card {
            background: #fff; border-radius: 16px; padding: 24px; border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.04); transition: .2s;
        }
        .stat-card:hover { box-shadow: 0 4px 15px rgba(0,0,0,.08); transform: translateY(-2px); }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .stat-card .stat-value { font-size: 28px; font-weight: 700; color: var(--dark); }
        .stat-card .stat-label { font-size: 13px; color: #868E96; font-weight: 500; }
        .stat-card .stat-change { font-size: 12px; font-weight: 600; }
        .card-custom {
            background: #fff; border-radius: 16px; border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .card-custom .card-header {
            background: transparent; border-bottom: 1px solid #F1F3F5;
            padding: 20px 24px; font-weight: 600; font-size: 16px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .table { font-size: 14px; }
        .table th { font-weight: 600; color: #868E96; text-transform: uppercase; font-size: 11px; letter-spacing: .5px; border-bottom: 2px solid #F1F3F5; }
        .table td { vertical-align: middle; color: #495057; }
        .badge-status { padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; }
        .badge-active { background: #D4EDDA; color: #155724; }
        .badge-sold { background: #F8D7DA; color: #721C24; }
        .badge-reserved { background: #FFF3CD; color: #856404; }
        .badge-pending { background: #FFF3D6; color: #CC8800; }
        .badge-completed { background: #D4EDDA; color: #00875A; }
        .badge-cancelled { background: #F8D7DA; color: #E63946; }
        .btn-gold { background: var(--gold); color: #fff; border: none; font-weight: 600; }
        .btn-gold:hover { background: var(--gold-dark); color: #fff; }
        .btn-outline-gold { border: 1.5px solid var(--gold); color: var(--gold); font-weight: 600; }
        .btn-outline-gold:hover { background: var(--gold); color: #fff; }
        .avatar-sm {
            width: 36px; height: 36px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: 14px; color: #fff;
        }
        .search-box input {
            border: none; background: #F1F3F5; border-radius: 10px;
            padding: 10px 16px 10px 40px; font-size: 14px; width: 280px;
        }
        .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #ADB5BD; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon"><i class="bi bi-bag-fill"></i></div>
            <div>
                <h5>Relux</h5>
                <small>Administration</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Principal</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="nav-label">Gestion</div>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Utilisateurs
                @if(($usersCount ?? 0) > 0)<span class="badge-count">{{ $usersCount ?? '' }}</span>@endif
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Produits
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i> Categories
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Commandes
            </a>

            <div class="nav-label">Analyses</div>
            <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> Rapports
            </a>

            <div class="nav-label">Configuration</div>
            <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill"></i> Parametres
            </a>

            <div class="nav-label">Compte</div>
            <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i> Deconnexion
            </a>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h4>@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="user-info">
                <div class="text-end d-none d-sm-block">
                    <div style="font-weight:600;font-size:14px;">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div style="font-size:12px;color:#868E96;">Administrateur</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:12px;border:none;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:12px;border:none;">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
