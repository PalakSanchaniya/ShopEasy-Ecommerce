@extends('layouts.app')

@section('title', $product->name . ' - ShopEasy')

@section('content')

<div class="product-detail-page">

    {{-- Breadcrumb --}}
    <div class="detail-container">
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ route('products.index') }}">Products</a>
            <span>›</span>
            <span>{{ $product->name }}</span>
        </div>
    </div>


    {{-- Product Detail --}}
    <section class="product-section">

        <div class="detail-container">

            <div class="product-detail-card">

                {{-- Product Image --}}
                <div class="product-gallery">

                    @if($product->old_price && $product->old_price > $product->price)
                        @php
                            $discount = round(
                                (($product->old_price - $product->price)
                                / $product->old_price) * 100
                            );
                        @endphp

                        <span class="discount-badge">
                            {{ $discount }}% OFF
                        </span>
                    @endif

                    <div class="main-image-box">

                        @if($product->image)
                            <img
                                src="{{ asset('images/' . $product->image) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <div class="no-image">
                                No Image Available
                            </div>
                        @endif

                    </div>

                    <div class="image-note">
                        <span>↔</span>
                        High quality product image
                    </div>

                </div>


                {{-- Product Information --}}
                <div class="product-information">

                    <div class="product-category">
                        {{ $product->category->name ?? 'Product' }}

                        @if($product->subcategory)
                            <span>•</span>
                            {{ $product->subcategory->name }}
                        @endif
                    </div>


                    <h1 class="product-title">
                        {{ $product->name }}
                    </h1>


                    {{-- Rating --}}
                    <div class="rating-row">

                        <div class="rating-stars">

                            @php
                                $rating = round($product->rating);
                            @endphp

                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating)
                                    <span>★</span>
                                @else
                                    <span class="empty-star">★</span>
                                @endif
                            @endfor

                        </div>

                        <strong>
                            {{ number_format($product->rating, 1) }}
                        </strong>

                        <span class="rating-text">
                            Customer Rating
                        </span>

                    </div>


                    <div class="divider"></div>


                    {{-- Price --}}
                    <div class="price-section">

                        <span class="current-price">
                            ₹{{ number_format($product->price, 2) }}
                        </span>

                        @if($product->old_price && $product->old_price > $product->price)

                            <span class="old-price">
                                ₹{{ number_format($product->old_price, 2) }}
                            </span>

                            <span class="save-text">
                                Save ₹{{ number_format($product->old_price - $product->price, 2) }}
                            </span>

                        @endif

                    </div>


                    {{-- Description --}}
                    @if($product->description)

                        <div class="description-section">

                            <h3>About this product</h3>

                            <p>
                                {{ $product->description }}
                            </p>

                        </div>

                    @endif


                    {{-- Brand --}}
                    @if($product->brand)

                        <div class="product-meta">

                            <div class="meta-item">
                                <span class="meta-label">Brand</span>
                                <strong>{{ $product->brand }}</strong>
                            </div>

                            <div class="meta-item">
                                <span class="meta-label">Category</span>
                                <strong>
                                    {{ $product->category->name ?? 'N/A' }}
                                </strong>
                            </div>

                        </div>

                    @endif


                    {{-- Stock --}}
                    <div class="stock-section">

                        @if($product->stock > 0)

                            <span class="stock-dot"></span>

                            <strong>
                                In Stock
                            </strong>

                            <span>
                                • {{ $product->stock }} available
                            </span>

                        @else

                            <span class="out-stock-dot"></span>

                            <strong class="out-stock-text">
                                Out of Stock
                            </strong>

                        @endif

                    </div>


                    {{-- Actions --}}
                    <div class="product-actions">

                        @auth

                            @if($product->stock > 0)

                                <form
                                    method="POST"
                                    action="{{ route('cart.add', $product->id) }}"
                                    class="cart-form"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="add-cart-large"
                                    >
                                        <span>🛒</span>
                                        Add to Cart
                                    </button>

                                </form>

                            @else

                                <button
                                    type="button"
                                    class="add-cart-large disabled"
                                    disabled
                                >
                                    Out of Stock
                                </button>

                            @endif

                        @else

                            <a
                                href="{{ route('login') }}"
                                class="add-cart-large"
                            >
                                <span>🛒</span>
                                Login to Buy
                            </a>

                        @endauth


                        <button
                            type="button"
                            class="wishlist-large"
                            title="Add to Wishlist"
                        >
                            ♡
                        </button>

                    </div>


                    {{-- Benefits --}}
                    <div class="product-benefits">

                        <div class="benefit-item">
                            <div class="benefit-icon">🚚</div>

                            <div>
                                <strong>Fast Delivery</strong>
                                <span>Quick & reliable delivery</span>
                            </div>
                        </div>


                        <div class="benefit-item">
                            <div class="benefit-icon">🔒</div>

                            <div>
                                <strong>Secure Shopping</strong>
                                <span>Your information is protected</span>
                            </div>
                        </div>


                        <div class="benefit-item">
                            <div class="benefit-icon">✓</div>

                            <div>
                                <strong>Quality Products</strong>
                                <span>Shop with confidence</span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


@push('styles')

<style>

.product-detail-page {
    background: #f8fafc;
    min-height: calc(100vh - 80px);
    padding-bottom: 70px;
}


/* Container */

.detail-container {
    width: min(1180px, calc(100% - 40px));
    margin: auto;
}


/* Breadcrumb */

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 28px 0;
    font-size: 14px;
    color: #64748b;
    flex-wrap: wrap;
}

.breadcrumb a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
}

.breadcrumb a:hover {
    text-decoration: underline;
}


/* Main Card */

.product-detail-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 24px;
    padding: 38px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 55px;
    box-shadow: 0 15px 45px rgba(15, 23, 42, 0.07);
}


/* Gallery */

.product-gallery {
    position: relative;
}

.discount-badge {
    position: absolute;
    top: 18px;
    left: 18px;
    z-index: 5;
    background: #ef4444;
    color: white;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 800;
}


.main-image-box {
    height: 540px;
    background: #f8fafc;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 35px;
    overflow: hidden;
}


.main-image-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.4s ease;
}


.main-image-box:hover img {
    transform: scale(1.04);
}


.no-image {
    color: #94a3b8;
    font-weight: 600;
}


.image-note {
    display: flex;
    justify-content: center;
    gap: 8px;
    color: #94a3b8;
    font-size: 13px;
    margin-top: 15px;
}


/* Product Info */

.product-category {
    color: #2563eb;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}


.product-title {
    font-size: 36px;
    line-height: 1.15;
    color: #0f172a;
    margin: 0;
    font-weight: 800;
}


/* Rating */

.rating-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 18px;
    color: #475569;
}


.rating-stars {
    display: flex;
    gap: 2px;
    color: #f59e0b;
    font-size: 18px;
}


.empty-star {
    color: #dbe2ea;
}


.rating-text {
    color: #94a3b8;
    font-size: 14px;
}


.divider {
    height: 1px;
    background: #e5e7eb;
    margin: 25px 0;
}


/* Price */

.price-section {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}


.current-price {
    font-size: 34px;
    font-weight: 900;
    color: #0f172a;
}


.old-price {
    font-size: 18px;
    color: #94a3b8;
    text-decoration: line-through;
}


.save-text {
    background: #ecfdf5;
    color: #059669;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
}


/* Description */

.description-section {
    margin-top: 28px;
}


.description-section h3 {
    font-size: 18px;
    color: #0f172a;
    margin-bottom: 10px;
}


.description-section p {
    color: #64748b;
    line-height: 1.8;
    margin: 0;
}


/* Meta */

.product-meta {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 25px;
}


.meta-item {
    background: #f8fafc;
    border-radius: 12px;
    padding: 14px 16px;
}


.meta-label {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    margin-bottom: 5px;
}


.meta-item strong {
    color: #334155;
    font-size: 14px;
}


/* Stock */

.stock-section {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 25px;
    font-size: 14px;
    color: #64748b;
}


.stock-dot,
.out-stock-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    display: inline-block;
}


.stock-dot {
    background: #22c55e;
    box-shadow: 0 0 0 4px #dcfce7;
}


.out-stock-dot {
    background: #ef4444;
}


.out-stock-text {
    color: #ef4444;
}


/* Actions */

.product-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}


.cart-form {
    flex: 1;
}


.add-cart-large {
    width: 100%;
    min-height: 55px;
    border: none;
    border-radius: 13px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.22);
}


.add-cart-large:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(37, 99, 235, 0.3);
    color: white;
}


.add-cart-large.disabled {
    background: #cbd5e1;
    box-shadow: none;
    cursor: not-allowed;
}


.add-cart-large.disabled:hover {
    transform: none;
}


.wishlist-large {
    width: 58px;
    min-width: 58px;
    border: 1px solid #dbe2ea;
    border-radius: 13px;
    background: white;
    color: #475569;
    font-size: 27px;
    cursor: pointer;
    transition: all 0.25s ease;
}


.wishlist-large:hover {
    color: #ef4444;
    border-color: #fecaca;
    background: #fff7f7;
    transform: translateY(-2px);
}


/* Benefits */

.product-benefits {
    border-top: 1px solid #e5e7eb;
    margin-top: 28px;
    padding-top: 22px;
    display: grid;
    gap: 16px;
}


.benefit-item {
    display: flex;
    align-items: center;
    gap: 13px;
}


.benefit-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}


.benefit-item strong {
    display: block;
    color: #334155;
    font-size: 14px;
    margin-bottom: 3px;
}


.benefit-item span {
    color: #94a3b8;
    font-size: 12px;
}


/* Responsive */

@media (max-width: 900px) {

    .product-detail-card {
        grid-template-columns: 1fr;
        gap: 35px;
        padding: 25px;
    }

    .main-image-box {
        height: 450px;
    }

    .product-title {
        font-size: 30px;
    }

}


@media (max-width: 600px) {

    .detail-container {
        width: min(100% - 24px, 1180px);
    }

    .breadcrumb {
        padding: 20px 0;
        font-size: 12px;
    }

    .product-detail-card {
        padding: 16px;
        border-radius: 18px;
    }

    .main-image-box {
        height: 330px;
        padding: 20px;
    }

    .product-title {
        font-size: 25px;
    }

    .current-price {
        font-size: 28px;
    }

    .product-meta {
        grid-template-columns: 1fr;
    }

    .product-actions {
        gap: 8px;
    }

}

</style>

@endpush

@endsection