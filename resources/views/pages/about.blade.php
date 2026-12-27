@extends('layouts.app')

@section('title', 'About Us - ShopEasy')

@section('content')
<style>
    .about-page {
        --about-blue: #2563eb;
        --about-dark: #0f172a;
        --about-muted: #64748b;
        color: var(--about-dark);
        background: #f8fafc;
        overflow: hidden;
    }

    .about-hero {
        position: relative;
        padding: 90px 20px 100px;
        color: #fff;
        text-align: center;
        background:
            radial-gradient(circle at 15% 20%, rgba(96,165,250,.35), transparent 28%),
            radial-gradient(circle at 85% 75%, rgba(129,140,248,.35), transparent 30%),
            linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #2563eb 100%);
    }

    .about-hero::before,
    .about-hero::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        pointer-events: none;
    }

    .about-hero::before {
        width: 300px;
        height: 300px;
        top: -150px;
        left: -80px;
    }

    .about-hero::after {
        width: 400px;
        height: 400px;
        right: -150px;
        bottom: -250px;
    }

    .about-hero-content {
        position: relative;
        z-index: 1;
        max-width: 850px;
        margin: auto;
    }

    .about-eyebrow {
        display: inline-block;
        padding: 8px 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 50px;
        background: rgba(255,255,255,.10);
        color: #dbeafe;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .about-hero h1 {
        margin: 0 0 20px;
        color: #fff;
        font-size: clamp(38px, 6vw, 64px);
        font-weight: 850;
        letter-spacing: -2px;
        line-height: 1.12;
    }

    .about-hero h1 span {
        color: #bfdbfe;
    }

    .about-hero p {
        max-width: 680px;
        margin: auto;
        color: #e2e8f0;
        font-size: 17px;
        line-height: 1.9;
    }

    .about-main {
        max-width: 1150px;
        margin: auto;
        padding: 75px 22px;
    }

    .about-intro {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 55px;
        margin-bottom: 75px;
    }

    .about-section-label {
        display: inline-block;
        margin-bottom: 13px;
        color: var(--about-blue);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .about-intro h2,
    .about-values-heading h2 {
        margin: 0 0 18px;
        color: #0f172a;
        font-size: clamp(28px, 4vw, 39px);
        font-weight: 850;
        line-height: 1.25;
        letter-spacing: -1px;
    }

    .about-intro p {
        color: var(--about-muted);
        font-size: 15px;
        line-height: 1.9;
    }

    .about-highlight {
        position: relative;
        padding: 35px;
        border: 1px solid #dbeafe;
        border-radius: 24px;
        background: linear-gradient(145deg, #eff6ff, #fff 75%);
        box-shadow: 0 18px 45px rgba(37,99,235,.08);
    }

    .about-highlight-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        border-radius: 17px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 27px;
    }

    .about-highlight h3 {
        margin-bottom: 12px;
        color: #0f172a;
        font-size: 23px;
        font-weight: 800;
    }

    .about-highlight p {
        margin: 0;
    }

    .about-values-heading {
        max-width: 650px;
        margin: 0 auto 35px;
        text-align: center;
    }

    .about-values-heading p {
        color: var(--about-muted);
        line-height: 1.8;
    }

    .about-values {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .about-value-card {
        padding: 30px 25px;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        background: #fff;
        transition: border-color .25s ease, box-shadow .25s ease,
                    transform .25s ease;
    }

    .about-value-card:hover {
        transform: translateY(-5px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 35px rgba(15,23,42,.08);
    }

    .about-value-icon {
        display: flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border-radius: 15px;
        background: #eff6ff;
        font-size: 24px;
    }

    .about-value-card h3 {
        margin-bottom: 10px;
        color: #0f172a;
        font-size: 19px;
        font-weight: 800;
    }

    .about-value-card p {
        margin: 0;
        color: var(--about-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    .about-cta {
        margin-top: 75px;
        padding: 45px 25px;
        border-radius: 25px;
        background: linear-gradient(120deg, #172554, #1d4ed8);
        text-align: center;
        color: #fff;
        box-shadow: 0 20px 45px rgba(29,78,216,.16);
    }

    .about-cta h2 {
        margin-bottom: 13px;
        color: #fff;
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 850;
    }

    .about-cta p {
        margin-bottom: 25px;
        color: #dbeafe;
        line-height: 1.8;
    }

    .about-cta a {
        display: inline-block;
        padding: 13px 25px;
        border-radius: 10px;
        background: #fff;
        color: #1d4ed8;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: background .2s ease, transform .2s ease;
    }

    .about-cta a:hover {
        transform: translateY(-2px);
        background: #dbeafe;
        color: #1e40af;
    }

    @media (max-width: 768px) {
        .about-hero {
            padding: 65px 20px 75px;
        }

        .about-intro {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .about-values {
            grid-template-columns: 1fr;
        }

        .about-main {
            padding: 50px 18px;
        }

        .about-cta {
            margin-top: 50px;
            padding: 35px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .about-value-card,
        .about-cta a {
            transition: none;
        }

        .about-value-card:hover,
        .about-cta a:hover {
            transform: none;
        }
    }
</style>

<div class="about-page">
    <section class="about-hero">
        <div class="about-hero-content">
            <span class="about-eyebrow">Get to know us</span>

            <h1>
                Shopping made<br>
                <span>simple & enjoyable.</span>
            </h1>

            <p>
                Welcome to ShopEasy — your online shopping destination.
                Explore products, discover great value, and enjoy a simple
                way to shop from one place.
            </p>
        </div>
    </section>

    <main class="about-main">
        <section class="about-intro">
            <div>
                <span class="about-section-label">Who we are</span>

                <h2>A simpler way to shop online.</h2>

                <p>
                    ShopEasy is an online shopping platform designed to make
                    browsing and purchasing products convenient. Our goal is
                    to give customers a clear, easy-to-use shopping experience.
                </p>

                <p>
                    From exploring products to managing your cart and orders,
                    ShopEasy brings essential shopping features together in
                    one place.
                </p>
            </div>

            <div class="about-highlight">
                <div class="about-highlight-icon">🛍️</div>

                <h3>Everything starts with you.</h3>

                <p>
                    We focus on straightforward navigation, accessible
                    product information, and a smooth shopping journey
                    that helps customers shop with confidence.
                </p>
            </div>
        </section>

        <section>
            <div class="about-values-heading">
                <span class="about-section-label">What matters to us</span>

                <h2>Our shopping principles</h2>

                <p>
                    The ideas behind the ShopEasy experience.
                </p>
            </div>

            <div class="about-values">
                <article class="about-value-card">
                    <div class="about-value-icon">✨</div>
                    <h3>Simple Experience</h3>
                    <p>
                        Browse products and find the information you need
                        through a clean, straightforward interface.
                    </p>
                </article>

                <article class="about-value-card">
                    <div class="about-value-icon">🔎</div>
                    <h3>Easy Discovery</h3>
                    <p>
                        Explore the product catalogue and use available
                        search and filtering options to find products.
                    </p>
                </article>

                <article class="about-value-card">
                    <div class="about-value-icon">💙</div>
                    <h3>Customer Focus</h3>
                    <p>
                        Keep shopping essentials such as the cart, checkout,
                        and order details accessible in one place.
                    </p>
                </article>
            </div>
        </section>

        <section class="about-cta">
            <h2>Ready to explore ShopEasy?</h2>

            <p>
                Discover products and find something that suits you.
            </p>

            <a href="{{ route('products.index') }}">
                Explore Products &rarr;
            </a>
        </section>
    </main>
</div>
@endsection