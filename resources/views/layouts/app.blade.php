<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Counseling Management System')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --green-dark:  #1b4332;
            --green-mid:   #2d6a4f;
            --green-light: #52b788;
            --sidebar-w:   260px;
            --topbar-h:    60px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f0f4f8; color: #1a1a2e; }

        /* ── Sidebar ───────────────────────── */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: linear-gradient(180deg, var(--green-dark) 0%, var(--green-mid) 100%);
            display: flex; flex-direction: column;
            z-index: 1000; overflow-y: auto;
            transition: transform .28s ease;
        }
        .sidebar-brand {
            padding: 1.4rem 1.2rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; gap: .75rem;
        }
        .sidebar-brand .brand-icon {
            width: 42px; height: 42px; border-radius: 10px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff; flex-shrink: 0;
        }
        .sidebar-brand .brand-text h6 {
            margin: 0; font-size: .88rem; font-weight: 700; color: #fff; line-height: 1.3;
        }
        .sidebar-brand .brand-text small { color: rgba(255,255,255,.6); font-size: .72rem; }

        .nav-section-label {
            padding: .9rem 1.2rem .25rem;
            font-size: .68rem; font-weight: 700;
            letter-spacing: 1.2px; text-transform: uppercase;
            color: rgba(255,255,255,.45);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .7rem;
            margin: 1px 10px; padding: .58rem 1rem;
            border-radius: 9px; cursor: pointer;
            color: rgba(255,255,255,.78); font-size: .88rem;
            text-decoration: none; transition: background .18s, color .18s;
            border: none; background: none; width: calc(100% - 20px); text-align: left;
        }
        .sidebar-link i { width: 18px; text-align: center; font-size: .95rem; }
        .sidebar-link:hover { background: rgba(255,255,255,.13); color: #fff; }
        .sidebar-link.active { background: rgba(255,255,255,.18); color: #fff; font-weight: 600; }

        /* ── Topbar ───────────────────────── */
        #topbar {
            position: fixed; top: 0;
            left: var(--sidebar-w); right: 0;
            height: var(--topbar-h);
            background: #fff;
            box-shadow: 0 1px 8px rgba(0,0,0,.07);
            display: flex; align-items: center;
            padding: 0 1.5rem; z-index: 900;
            justify-content: space-between;
        }
        .topbar-left { display: flex; align-items: center; gap: 1rem; }
        .page-title  { font-size: .95rem; font-weight: 600; color: #1a1a2e; }
        .topbar-right { display: flex; align-items: center; gap: .75rem; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green-mid), var(--green-light));
            color: #fff; font-size: .82rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .user-name  { font-size: .85rem; font-weight: 600; line-height: 1.2; }
        .user-role  { font-size: .72rem; color: #9ca3af; }

        /* ── Main content ─────────────────── */
        #main {
            margin-left: var(--sidebar-w);
            padding: calc(var(--topbar-h) + 1.4rem) 1.5rem 2rem;
            min-height: 100vh;
        }

        /* ── Stat cards ───────────────────── */
        .stat-card {
            border: none; border-radius: 14px; padding: 1.3rem 1.2rem;
            color: #fff; transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(0,0,0,.15); }
        .stat-card .s-icon {
            width: 48px; height: 48px; border-radius: 11px;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; margin-bottom: .75rem;
        }
        .stat-card .s-num   { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .s-label { font-size: .82rem; opacity: .85; margin-top: .2rem; }

        /* ── Table card ───────────────────── */
        .t-card {
            background: #fff; border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden;
        }
        .t-card-header {
            padding: .9rem 1.2rem;
            border-bottom: 1px solid #f3f4f6;
            display: flex; align-items: center; justify-content: space-between;
        }
        .t-card-header h6 { margin: 0; font-weight: 700; font-size: .93rem; }
        .table th {
            font-size: .75rem; text-transform: uppercase;
            letter-spacing: .5px; color: #9ca3af; font-weight: 600;
            border-bottom: 1px solid #f3f4f6; padding: .65rem .8rem;
        }
        .table td { padding: .65rem .8rem; vertical-align: middle; font-size: .88rem; border-color: #f9fafb; }
        .table tbody tr:hover { background: #fafbfc; }

        /* ── Status badges ───────────────── */
        .badge-pending   { background:#fef3c7; color:#92400e; font-weight:600; }
        .badge-confirmed { background:#dbeafe; color:#1e40af; font-weight:600; }
        .badge-completed { background:#d1fae5; color:#065f46; font-weight:600; }
        .badge-cancelled { background:#fee2e2; color:#991b1b; font-weight:600; }

        /* ── Form styles ─────────────────── */
        .form-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.05); padding: 2rem; }
        .form-label { font-weight: 600; font-size: .84rem; color: #374151; }
        .form-control, .form-select {
            border-radius: 9px; border: 1.5px solid #e5e7eb; font-size: .9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--green-light);
            box-shadow: 0 0 0 3px rgba(82,183,136,.15);
        }
        .btn-primary { background: var(--green-mid); border-color: var(--green-mid); }
        .btn-primary:hover { background: var(--green-dark); border-color: var(--green-dark); }
        .section-divider { border-top: 1.5px solid #f3f4f6; padding-top: .9rem; margin-top: .5rem; }
        .section-divider-label { font-size: .72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #9ca3af; }

        /* ── Responsive ──────────────────── */
        @media(max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #topbar, #main { left: 0; margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ======= SIDEBAR ======= --}}
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
        <div class="brand-text">
            <h6>Counseling<br>Management</h6>
            <small>System</small>
        </div>
    </div>

    <div class="flex-grow-1 py-2">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <div class="nav-section-label mt-2">Clients</div>
        <a href="{{ route('clients.index') }}" class="sidebar-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Clients / Students
        </a>

        <div class="nav-section-label mt-2">Scheduling</div>
        <a href="{{ route('appointments.index') }}" class="sidebar-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i> Appointments
        </a>

        <div class="nav-section-label mt-2">Records</div>
        <a href="{{ route('records.index') }}" class="sidebar-link {{ request()->routeIs('records.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-medical"></i> Counseling Records
        </a>

        <div class="nav-section-label mt-3">Account</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ======= TOPBAR ======= --}}
<header id="topbar">
    <div class="topbar-left">
        <button class="btn btn-sm btn-outline-secondary d-md-none" id="sidebarToggle">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="page-title">@yield('page-title', 'Dashboard')</span>
    </div>
    <div class="topbar-right">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="d-none d-md-block">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">Counselor</div>
        </div>
    </div>
</header>

{{-- ======= CONTENT ======= --}}
<main id="main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 rounded-3" role="alert">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 rounded-3" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>
