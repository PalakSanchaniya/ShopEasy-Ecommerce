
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
            --gold-light: #f1d675;
            --page-bg: #f4f5f7;
            --text-dark: #222;
            --muted: #777;
            --border: #e8e8e8;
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
            padding: 25px 16px 12px;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .admin-brand {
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

        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 6px;
            color: #d1d1d1;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            background: transparent;
            font-size: 14px;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

        .admin-nav-item i {
            width: 20px;
            text-align: center;
            color: var(--gold);
            flex-shrink: 0;
        }

        .admin-nav-item:hover,
        .admin-nav-item.active {
            color: #171717;
            background: var(--gold);
        }

        .admin-nav-item:hover i,
        .admin-nav-item.active i {
            color: #171717;
        }

        .admin-sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #383838;
            padding-top: 10px;
        }

        .admin-sidebar-bottom form { margin: 0; }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 28px;
            min-width: 0;
        }

        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .admin-page-title {
            font-size: 27px;
            font-weight: 700;
            margin: 0;
        }

        .admin-page-subtitle {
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

        .admin-menu-toggle {
            display: none;
            border: none;
            background: var(--sidebar-bg);
            color: var(--gold);
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 18px;
        }

        .admin-sidebar-overlay { display: none; }

        .admin-content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
        }

        .admin-btn-gold {
            display: inline-block;
            background: var(--gold);
            color: #171717;
            border: 1px solid var(--gold);
            border-radius: 8px;
            padding: 10px 15px;
            text-decoration: none;
            font-weight: 700;
        }

        .admin-btn-gold:hover {
            background: #bd9630;
            border-color: #bd9630;
            color: #171717;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                z-index: 999;
            }

            .admin-main {
                margin-left: 0;
                padding: 18px;
            }

            .admin-menu-toggle { display: inline-block; }

            .admin-page-title { font-size: 22px; }
        }

        @media (max-width: 400px) {
            .admin-main { padding: 13px; }
            .admin-badge { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand">
            <i class="fa-solid fa-bag-shopping"></i> ShopEasy
        </div>

        <div class="sidebar-heading">Main Menu</div>

        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-heading">Management</div>

        <a href="{{ route('admin.categories.index') }}"
           class="admin-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i>
            <span>Categories</span>
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="admin-nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i>
            <span>Products</span>
        </a>

        <a href="{{ url('/admin/orders') }}" class="admin-nav-item">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Orders</span>
        </a>

        <a href="{{ url('/admin/users') }}" class="admin-nav-item">
            <i class="fa-solid fa-users"></i>
            <span>User Management</span>
        </a>

        <a href="{{ url('/admin/returns') }}" class="admin-nav-item">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Return Requests</span>
        </a>

        <div class="admin-sidebar-bottom">
            <a href="{{ route('home') }}" class="admin-nav-item">
                <i class="fa-solid fa-house"></i>
                <span>Visit Website</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-nav-item">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-sidebar-overlay" id="sidebarOverlay"></div>

    <main class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-start gap-3">
                <button type="button"
                        class="admin-menu-toggle"
                        id="menuToggle"
                        aria-label="Open admin menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h1 class="admin-page-title">@yield('page-heading', 'Admin Panel')</h1>
                    <div class="admin-page-subtitle">@yield('page-subtitle', 'Manage your ShopEasy store.')</div>
                </div>
            </div>

            <div class="admin-badge">
                <i class="fa-solid fa-user-shield"></i> Administrator
            </div>
        </div>

        @yield('admin-content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const toggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (sidebar && toggle && overlay) {
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
