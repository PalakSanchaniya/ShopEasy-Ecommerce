@extends('layouts.app')

@section('title', 'Shopping Cart - ShopEasy')

@section('content')

<div class="cart-page">
    <div class="container">

    <div class="cart-header">
        <div>
            <span class="cart-eyebrow">SHOPEASY</span>
            <h1>Your Shopping Cart</h1>
            <p>Review your selected products before checkout.</p>
        </div>

        <a href="{{ route('products.index') }}" class="continue-shopping">
            <span>←</span> Continue Shopping
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            <span class="success-icon">✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if($cartItems->count() > 0)

        @php
            $subtotal = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        @endphp

        <div class="cart-layout">

            <div class="cart-items">

                <div class="cart-list-heading">
                    <div>
                        <h2>Cart Items</h2>
                        <span>{{ $cartItems->sum('quantity') }} item(s) in your cart</span>
                    </div>
                </div>

                @foreach($cartItems as $item)

                    <div class="cart-item">

                        <a href="{{ route('products.show', $item->product->id) }}"
                           class="cart-product-image">

                            @if($item->product->image)
                                <img
                                    src="{{ asset('images/' . $item->product->image) }}"
                                    alt="{{ $item->product->name }}"
                                >
                            @else
                                <div class="no-image">No Image</div>
                            @endif

                        </a>

                        <div class="cart-product-info">

                            <span class="product-category">
                                {{ optional($item->product->category)->name ?? 'Product' }}
                            </span>

                            <h3>
                                <a href="{{ route('products.show', $item->product->id) }}">
                                    {{ $item->product->name }}
                                </a>
                            </h3>

                            @if($item->product->brand)
                                <p class="product-brand">
                                    {{ $item->product->brand }}
                                </p>
                            @endif

                            <div class="product-price">
                                ₹{{ number_format($item->product->price, 2) }}
                                <span class="each-label">/ item</span>
                            </div>

                            <div class="mobile-item-total">
                                Total:
                                <strong>₹{{ number_format($item->product->price * $item->quantity, 2) }}</strong>
                            </div>

                        </div>

                        <div class="cart-quantity">
                            <span>Quantity</span>
                            <strong>{{ $item->quantity }}</strong>
                        </div>

                        <div class="cart-total">
                            <span>Item Total</span>
                            <strong>
                                ₹{{ number_format($item->product->price * $item->quantity, 2) }}
                            </strong>
                        </div>

                        <form
                            action="{{ route('cart.remove', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Remove this product from your cart?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="remove-btn"
                                    aria-label="Remove {{ $item->product->name }}"
                                    title="Remove item">
                                ×
                            </button>
                        </form>

                    </div>

                @endforeach

                <a href="{{ route('products.index') }}" class="back-to-shopping">
                    <span>←</span> Add more products
                </a>

            </div>


            <aside class="cart-summary">

                <div class="summary-heading">
                    <div>
                        <span class="summary-eyebrow">YOUR ORDER</span>
                        <h2>Order Summary</h2>
                    </div>

                    <div class="summary-bag-icon">🛍️</div>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>₹{{ number_format($subtotal, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Delivery charges</span>
                    <strong class="free">FREE</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <div>
                        <span>Grand Total</span>
                        <small>Inclusive of listed prices</small>
                    </div>

                    <strong>₹{{ number_format($subtotal, 2) }}</strong>
                </div>
                
<a class="checkout-btn" href="{{ route('checkout.index') }}">
    Continue to Checkout
    <span>→</span>
</a>             
                <p class="checkout-note">
                    Checkout will be available once order placement is set up.
                </p>

                <div class="summary-assurance">
                    <span class="assurance-icon">🔒</span>
                    <div>
                        <strong>Your shopping session</strong>
                        <span>Your cart is linked to your account.</span>
                    </div>
                </div>

            </aside>

        </div>

    @else

        <div class="empty-cart">

            <div class="empty-cart-visual">
                <div class="empty-cart-icon">🛒</div>
                <span class="empty-cart-spark spark-one">✦</span>
                <span class="empty-cart-spark spark-two">✧</span>
            </div>

            <span class="empty-cart-label">NOTHING HERE YET</span>

            <h2>Your cart is empty</h2>

            <p>
                Looks like you haven't added anything to your cart yet.
                Explore our collection and find something you'll love.
            </p>

            <a href="{{ route('products.index') }}" class="shop-now-btn">
                Start Shopping <span>→</span>
            </a>

            <div class="empty-cart-note">
                <span>✓</span> Your next favourite find is waiting.
            </div>

        </div>

    @endif

</div>

</div>

<style>
    .cart-page {
        min-height: 80vh;
        padding: 48px 0 78px;
        background: #f8fafc;
        color: #0f172a;
    }

    .cart-page,
    .cart-page * {
        box-sizing: border-box;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        margin-bottom: 32px;
    }

    .cart-eyebrow {
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .cart-header h1 {
        margin: 8px 0;
        color: #0f172a;
        font-size: clamp(28px, 3vw, 38px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .cart-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .continue-shopping {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 12px 17px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: white;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: border-color .22s ease, background .22s ease,
                    transform .22s ease, box-shadow .22s ease;
    }

    .continue-shopping:hover {
        color: #1d4ed8;
        border-color: #93c5fd;
        background: #fafdff;
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(37, 99, 235, .08);
    }

    .success-message {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 17px;
        margin-bottom: 23px;
        border: 1px solid #a7f3d0;
        border-radius: 12px;
        background: #ecfdf5;
        color: #047857;
        font-size: 14px;
        font-weight: 600;
    }

    .success-icon {
        display: grid;
        place-items: center;
        width: 23px;
        height: 23px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #d1fae5;
    }

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 24px;
        align-items: start;
    }

    .cart-items {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .cart-list-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2px 5px;
    }

    .cart-list-heading h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 19px;
        font-weight: 800;
    }

    .cart-list-heading span {
        color: #64748b;
        font-size: 12px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 94px minmax(0, 1fr) 62px 112px 34px;
        gap: 16px;
        align-items: center;
        padding: 17px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: white;
        transition: border-color .22s ease, box-shadow .22s ease,
                    transform .22s ease;
    }

    .cart-item:hover {
        border-color: #cbdcf8;
        box-shadow: 0 10px 26px rgba(15, 23, 42, .045);
        transform: translateY(-2px);
    }

    .cart-product-image {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 94px;
        height: 100px;
        overflow: hidden;
        border-radius: 12px;
        background: #f8fafc;
        text-decoration: none;
    }

    .cart-product-image img {
        display: block;
        width: 100%;
        height: 100%;
        padding: 5px;
        object-fit: contain;
        transition: transform .25s ease;
    }

    .cart-item:hover .cart-product-image img {
        transform: scale(1.045);
    }

    .no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: #94a3b8;
        font-size: 12px;
    }

    .cart-product-info {
        min-width: 0;
    }

    .product-category {
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .cart-product-info h3 {
        margin: 6px 0;
        font-size: 15px;
        line-height: 1.45;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .cart-product-info h3 a {
        color: #0f172a;
        text-decoration: none;
        transition: color .2s ease;
    }

    .cart-product-info h3 a:hover {
        color: #2563eb;
    }

    .product-brand {
        margin: 0 0 7px;
        color: #64748b;
        font-size: 12px;
    }

    .product-price {
        color: #2563eb;
        font-size: 14px;
        font-weight: 800;
    }

    .each-label {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 500;
    }

    .cart-quantity span,
    .cart-total span {
        display: block;
        margin-bottom: 6px;
        color: #94a3b8;
        font-size: 10px;
    }

    .cart-quantity strong,
    .cart-total strong {
        color: #0f172a;
        font-size: 13px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .cart-item form {
        margin: 0;
    }

    .remove-btn {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid #fee2e2;
        border-radius: 9px;
        background: #fff7f7;
        color: #dc2626;
        font-size: 21px;
        line-height: 1;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease,
                    border-color .2s ease;
    }

    .remove-btn:hover {
        border-color: #fecaca;
        background: #fee2e2;
        transform: scale(1.06);
    }

    .remove-btn:focus-visible,
    .checkout-btn:focus-visible,
    .shop-now-btn:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    .mobile-item-total {
        display: none;
    }

    .back-to-shopping {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        align-self: flex-start;
        margin-top: 5px;
        color: #64748b;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: color .2s ease;
    }

    .back-to-shopping:hover {
        color: #2563eb;
    }

    .back-to-shopping span {
        transition: transform .2s ease;
    }

    .back-to-shopping:hover span {
        transform: translateX(-3px);
    }

    .cart-summary {
        position: sticky;
        top: 92px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: white;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .045);
    }

    .summary-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .summary-eyebrow {
        display: block;
        margin-bottom: 6px;
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .summary-heading h2 {
        margin: 0;
        color: #0f172a;
        font-size: 20px;
        font-weight: 800;
    }

    .summary-bag-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #eff6ff;
        font-size: 20px;
    }

    .summary-row,
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin: 17px 0;
        color: #64748b;
        font-size: 13px;
    }

    .summary-row strong {
        color: #0f172a;
        font-weight: 750;
        text-align: right;
    }

    .summary-row .free {
        color: #059669;
        font-weight: 800;
    }

    .summary-divider {
        height: 1px;
        margin: 21px 0;
        background: #e2e8f0;
    }

    .summary-total {
        align-items: center;
        margin: 0 0 22px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .summary-total span {
        display: block;
        margin-bottom: 5px;
    }

    .summary-total small {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.5;
    }

    .summary-total strong {
        color: #2563eb;
        font-size: 19px;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .checkout-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 14px 12px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        font-size: 13px;
        font-weight: 800;
        cursor: not-allowed;
        opacity: .72;
    }

    .checkout-btn span {
        font-size: 17px;
    }

    .checkout-note {
        margin: 10px 0 20px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.6;
        text-align: center;
    }

    .summary-assurance {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px;
        border: 1px solid #e8edf5;
        border-radius: 11px;
        background: #f8fafc;
    }

    .assurance-icon {
        font-size: 16px;
    }

    .summary-assurance strong {
        display: block;
        margin-bottom: 4px;
        color: #334155;
        font-size: 11px;
    }

    .summary-assurance span:last-child {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.5;
    }

    /* Empty cart */

    .empty-cart {
        position: relative;
        overflow: hidden;
        padding: 55px 22px;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        background: white;
        text-align: center;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .empty-cart:hover {
        border-color: #d5e3fa;
        box-shadow: 0 12px 32px rgba(15, 23, 42, .035);
    }

    .empty-cart-visual {
        position: relative;
        display: grid;
        place-items: center;
        width: 92px;
        height: 92px;
        margin: 0 auto 20px;
        border-radius: 25px;
        background: linear-gradient(145deg, #eff6ff, #f8fafc);
    }

    .empty-cart-icon {
        font-size: 43px;
        transition: transform .25s ease;
    }

    .empty-cart:hover .empty-cart-icon {
        transform: translateY(-3px);
    }

    .empty-cart-spark {
        position: absolute;
        color: #60a5fa;
    }

    .spark-one {
        top: 10px;
        right: 8px;
        font-size: 17px;
    }

    .spark-two {
        bottom: 12px;
        left: 9px;
        font-size: 20px;
    }

    .empty-cart-label {
        display: inline-block;
        margin-bottom: 10px;
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .empty-cart h2 {
        margin: 0 0 10px;
        color: #0f172a;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .empty-cart p {
        max-width: 430px;
        margin: 0 auto 24px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
    }

    .shop-now-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 13px 21px;
        border: 1px solid #2563eb;
        border-radius: 11px;
        background: #2563eb;
        color: white;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(37, 99, 235, .16);
        transition: background .22s ease, box-shadow .22s ease,
                    transform .22s ease;
    }

    .shop-now-btn:hover {
        background: #1d4ed8;
        color: white;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .22);
        transform: translateY(-2px);
    }

    .shop-now-btn span {
        transition: transform .2s ease;
    }

    .shop-now-btn:hover span {
        transform: translateX(3px);
    }

    .empty-cart-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 23px;
        color: #94a3b8;
        font-size: 11px;
    }

    .empty-cart-note span {
        display: grid;
        place-items: center;
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #059669;
        font-size: 10px;
    }

    @media (max-width: 1100px) {
        .cart-layout {
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 18px;
        }

        .cart-item {
            grid-template-columns: 80px minmax(0, 1fr) 52px 92px 30px;
            gap: 11px;
            padding: 13px;
        }

        .cart-product-image {
            width: 80px;
            height: 88px;
        }

        .cart-summary {
            padding: 20px;
        }
    }

    @media (max-width: 850px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .cart-summary {
            position: static;
        }

        .cart-item {
            grid-template-columns: 90px minmax(0, 1fr) 55px 100px 32px;
            gap: 13px;
            padding: 15px;
        }

        .cart-product-image {
            width: 90px;
            height: 92px;
        }
    }

    @media (max-width: 600px) {
        .cart-page {
            padding: 30px 0 48px;
        }

        .cart-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 18px;
            margin-bottom: 25px;
        }

        .cart-header h1 {
            font-size: 29px;
        }

        .cart-header p {
            font-size: 13px;
        }

        .cart-item {
            grid-template-columns: 72px minmax(0, 1fr) 32px;
            gap: 12px;
            padding: 12px;
        }

        .cart-product-image {
            width: 72px;
            height: 78px;
            grid-row: span 1;
        }

        .cart-product-info h3 {
            font-size: 13px;
        }

        .product-category {
            font-size: 9px;
        }

        .product-brand {
            font-size: 11px;
        }

        .product-price {
            font-size: 13px;
        }

        .cart-quantity,
        .cart-total {
            display: none;
        }

        .mobile-item-total {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 11px;
        }

        .mobile-item-total strong {
            color: #0f172a;
        }

        .cart-item form {
            align-self: start;
        }

        .remove-btn {
            width: 30px;
            height: 30px;
        }

        .cart-summary {
            padding: 20px;
        }

        .empty-cart {
            padding: 42px 17px;
        }

        .empty-cart h2 {
            font-size: 22px;
        }

        .empty-cart p {
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .cart-page *,
        .cart-page *::before,
        .cart-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>

@endsection
