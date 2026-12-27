@extends('layouts.app')

@section('title', 'ShopEasy - Online Shopping')

@section('meta_description', 'ShopEasy - Discover quality products, great deals and a smooth online shopping experience.')

@section('content')

    {{-- =========================
         HERO
    ========================= --}}

    <section class="home-hero">

        <div class="container home-hero-grid">

            <div class="hero-content">

                <div class="hero-badge">
                    ✨ Welcome to ShopEasy
                </div>

                <h1>
                    Everything You Need.
                    <span>All in One Place.</span>
                </h1>

                <p>
                    Discover quality products across electronics, clothing,
                    home & kitchen, sports and more — all at great prices.
                </p>

                <div class="hero-actions">

                    <a href="{{ route('products.index') }}" class="hero-primary-btn">
                        Shop Now
                        <span>→</span>
                    </a>

                    <a href="{{ route('products.index') }}" class="hero-secondary-btn">
                        Explore Products
                    </a>

                </div>

                <div class="hero-trust">

                    <div class="trust-item">
                        <strong>100+</strong>
                        <span>Products</span>
                    </div>

                    <div class="trust-divider"></div>

                    <div class="trust-item">
                        <strong>4.5★</strong>
                        <span>Customer Rating</span>
                    </div>

                    <div class="trust-divider"></div>

                    <div class="trust-item">
                        <strong>Secure</strong>
                        <span>Shopping</span>
                    </div>

                </div>

            </div>


            {{-- Hero Visual --}}

            <div class="hero-visual">

                <div class="hero-glow"></div>

                <div class="floating-card floating-card-one">
                    <span class="floating-icon">🛍️</span>
                    <div>
                        <strong>Fresh Collection</strong>
                        <small>New products available</small>
                    </div>
                </div>

                <div class="hero-product-card">

                    <div class="hero-product-icon">
                        🛒
                    </div>

                    <span class="hero-product-label">
                        SHOP EASY
                    </span>

                    <h3>
                        Quality Shopping.
                        <br>
                        Made Simple.
                    </h3>

                    <div class="hero-card-line"></div>

                    <div class="hero-card-bottom">
                        <span>Explore now</span>
                        <span>→</span>
                    </div>

                </div>

                <div class="floating-card floating-card-two">
                    <span class="floating-icon">⚡</span>
                    <div>
                        <strong>Great Deals</strong>
                        <small>Save more on every order</small>
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- =========================
         SHOP BY CATEGORY
    ========================= --}}

    <section class="home-section category-section">

        <div class="container">

            <div class="section-heading">

                <div>
                    <span class="section-label">EXPLORE</span>

                    <h2>
                        Shop by Category
                    </h2>

                    <p>
                        Find exactly what you're looking for.
                    </p>
                </div>

                <a href="{{ route('products.index') }}" class="view-all-link">
                    View All
                    <span>→</span>
                </a>

            </div>


            <div class="category-grid">

                <a href="{{ route('products.index', ['category' => 1]) }}"
                   class="category-card category-electronics">

                    <div class="category-icon">
                        💻
                    </div>

                    <div class="category-info">
                        <h3>Electronics</h3>
                        <p>Laptops, mobiles & accessories</p>
                    </div>

                    <span class="category-arrow">→</span>

                </a>


                <a href="{{ route('products.index', ['category' => 2]) }}"
                   class="category-card category-clothing">

                    <div class="category-icon">
                        👕
                    </div>

                    <div class="category-info">
                        <h3>Clothing</h3>
                        <p>Fashion for everyone</p>
                    </div>

                    <span class="category-arrow">→</span>

                </a>


                <a href="{{ route('products.index', ['category' => 4]) }}"
                   class="category-card category-home">

                    <div class="category-icon">
                        🏠
                    </div>

                    <div class="category-info">
                        <h3>Home & Kitchen</h3>
                        <p>Make your home better</p>
                    </div>

                    <span class="category-arrow">→</span>

                </a>


                <a href="{{ route('products.index', ['category' => 5]) }}"
                   class="category-card category-sports">

                    <div class="category-icon">
                        🏋️
                    </div>

                    <div class="category-info">
                        <h3>Sports</h3>
                        <p>Fitness & active lifestyle</p>
                    </div>

                    <span class="category-arrow">→</span>

                </a>

            </div>

        </div>

    </section>


    {{-- =========================
         WHY SHOP EASY
    ========================= --}}

    <section class="home-section benefits-section">

        <div class="container">

            <div class="section-heading centered">

                <span class="section-label">WHY SHOPEASY</span>

                <h2>
                    A Better Way to Shop
                </h2>

                <p>
                    Everything is designed to make your shopping experience
                    simple, convenient and enjoyable.
                </p>

            </div>


            <div class="benefits-grid">

                <div class="benefit-card">

                    <div class="benefit-icon">
                        🚚
                    </div>

                    <h3>
                        Convenient Shopping
                    </h3>

                    <p>
                        Browse products, compare prices and shop comfortably
                        from one place.
                    </p>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">
                        🔒
                    </div>

                    <h3>
                        Secure Experience
                    </h3>

                    <p>
                        Your account and shopping experience are protected
                        with secure authentication.
                    </p>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">
                        💎
                    </div>

                    <h3>
                        Quality Products
                    </h3>

                    <p>
                        Discover carefully selected products across multiple
                        categories.
                    </p>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">
                        ⚡
                    </div>

                    <h3>
                        Simple & Fast
                    </h3>

                    <p>
                        Enjoy smooth navigation and an easy shopping journey
                        from product discovery to cart.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================
         CTA
    ========================= --}}

    <section class="home-cta">

        <div class="container">

            <div class="cta-content">

                <span class="section-label">
                    READY TO SHOP?
                </span>

                <h2>
                    Find Something You'll Love.
                </h2>

                <p>
                    Explore our collection and discover your next favourite
                    product.
                </p>

                <a href="{{ route('products.index') }}" class="hero-primary-btn">
                    Start Shopping
                    <span>→</span>
                </a>

            </div>

        </div>

    </section>

@endsection


@push('styles')

<style>

    /* =========================
       HERO
    ========================= */

    .home-hero {
        position: relative;
        overflow: hidden;

        background:
            radial-gradient(
                circle at 10% 20%,
                rgba(37, 99, 235, 0.09),
                transparent 30%
            ),
            radial-gradient(
                circle at 90% 70%,
                rgba(79, 70, 229, 0.08),
                transparent 32%
            );

        border-bottom: 1px solid #eef2f7;
    }

    .home-hero-grid {
        min-height: 650px;

        display: grid;
        grid-template-columns: 1.05fr 0.95fr;

        align-items: center;

        gap: 50px;
    }

    .hero-content {
        padding: 70px 0;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;

        padding: 8px 13px;

        margin-bottom: 22px;

        border: 1px solid #dbeafe;
        border-radius: 999px;

        background: #eff6ff;
        color: #2563eb;

        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .hero-content h1 {
        max-width: 680px;

        margin-bottom: 22px;

        color: #111827;

        font-size: clamp(42px, 5vw, 64px);
        line-height: 1.08;

        font-weight: 800;
        letter-spacing: -2.5px;
    }

    .hero-content h1 span {
        display: block;

        background: linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-content > p {
        max-width: 600px;

        margin-bottom: 30px;

        color: #64748b;

        font-size: 17px;
        line-height: 1.8;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 12px;

        margin-bottom: 40px;
    }

    .hero-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;

        padding: 13px 21px;

        border-radius: 11px;

        background: #2563eb;
        color: white;

        font-size: 14px;
        font-weight: 700;

        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.22);

        transition: all 0.25s ease;
    }

    .hero-primary-btn:hover {
        background: #1d4ed8;
        color: white;

        transform: translateY(-2px);

        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.28);
    }

    .hero-primary-btn span {
        font-size: 18px;
    }

    .hero-secondary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 12px 20px;

        border: 1px solid #dbe2ea;
        border-radius: 11px;

        background: white;
        color: #374151;

        font-size: 14px;
        font-weight: 700;

        transition: all 0.25s ease;
    }

    .hero-secondary-btn:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
    }


    /* Hero trust */

    .hero-trust {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .trust-item {
        display: flex;
        flex-direction: column;
    }

    .trust-item strong {
        color: #111827;
        font-size: 15px;
        font-weight: 800;
    }

    .trust-item span {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 500;
    }

    .trust-divider {
        width: 1px;
        height: 30px;
        background: #e2e8f0;
    }


    /* =========================
       HERO VISUAL
    ========================= */

    .hero-visual {
        position: relative;

        min-height: 500px;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-glow {
        position: absolute;

        width: 360px;
        height: 360px;

        border-radius: 50%;

        background: rgba(37, 99, 235, 0.10);

        filter: blur(45px);
    }

    .hero-product-card {
        position: relative;
        z-index: 2;

        width: min(390px, 80%);

        padding: 45px 40px;

        border-radius: 26px;

        background:
            linear-gradient(
                145deg,
                #111827,
                #1e3a8a
            );

        color: white;

        box-shadow:
            0 30px 70px rgba(15, 23, 42, 0.25);

        transform: rotate(-3deg);

        transition: transform 0.35s ease;
    }

    .hero-product-card:hover {
        transform: rotate(0deg) translateY(-5px);
    }

    .hero-product-icon {
        width: 70px;
        height: 70px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 35px;

        border-radius: 20px;

        background: rgba(255,255,255,0.12);

        font-size: 30px;
    }

    .hero-product-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;

        color: #93c5fd;
    }

    .hero-product-card h3 {
        margin: 14px 0 30px;

        font-size: 30px;
        line-height: 1.2;

        font-weight: 800;
    }

    .hero-card-line {
        height: 1px;
        background: rgba(255,255,255,0.18);

        margin-bottom: 18px;
    }

    .hero-card-bottom {
        display: flex;
        justify-content: space-between;

        color: #bfdbfe;

        font-size: 12px;
        font-weight: 600;
    }


    /* Floating cards */

    .floating-card {
        position: absolute;
        z-index: 3;

        display: flex;
        align-items: center;
        gap: 10px;

        padding: 12px 15px;

        border: 1px solid rgba(255,255,255,0.7);
        border-radius: 14px;

        background: rgba(255,255,255,0.92);

        box-shadow: 0 15px 35px rgba(15,23,42,0.10);

        backdrop-filter: blur(10px);
    }

    .floating-card strong {
        display: block;

        color: #111827;

        font-size: 11px;
        font-weight: 800;
    }

    .floating-card small {
        display: block;

        color: #94a3b8;

        font-size: 9px;
    }

    .floating-icon {
        width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background: #eff6ff;

        font-size: 16px;
    }

    .floating-card-one {
        top: 85px;
        left: 0;
    }

    .floating-card-two {
        right: 0;
        bottom: 85px;
    }


    /* =========================
       GENERAL SECTIONS
    ========================= */

    .home-section {
        padding: 90px 0;
    }

    .section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;

        gap: 20px;

        margin-bottom: 38px;
    }

    .section-label {
        display: block;

        margin-bottom: 8px;

        color: #2563eb;

        font-size: 10px;
        font-weight: 800;

        letter-spacing: 1.5px;
    }

    .section-heading h2 {
        color: #111827;

        font-size: 30px;
        font-weight: 800;

        letter-spacing: -0.8px;
    }

    .section-heading p {
        margin-top: 5px;

        color: #94a3b8;

        font-size: 13px;
    }

    .view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        color: #2563eb;

        font-size: 13px;
        font-weight: 700;
    }

    .view-all-link span {
        font-size: 17px;

        transition: transform 0.2s ease;
    }

    .view-all-link:hover span {
        transform: translateX(4px);
    }


    /* =========================
       CATEGORIES
    ========================= */

    .category-section {
        background: white;
    }

    .category-grid {
        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 16px;
    }

    .category-card {
        position: relative;

        min-height: 190px;

        display: flex;
        flex-direction: column;
        justify-content: space-between;

        padding: 23px;

        overflow: hidden;

        border: 1px solid #e5e7eb;
        border-radius: 17px;

        background: #fff;

        transition: all 0.28s ease;
    }

    .category-card::before {
        content: '';

        position: absolute;

        width: 130px;
        height: 130px;

        right: -45px;
        top: -45px;

        border-radius: 50%;

        background: #eff6ff;

        transition: transform 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-5px);

        border-color: #bfdbfe;

        box-shadow: 0 18px 35px rgba(15,23,42,0.08);
    }

    .category-card:hover::before {
        transform: scale(1.4);
    }

    .category-icon {
        position: relative;
        z-index: 1;

        width: 48px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 13px;

        background: #eff6ff;

        font-size: 22px;
    }

    .category-info {
        position: relative;
        z-index: 1;
    }

    .category-info h3 {
        margin-bottom: 3px;

        color: #111827;

        font-size: 16px;
        font-weight: 800;
    }

    .category-info p {
        color: #94a3b8;

        font-size: 11px;
    }

    .category-arrow {
        position: absolute;

        right: 20px;
        bottom: 20px;

        color: #2563eb;

        font-size: 18px;

        transition: transform 0.2s ease;
    }

    .category-card:hover .category-arrow {
        transform: translateX(4px);
    }


    /* =========================
       BENEFITS
    ========================= */

    .benefits-section {
        background: #f8fafc;
    }

    .centered {
        display: block;

        max-width: 650px;

        margin: 0 auto 42px;

        text-align: center;
    }

    .centered p {
        max-width: 550px;
        margin: 8px auto 0;
    }

    .benefits-grid {
        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 16px;
    }

    .benefit-card {
        padding: 28px 23px;

        border: 1px solid #e5e7eb;
        border-radius: 16px;

        background: white;

        transition: all 0.25s ease;
    }

    .benefit-card:hover {
        transform: translateY(-4px);

        border-color: #dbeafe;

        box-shadow: 0 15px 30px rgba(15,23,42,0.06);
    }

    .benefit-icon {
        width: 44px;
        height: 44px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-bottom: 18px;

        border-radius: 12px;

        background: #eff6ff;

        font-size: 20px;
    }

    .benefit-card h3 {
        margin-bottom: 7px;

        color: #111827;

        font-size: 15px;
        font-weight: 800;
    }

    .benefit-card p {
        color: #94a3b8;

        font-size: 12px;
        line-height: 1.7;
    }


    /* =========================
       CTA
    ========================= */

    .home-cta {
        padding: 20px 0 90px;
        background: #f8fafc;
    }

    .cta-content {
        position: relative;

        overflow: hidden;

        padding: 60px 30px;

        border-radius: 24px;

        text-align: center;

        background:
            radial-gradient(
                circle at 10% 20%,
                rgba(96,165,250,0.18),
                transparent 35%
            ),
            radial-gradient(
                circle at 90% 80%,
                rgba(129,140,248,0.18),
                transparent 35%
            ),
            #111827;

        color: white;
    }

    .cta-content .section-label {
        color: #93c5fd;
    }

    .cta-content h2 {
        margin-bottom: 10px;

        font-size: 34px;
        font-weight: 800;

        letter-spacing: -1px;
    }

    .cta-content p {
        margin-bottom: 25px;

        color: #9ca3af;

        font-size: 14px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1050px) {

        .home-hero-grid {
            grid-template-columns: 1fr;

            min-height: auto;

            padding-top: 50px;
            padding-bottom: 50px;
        }

        .hero-content {
            padding: 20px 0;
            text-align: center;
        }

        .hero-content > p {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-actions,
        .hero-trust {
            justify-content: center;
        }

        .hero-visual {
            min-height: 430px;
        }

        .category-grid,
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }


    @media (max-width: 650px) {

        .home-section {
            padding: 65px 0;
        }

        .hero-content h1 {
            font-size: 40px;
            letter-spacing: -1.5px;
        }

        .hero-content > p {
            font-size: 14px;
        }

        .hero-actions {
            flex-direction: column;
        }

        .hero-primary-btn,
        .hero-secondary-btn {
            width: 100%;
        }

        .hero-trust {
            gap: 12px;
        }

        .trust-divider {
            height: 25px;
        }

        .hero-visual {
            min-height: 350px;
        }

        .hero-product-card {
            width: 78%;
            padding: 30px;
        }

        .hero-product-card h3 {
            font-size: 23px;
        }

        .floating-card {
            transform: scale(0.82);
        }

        .floating-card-one {
            left: -15px;
        }

        .floating-card-two {
            right: -15px;
        }

        .section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .category-grid,
        .benefits-grid {
            grid-template-columns: 1fr;
        }

        .cta-content {
            padding: 45px 20px;
        }

        .cta-content h2 {
            font-size: 27px;
        }
    }

</style>

@endpush