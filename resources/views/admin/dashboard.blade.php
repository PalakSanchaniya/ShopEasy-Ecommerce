<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - ShopEasy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #171717;
            --gold: #d4af37;
            --gold-light: #f1d675;
            --page-bg: #f5f6f8;
            --text-dark: #202124;
            --muted: #777f8b;
            --border: #e9ebef;
            --white: #ffffff;
            --shadow: 0 8px 28px rgba(25, 30, 40, .045);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR — KEEPING THE EXISTING DESIGN */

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
            font-weight: 800;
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
            transition: background .2s, color .2s;
            position: relative;
            z-index: 2;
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
            margin-top: 20px;
            border-top: 1px solid #383838;
            padding-top: 10px;
            padding-bottom: 0;
            flex-shrink: 0;
        }

        .sidebar-bottom form {
            margin: 0;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .topbar-left {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .page-eyebrow {
            color: #a17a08;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: clamp(25px, 2.3vw, 34px);
            font-weight: 800;
            letter-spacing: -.8px;
            margin: 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-top: 9px;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 15px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .025);
        }

        .admin-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #fff3cf;
            color: #9a7410;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 22px;
            padding: 30px;
            margin-bottom: 27px;
            border-radius: 18px;
            color: #fff;
            background: linear-gradient(115deg, #202124 0%, #30302d 62%, #514323 100%);
            box-shadow: 0 12px 30px rgba(28, 29, 31, .12);
        }

        .welcome-banner::before {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            right: 90px;
            top: -150px;
            border: 1px solid rgba(241, 214, 117, .24);
            border-radius: 50%;
        }

        .welcome-banner::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -45px;
            bottom: -120px;
            border: 30px solid rgba(212, 175, 55, .12);
            border-radius: 50%;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-label {
            color: var(--gold-light);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .welcome-title {
            font-size: clamp(23px, 2.2vw, 31px);
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 10px;
        }

        .welcome-text {
            max-width: 570px;
            color: #dedede;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .welcome-icon {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100px;
            height: 100px;
            flex-shrink: 0;
            border: 1px solid rgba(241, 214, 117, .3);
            border-radius: 25px;
            color: var(--gold-light);
            background: rgba(255, 255, 255, .055);
            font-size: 40px;
        }

        /* SECTION HEADINGS */

        .content-section {
            margin-bottom: 29px;
        }

        .section-heading-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.25px;
            margin: 0;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            margin: 6px 0 0;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #666;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* STATISTICS CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-width: 0;
            padding: 21px 18px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: border-color .2s, box-shadow .2s;
        }

        .stat-card:hover {
            border-color: #dfcb8b;
            box-shadow: 0 12px 28px rgba(25, 30, 40, .075);
        }

        .stat-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 20px;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #fff5d9;
            color: #a88416;
            font-size: 18px;
        }

        .stat-symbol {
            color: #c8cbd1;
            font-size: 17px;
        }

        .stat-number {
            font-size: clamp(25px, 2vw, 32px);
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.2;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
        }

        .stat-bottom {
            margin-top: 17px;
            padding-top: 12px;
            border-top: 1px solid #f0f1f3;
            color: #777f8b;
            font-size: 11px;
        }

        .stat-bottom i {
            color: #b08d20;
            margin-right: 5px;
        }

        /* QUICK ACTIONS */

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            padding: 19px;
            background: #fff;
            color: var(--text-dark);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            transition: background .2s, border-color .2s;
        }

        .quick-link:hover {
            color: var(--text-dark);
            background: #fffdf7;
            border-color: #d8bd68;
        }

        .quick-link-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff4d2;
            color: #98720b;
            font-size: 18px;
        }

        .quick-link-content {
            min-width: 0;
            flex: 1;
        }

        .quick-link strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .quick-link small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .quick-link-arrow {
            color: #a9adb4;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* LOWER INFORMATION CARDS */

        .bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(260px, .9fr);
            gap: 18px;
        }

        .panel-card {
            min-width: 0;
            padding: 23px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .management-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-top: 18px;
        }

        .management-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .management-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .management-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #f6f6f7;
            color: #5b6069;
        }

        .management-text {
            min-width: 0;
            flex: 1;
        }

        .management-text strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .management-text small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .management-check {
            color: #b08d20;
            font-size: 14px;
        }

        .store-card {
            background: linear-gradient(145deg, #fff 0%, #fffdf7 100%);
        }

        .store-icon-large {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: #202124;
            color: var(--gold-light);
            font-size: 22px;
            margin-bottom: 17px;
        }

        .store-card h3 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .store-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .store-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 15px;
            border-radius: 9px;
            background: #202124;
            border: 1px solid #202124;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s, color .2s, border-color .2s;
        }

        .store-button:hover {
            color: #171717;
            background: var(--gold);
            border-color: var(--gold);
        }

        /* FOOTER */

        .dashboard-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 0 4px;
            color: #888f99;
            font-size: 11px;
        }

        .footer-brand {
            color: #a17a08;
            font-weight: 800;
        }

        /* MOBILE MENU */

        .menu-toggle {
            display: none;
            border: none;
            background: var(--sidebar-bg);
            color: var(--gold);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 18px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        /* TABLETS */

        @media (max-width: 1450px) {
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .main-content {
                padding: 23px;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .48);
                z-index: 999;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .menu-toggle {
                display: inline-block;
            }

            .topbar {
                align-items: flex-start;
            }

            .admin-badge {
                padding: 8px 10px;
                font-size: 11px;
            }

            .admin-avatar {
                width: 30px;
                height: 30px;
            }

            .welcome-banner {
                padding: 24px;
            }

            .welcome-icon {
                width: 75px;
                height: 75px;
                border-radius: 18px;
                font-size: 30px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .panel-card {
                padding: 19px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 13px;
            }

            .topbar {
                gap: 10px;
                margin-bottom: 22px;
            }

            .topbar-left {
                gap: 10px;
            }

            .page-title {
                font-size: 22px;
            }

            .page-subtitle {
                font-size: 12px;
            }

            .admin-badge {
                gap: 6px;
                padding: 7px;
            }

            .admin-avatar {
                width: 27px;
                height: 27px;
            }

            .welcome-banner {
                padding: 20px;
            }

            .welcome-title {
                font-size: 23px;
            }

            .welcome-text {
                font-size: 12px;
            }

            .welcome-icon {
                display: none;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 15px 12px;
                border-radius: 12px;
            }

            .stat-icon {
                width: 37px;
                height: 37px;
                font-size: 15px;
            }

            .stat-number {
                font-size: 25px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-bottom {
                font-size: 10px;
            }

            .section-title {
                font-size: 16px;
            }

            .section-tag {
                display: none;
            }

            .quick-link {
                padding: 15px;
            }

            .dashboard-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR: EXISTING MENU PRESERVED --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="brand">
            <i class="fa-solid fa-bag-shopping"></i> ShopEasy
        </div>

        <div class="sidebar-heading">Main Menu</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-item active">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-heading">Management</div>

        <a href="{{ route('admin.categories.index') }}" class="nav-item">
            <i class="fa-solid fa-layer-group"></i>
            <span>Categories</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="nav-item">
            <i class="fa-solid fa-box"></i>
            <span>Products</span>
        </a>

        <a href="{{ url('/admin/orders') }}" class="nav-item">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Orders</span>
        </a>

        <a href="{{ url('/admin/users') }}" class="nav-item">
            <i class="fa-solid fa-users"></i>
            <span>User Management</span>
        </a>

        <a href="{{ url('/admin/returns') }}" class="nav-item">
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

    {{-- MAIN DASHBOARD --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle"
                        id="menuToggle"
                        type="button"
                        aria-label="Open menu"
                        aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <div class="page-eyebrow">ShopEasy Administration</div>
                    <h1 class="page-title">Admin Dashboard</h1>
                    <p class="page-subtitle mb-0">
                        Manage your store, products, orders and customers from one place.
                    </p>
                </div>

            </div>

            <div class="admin-badge">
                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <span>Administrator</span>
            </div>

        </header>

        {{-- WELCOME BANNER --}}
        <section class="welcome-banner">

            <div class="welcome-content">
                <div class="welcome-label">
                    <i class="fa-solid fa-sparkles me-1"></i>
                    Your Store Workspace
                </div>

                <h2 class="welcome-title">Welcome to ShopEasy!</h2>

                <p class="welcome-text">
                    Everything you need to manage your online store is right here.
                    Review your store statistics and use the shortcuts below to
                    manage your products, orders, customers and return requests.
                </p>
            </div>

            <div class="welcome-icon">
                <i class="fa-solid fa-store"></i>
            </div>

        </section>

        {{-- STORE OVERVIEW --}}
        <section class="content-section">

            <div class="section-heading-row">
                <div>
                    <h2 class="section-title">Store Overview</h2>
                    <p class="section-description">
                        A quick overview of your current store records.
                    </p>
                </div>

                <span class="section-tag">
                    <i class="fa-solid fa-chart-simple"></i>
                    Live database counts
                </span>
            </div>

            <div class="stats-grid">

                <article class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon">
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <i class="fa-solid fa-ellipsis stat-symbol"></i>
                    </div>

                    <div class="stat-number">
                        {{ number_format($stats['products']) }}
                    </div>

                    <div class="stat-label">Total Products</div>

                    <div class="stat-bottom">
                        <i class="fa-solid fa-box-open"></i>
                        Store product records
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <i class="fa-solid fa-ellipsis stat-symbol"></i>
                    </div>

                    <div class="stat-number">
                        {{ number_format($stats['categories']) }}
                    </div>

                    <div class="stat-label">Total Categories</div>

                    <div class="stat-bottom">
                        <i class="fa-solid fa-folder-open"></i>
                        Product categories
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        <i class="fa-solid fa-ellipsis stat-symbol"></i>
                    </div>

                    <div class="stat-number">
                        {{ number_format($stats['orders']) }}
                    </div>

                    <div class="stat-label">Total Orders</div>

                    <div class="stat-bottom">
                        <i class="fa-solid fa-receipt"></i>
                        Order records
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <i class="fa-solid fa-ellipsis stat-symbol"></i>
                    </div>

                    <div class="stat-number">
                        {{ number_format($stats['users']) }}
                    </div>

                    <div class="stat-label">Registered Users</div>

                    <div class="stat-bottom">
                        <i class="fa-solid fa-user-check"></i>
                        Registered accounts
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon">
                            <i class="fa-solid fa-rotate-left"></i>
                        </div>
                        <i class="fa-solid fa-ellipsis stat-symbol"></i>
                    </div>

                    <div class="stat-number">
                        {{ number_format($stats['returns']) }}
                    </div>

                    <div class="stat-label">Return Requests</div>

                    <div class="stat-bottom">
                        <i class="fa-solid fa-clipboard-check"></i>
                        Return request records
                    </div>
                </article>

            </div>
        </section>

        {{-- QUICK ACTIONS --}}
        <section class="content-section">

            <div class="section-heading-row">
                <div>
                    <h2 class="section-title">Quick Actions</h2>
                    <p class="section-description">
                        Open a management section with one click.
                    </p>
                </div>
            </div>

            <div class="quick-grid">

                <a href="{{ route('admin.categories.index') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>Manage Categories</strong>
                        <small>View and manage product categories.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

                <a href="{{ route('admin.products.index') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>Manage Products</strong>
                        <small>Add, edit and manage store products.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

                <a href="{{ url('/admin/orders') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>Manage Orders</strong>
                        <small>Review orders and update their status.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

                <a href="{{ url('/admin/users') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>User Management</strong>
                        <small>View customers and update their details.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

                <a href="{{ url('/admin/returns') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>Return Requests</strong>
                        <small>Review return requests and refund status.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

                <a href="{{ route('home') }}" class="quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <div class="quick-link-content">
                        <strong>Visit Storefront</strong>
                        <small>Open the customer-facing website.</small>
                    </div>

                    <i class="fa-solid fa-arrow-right quick-link-arrow"></i>
                </a>

            </div>
        </section>

        {{-- MANAGEMENT INFORMATION --}}
        <section class="content-section">

            <div class="bottom-grid">

                <div class="panel-card">

                    <h2 class="section-title">Management Center</h2>

                    <p class="section-description">
                        The main areas available for managing ShopEasy.
                    </p>

                    <div class="management-list">

                        <div class="management-item">
                            <div class="management-icon">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>

                            <div class="management-text">
                                <strong>Product Catalogue</strong>
                                <small>Manage products and their categories.</small>
                            </div>

                            <i class="fa-solid fa-check management-check"></i>
                        </div>

                        <div class="management-item">
                            <div class="management-icon">
                                <i class="fa-solid fa-truck-fast"></i>
                            </div>

                            <div class="management-text">
                                <strong>Order Management</strong>
                                <small>Review orders and maintain order statuses.</small>
                            </div>

                            <i class="fa-solid fa-check management-check"></i>
                        </div>

                        <div class="management-item">
                            <div class="management-icon">
                                <i class="fa-solid fa-user-group"></i>
                            </div>

                            <div class="management-text">
                                <strong>Customer Management</strong>
                                <small>View customer profiles and order history.</small>
                            </div>

                            <i class="fa-solid fa-check management-check"></i>
                        </div>

                        <div class="management-item">
                            <div class="management-icon">
                                <i class="fa-solid fa-arrow-rotate-left"></i>
                            </div>

                            <div class="management-text">
                                <strong>Return Management</strong>
                                <small>Review requests and maintain return decisions.</small>
                            </div>

                            <i class="fa-solid fa-check management-check"></i>
                        </div>

                    </div>
                </div>

                <div class="panel-card store-card">

                    <div class="store-icon-large">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <h3>Your Storefront</h3>

                    <p>
                        Open the customer-facing ShopEasy website to review the
                        shopping experience and browse available products.
                    </p>

                    <a href="{{ route('home') }}" class="store-button">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        Visit Website
                    </a>

                </div>

            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="dashboard-footer">
            <div>
                <span class="footer-brand">ShopEasy</span>
                <span class="mx-1">·</span>
                Admin Dashboard
            </div>

            <div>
                Store management workspace
            </div>
        </footer>

    </main>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const toggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            if (!sidebar || !toggle || !overlay) {
                return;
            }

            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        if (toggle && sidebar && overlay) {
            toggle.addEventListener('click', function () {
                const isOpen = sidebar.classList.toggle('open');

                overlay.classList.toggle('show', isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
            });

            overlay.addEventListener('click', closeSidebar);

            document.querySelectorAll('.admin-sidebar .nav-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
        }
    </script>

</body>
</html>
