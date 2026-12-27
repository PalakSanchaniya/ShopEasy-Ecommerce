<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ShopEasy')</title>
    <meta name="description" content="@yield('meta_description', 'ShopEasy - Your trusted online shopping destination.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #eff6ff;
            --dark: #111827;
            --text: #374151;
            --muted: #6b7280;
            --white: #ffffff;
            --bg: #f8fafc;
            --border: #e5e7eb;
            --success: #16a34a;
            --danger: #dc2626;
            --shadow-sm: 0 2px 8px rgba(15,23,42,.06);
            --shadow-md: 0 8px 25px rgba(15,23,42,.08);
            --radius: 14px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select, textarea {
            font-family: inherit;
        }

        /* NAVBAR */
        .site-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(229,231,235,.8);
        }

        .navbar-container {
            max-width: 1280px;
            margin: auto;
            padding: 0 24px;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: #172033;
            transition: transform .25s ease;
        }

        .brand:hover {
            transform: translateY(-1px);
        }

        .brand span {
            color: var(--primary);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg,#2563eb,#1d4ed8);
            color: white;
            font-size: 21px;
            box-shadow: 0 8px 20px rgba(37,99,235,.22);
            transition: all .25s ease;
        }

        .brand:hover .brand-icon {
            transform: rotate(-4deg) scale(1.05);
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link {
            padding: 9px 12px;
            color: #4b5563;
            font-size: 13px;
            font-weight: 600;
            border-radius: 9px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }

        .nav-icon {
            position: relative;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: white;
            color: #4b5563;
            font-size: 17px;
            transition: all .2s ease;
        }

        .nav-icon:hover {
            color: var(--primary);
            border-color: #bfdbfe;
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        .account-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 10px 5px 5px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            transition: all .2s ease;
        }

        .account-link:hover {
            border-color: #bfdbfe;
            background: var(--primary-light);
        }

        .account-avatar {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #dbeafe;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
        }

        .account-name {
            max-width: 100px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            font-size: 12px;
            font-weight: 700;
            color: var(--dark);
        }

        .login-btn,
        .register-btn {
            padding: 9px 13px;
            border: 1px solid var(--primary);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .login-btn {
            background: var(--primary);
            color: white;
        }

        .login-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .register-btn {
            color: var(--primary);
            background: white;
        }

        .register-btn:hover {
            background: var(--primary-light);
        }

        /* MAIN */
        .site-main {
            min-height: calc(100vh - 76px);
        }

        .container {
            width: min(1280px, calc(100% - 48px));
            margin: 0 auto;
        }

        /* ALERTS */
        .alert-wrapper {
            width: min(1280px, calc(100% - 48px));
            margin: 20px auto 0;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* FOOTER */
        .site-footer {
            margin-top: 80px;
            background: #111827;
            color: #d1d5db;
        }

        .footer-container {
            max-width: 1280px;
            margin: auto;
            padding: 60px 24px 25px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 45px;
        }

        .footer-brand {
            color: white;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .footer-brand span {
            color: #60a5fa;
        }

        .footer-description {
            max-width: 330px;
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.8;
        }

        .footer-title {
            color: white;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-links a {
            color: #9ca3af;
            font-size: 13px;
            transition: color .2s ease;
        }

        .footer-links a:hover {
            color: #60a5fa;
        }

        .footer-bottom {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #374151;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #9ca3af;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .navbar-container {
                gap: 12px;
            }

            .main-nav {
                display: none;
            }

            .footer-grid {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media (max-width: 650px) {
            .navbar-container {
                min-height: 68px;
                padding: 8px 12px;
                gap: 8px;
            }

            .brand {
                font-size: 19px;
                gap: 6px;
            }

            .brand-icon {
                width: 35px;
                height: 35px;
                font-size: 18px;
            }

            .nav-actions {
                gap: 5px;
            }

            .nav-icon {
                width: 35px;
                height: 35px;
            }

            .account-link {
                padding: 3px;
            }

            .account-name {
                display: none;
            }

            .login-btn,
            .register-btn {
                padding: 8px 9px;
                font-size: 11px;
            }

            .container,
            .alert-wrapper {
                width: min(100% - 32px, 1280px);
            }

            .footer-container {
                padding: 40px 20px 22px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }

        @media (max-width: 390px) {
            .brand {
                font-size: 17px;
            }

            .brand-icon {
                width: 32px;
                height: 32px;
            }

            .nav-actions {
                gap: 4px;
            }

            .register-btn {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <header class="site-navbar">
        <div class="navbar-container">

            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">🛍️</div>
                <span style="color:#172033">Shop<span>Easy</span></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ url('/') }}"
                   class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>

                <a href="{{ route('products.index') }}"
                   class="nav-link {{ request()->is('products*') ? 'active' : '' }}">Products</a>

                <a href="{{ url('/about') }}"
                   class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>

                <a href="{{ url('/contact') }}"
                   class="nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('products.index') }}"
                   class="nav-icon" title="Search" aria-label="Search">🔍</a>

                @auth
                    <a href="{{ route('cart.index') }}"
                       class="nav-icon" title="Cart" aria-label="Cart">🛒</a>

                    <a href="{{ route('orders.index') }}"
                       class="nav-icon" title="My Orders" aria-label="My Orders">📦</a>

                    <a href="{{ route('profile.edit') }}"
                       class="account-link" title="My Account">
                        <span class="account-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="account-name">
                            {{ auth()->user()->name }}
                        </span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="login-btn">Login</a>
                    <a href="{{ route('register') }}" class="register-btn">Register</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="alert-wrapper">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-wrapper">
            <div class="alert alert-error">{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert-wrapper">
            <div class="alert alert-error">
                <ul style="padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">

                <div>
                    <div class="footer-brand">Shop<span>Easy</span></div>
                    <p class="footer-description">
                        Your trusted destination for quality products,
                        great deals and a smooth online shopping experience.
                    </p>
                </div>

                <div>
                    <h4 class="footer-title">Shop</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('products.index') }}">All Products</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Account</h4>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('profile.edit') }}">My Account</a></li>
                            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Create Account</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} ShopEasy. All rights reserved.</span>
                <span>Built with Laravel</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
