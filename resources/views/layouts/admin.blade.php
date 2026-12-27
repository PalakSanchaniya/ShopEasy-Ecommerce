
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - ShopEasy')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #171717;
            --gold: #d4af37;
            --page-bg: #f4f5f7;
            --text-dark: #222;
            --muted: #777;
            --border: #ececec;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--sidebar-bg);
            padding: 25px 16px;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .brand {
            color: var(--gold);
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        .sidebar-heading {
            color: #888;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 22px 12px 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #d1d1d1;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            background: transparent;
            font-size: 14px;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

        .nav-item i {
            width: 20px;
            text-align: center;
            color: var(--gold);
            flex-shrink: 0;
        }

        .nav-item:hover,
        .nav-item.active {
            color: #171717;
            background: var(--gold);
        }

        .nav-item:hover i,
        .nav-item.active i {
            color: #171717;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #383838;
            padding-top: 12px;
        }

        .sidebar-bottom form { margin: 0; }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
            margin: 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-top: 7px;
        }

        .admin-badge {
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 25px;
            padding: 9px 15px;
            font-size: 13px;
            white-space: nowrap;
        }

        .admin-badge i {
            color: #b08d20;
            margin-right: 6px;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: var(--sidebar-bg);
            color: var(--gold);
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 18px;
            cursor: pointer;
        }

        .sidebar-overlay { display: none; }

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }

            .admin-sidebar.open { transform: translateX(0); }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 999;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .menu-toggle { display: inline-block; }

            .page-title { font-size: 22px; }

            .topbar { align-items: flex-start; }
        }

        @media (max-width: 400px) {
            .admin-badge { display: none; }
            .main-content { padding: 13px; }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="brand">
        <i class="fa-solid fa-bag-shopping"></i> ShopEasy
    </div>

    <div class="sidebar-heading">Main Menu</div>

    <a href="{{ route('admin.dashboard') }}"
       class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-chart-line"></i>
        <span>Dashboard</span>
    </a>

    <div class="sidebar-heading">Management</div>

    <a href="{{ route('admin.categories.index') }}"
       class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="fa-solid fa-layer-group"></i>
        <span>Categories</span>
    </a>

    <a href="{{ route('admin.products.index') }}"
       class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="fa-solid fa-box"></i>
        <span>Products</span>
    </a>

    <a href="{{ url('/admin/orders') }}"
       class="nav-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
        <i class="fa-solid fa-cart-shopping"></i>
        <span>Orders</span>
    </a>

    <a href="{{ url('/admin/users') }}"
       class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i>
        <span>User Management</span>
    </a>

    <a href="{{ url('/admin/returns') }}"
       class="nav-item {{ request()->is('admin/returns*') ? 'active' : '' }}">
        <i class="fa-solid fa-rotate-left"></i>
        <span>Return Requests</span>
    </a>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" class="nav-item">
            <i class="fa-solid fa-house"></i>
            <span>Visit Website</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-start gap-3">
            <button class="menu-toggle" id="menuToggle"
                    type="button" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <h1 class="page-title">@yield('page-heading', 'Admin Panel')</h1>
                <div class="page-subtitle">
                    @yield('page-subtitle', 'Manage your ShopEasy store.')
                </div>
            </div>
        </div>

        <div class="admin-badge">
            <i class="fa-solid fa-user-shield"></i>
            Administrator
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggle && sidebar && overlay) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }
</script>

@stack('scripts')
</body>
</html>
