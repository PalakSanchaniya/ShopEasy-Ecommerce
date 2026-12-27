@extends('layouts.app')

@section('title', 'All Products - ShopEasy')

@section('meta_description', 'Explore electronics, fashion, home and kitchen, sports products and more at ShopEasy.')

@section('content')

<section class="products-hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">✦ SHOP SMART · SHOP EASY</span>
            <h1>Discover Products<br><span>You'll Love.</span></h1>
            <p>Explore quality products, discover great deals and find everything you need in one place.</p>

            <form method="GET" action="{{ route('products.index') }}" class="product-search">
                <span class="search-symbol">⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search products, brands and categories..."
                >
                <button type="submit">Search <span>→</span></button>
            </form>
        </div>

        <div class="hero-decoration hero-circle-one"></div>
        <div class="hero-decoration hero-circle-two"></div>
    </div>
</section>

<section class="products-section">
    <div class="container">

        <div class="products-heading">
            <div>
                <span class="section-eyebrow">OUR COLLECTION</span>
                <h2>All Products</h2>
                <p>Find your next favourite from our collection.</p>
            </div>

            <div class="results-count">
                <strong>{{ $products->total() }}</strong>
                products found
            </div>
        </div>

        <div class="filter-panel">
            <div class="filter-heading">
                <div>
                    <h3>☷ Refine Your Search</h3>
                    <p>Choose your preferences to find the right product.</p>
                </div>

                <a href="{{ route('products.index') }}" class="reset-link">
                    Reset filters ↺
                </a>
            </div>

            <form method="GET" action="{{ route('products.index') }}" class="filter-form">
                <input type="hidden" name="search" value="{{ request('search') }}">

                <div class="filter-field">
                    <label for="category">Category</label>
                    <select name="category" id="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="subcategory">Subcategory</label>
                    <select name="subcategory" id="subcategory">
                        <option value="">All Subcategories</option>
                        @foreach($subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}"
                                {{ request('subcategory') == $subcategory->id ? 'selected' : '' }}>
                                {{ $subcategory->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="brand">Brand</label>
                    <select name="brand" id="brand">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}"
                                {{ request('brand') == $brand ? 'selected' : '' }}>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="sort">Sort by</label>
                    <select name="sort" id="sort">
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                    </select>
                </div>

                <button type="submit" class="filter-button">
                    Apply Filters <span>→</span>
                </button>
            </form>
        </div>

        @if(request('search') || request('category') || request('subcategory') || request('brand') || request('sort'))
            <div class="active-filters">
                <span>Showing filtered results</span>

                @if(request('search'))
                    <span class="filter-chip">Search: {{ request('search') }}</span>
                @endif

                @if(request('category'))
                    <span class="filter-chip">Category selected</span>
                @endif

                @if(request('subcategory'))
                    <span class="filter-chip">Subcategory selected</span>
                @endif

                @if(request('brand'))
                    <span class="filter-chip">{{ request('brand') }}</span>
                @endif

                @if(request('sort'))
                    <span class="filter-chip">Sorted</span>
                @endif
            </div>
        @endif

        @if($products->count() > 0)

            <div class="product-grid">
                @foreach($products as $product)
                    @php
                        $hasDeal = is_numeric($product->old_price)
                            && (float) $product->old_price > (float) $product->price
                            && (float) $product->old_price > 0;

                        $discount = $hasDeal
                            ? round((($product->old_price - $product->price) / $product->old_price) * 100)
                            : 0;

                        $rawImage = trim(str_replace('\\', '/', $product->image ?? ''), '"\' ');
                        $imageName = basename($rawImage);
                    @endphp

                    <article class="product-card">
                        <a href="{{ route('products.show', $product->id) }}" class="product-image">

                            @if($hasDeal)
                                <span class="discount-badge">{{ $discount }}% OFF</span>
                            @endif

                            @if($product->image)
                                <img
                                    src="{{ asset('images/products/' . $imageName) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="no-image">
                                    🛍️
                                    <span>Image unavailable</span>
                                </div>
                            @endif

                            <span class="view-product">View Product →</span>
                        </a>

                        <div class="product-content">
                            <div class="product-category">
                                {{ optional($product->subcategory)->name ?? optional($product->category)->name ?? 'ShopEasy' }}
                            </div>

                            <h3 class="product-name">
                                <a href="{{ route('products.show', $product->id) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="product-brand">
                                {{ $product->brand ?? 'ShopEasy' }}
                            </div>

                            <div class="product-rating">
                                <span class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= floor($product->rating ?? 0) ? '★' : '☆' }}
                                    @endfor
                                </span>

                                <span>{{ number_format($product->rating ?? 0, 1) }}</span>
                            </div>

                            <div class="price-row">
                                <strong class="current-price">
                                    ₹{{ number_format($product->price, 2) }}
                                </strong>

                                @if($hasDeal)
                                    <span class="old-price">
                                        ₹{{ number_format($product->old_price, 2) }}
                                    </span>
                                @endif
                            </div>

                            @if($product->stock > 0)
                                <div class="stock-label in-stock">
                                    <span></span> In Stock
                                </div>
                            @else
                                <div class="stock-label out-stock">
                                    <span></span> Out of Stock
                                </div>
                            @endif

                            @auth
                                @if($product->stock > 0)
                                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                        @csrf
                                        <button type="submit" class="add-cart-button">
                                            🛒 Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="add-cart-button unavailable" disabled>
                                        Out of Stock
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="add-cart-button">
                                    🛒 Login to Buy
                                </a>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="products-pagination">
                {{ $products->withQueryString()->links() }}
            </div>

        @else
            <div class="empty-products">
                <div class="empty-icon">🛍️</div>
                <h3>No Products Found</h3>
                <p>Try changing your search or filters to discover more products.</p>

                <a href="{{ route('products.index') }}" class="browse-button">
                    Browse All Products →
                </a>
            </div>
        @endif

    </div>
</section>

@endsection

@push('styles')
<style>
.products-hero {
    position: relative;
    overflow: hidden;
    padding: 72px 0 78px;
    color: #fff;
    background: linear-gradient(125deg, #101827 0%, #1e293b 55%, #334155 100%);
}

.products-hero .container { position: relative; }
.hero-content { position: relative; z-index: 2; max-width: 760px; }

.hero-badge {
    display: inline-block;
    padding: 8px 14px;
    margin-bottom: 22px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 30px;
    background: rgba(255,255,255,.08);
    color: #dbeafe;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}

.products-hero h1 {
    margin: 0 0 18px;
    color: white;
    font-size: clamp(38px, 5vw, 60px);
    line-height: 1.08;
    letter-spacing: -2px;
    font-weight: 800;
}

.products-hero h1 span { color: #93c5fd; }

.products-hero p {
    max-width: 620px;
    margin-bottom: 28px;
    color: #cbd5e1;
    font-size: 15px;
    line-height: 1.8;
}

.hero-decoration {
    position: absolute;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 50%;
    pointer-events: none;
}

.hero-circle-one { width: 400px; height: 400px; right: 2%; top: -230px; }
.hero-circle-two { width: 270px; height: 270px; right: 12%; bottom: -220px; }

/* SEARCH */

.product-search {
    display: flex;
    align-items: center;
    max-width: 680px;
    gap: 10px;
    padding: 6px;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    background: white;
    box-shadow: 0 14px 35px rgba(0,0,0,.15);
}

.search-symbol { padding-left: 12px; color: #64748b; font-size: 25px; }

.product-search input {
    flex: 1;
    min-width: 0;
    padding: 12px 4px;
    border: 0;
    outline: none;
    color: #172033;
    background: transparent;
    font: inherit;
    font-size: 13px;
}

.product-search button {
    padding: 12px 18px;
    border: 0;
    border-radius: 9px;
    background: #2563eb;
    color: white;
    font: inherit;
    font-size: 13px;
    font-weight: 750;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.product-search button:hover { background: #1d4ed8; transform: translateY(-1px); }

/* SECTION AND HEADINGS */

.products-section { padding: 54px 0 75px; background: #f5f7fb; }

.products-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 24px;
}

.section-eyebrow {
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.products-heading h2 {
    margin: 6px 0;
    color: #172033;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -.8px;
}

.products-heading p { color: #64748b; font-size: 13px; }

.results-count {
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    color: #64748b;
    font-size: 12px;
    white-space: nowrap;
}

.results-count strong { color: #172033; }

/* FILTER PANEL */

.filter-panel {
    margin-bottom: 28px;
    padding: 23px;
    border: 1px solid #e5eaf1;
    border-radius: 16px;
    background: white;
    box-shadow: 0 5px 20px rgba(15,23,42,.035);
}

.filter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.filter-heading h3 {
    margin: 0 0 4px;
    color: #172033;
    font-size: 15px;
    font-weight: 800;
}

.filter-heading p { color: #8490a3; font-size: 12px; }

.reset-link {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.reset-link:hover { color: #2563eb; }

.filter-form {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
    gap: 12px;
    align-items: end;
}

.filter-field label {
    display: block;
    margin-bottom: 7px;
    color: #475569;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.filter-field select {
    width: 100%;
    min-width: 0;
    padding: 12px 10px;
    border: 1px solid #dfe5ee;
    border-radius: 9px;
    outline: none;
    background: #f8fafc;
    color: #334155;
    font: inherit;
    font-size: 12px;
}

.filter-field select:focus { border-color: #64748b; background: white; }

.filter-button {
    min-height: 42px;
    padding: 0 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border: 0;
    border-radius: 9px;
    background: #172033;
    color: white;
    font: inherit;
    font-size: 12px;
    font-weight: 750;
    white-space: nowrap;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.filter-button:hover { background: #334155; transform: translateY(-1px); }

/* ACTIVE FILTERS */

.active-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
    color: #64748b;
    font-size: 12px;
}

.filter-chip {
    padding: 6px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    background: white;
    color: #475569;
}

/* PRODUCT CARDS */

.product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.product-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5eaf1;
    border-radius: 15px;
    background: white;
    box-shadow: 0 4px 16px rgba(15,23,42,.035);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.product-card:hover {
    transform: translateY(-4px);
    border-color: #cbd5e1;
    box-shadow: 0 14px 30px rgba(15,23,42,.09);
}

.product-image {
    position: relative;
    height: 235px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    background: #f8fafc;
    text-decoration: none;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 12px;
    transition: transform .35s ease;
}

.product-card:hover .product-image img { transform: scale(1.045); }

/* GREEN BADGE — ONLY DISCOUNTED PRODUCTS */

.discount-badge {
    position: absolute;
    z-index: 2;
    top: 12px;
    left: 12px;
    padding: 6px 9px;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    background: #dcfce7;
    color: #166534;
    font-size: 10px;
    font-weight: 800;
}

.view-product {
    position: absolute;
    bottom: 10px;
    left: 12px;
    right: 12px;
    padding: 9px;
    border-radius: 8px;
    background: rgba(23,32,51,.92);
    color: white;
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    opacity: 0;
    transform: translateY(5px);
    transition: .2s ease;
}

.product-card:hover .view-product { opacity: 1; transform: translateY(0); }

.no-image {
    display: grid;
    gap: 6px;
    text-align: center;
    color: #64748b;
}

.no-image span { font-size: 11px; }

/* PRODUCT CONTENT */

.product-content { padding: 16px; }

.product-category {
    margin-bottom: 6px;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    text-transform: uppercase;
}

.product-name {
    min-height: 42px;
    margin: 0 0 4px;
    font-size: 14px;
    font-weight: 750;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.product-name a { color: #172033; text-decoration: none; }
.product-name a:hover { color: #2563eb; }

.product-brand { margin-bottom: 9px; color: #94a3b8; font-size: 11px; }

.product-rating {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 12px;
}

.stars { color: #f59e0b; font-size: 13px; letter-spacing: 1px; }

.product-rating > span:last-child { color: #64748b; font-size: 11px; }

.price-row {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 8px;
}

.current-price { color: #172033; font-size: 19px; font-weight: 850; }

.old-price { color: #94a3b8; font-size: 11px; text-decoration: line-through; }

/* STOCK STATUS */

.stock-label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    font-size: 10px;
    font-weight: 700;
}

.stock-label > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.in-stock { color: #15803d; }
.out-stock { color: #dc2626; }

/* CART BUTTON */

.add-cart-button {
    width: 100%;
    min-height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px;
    border: 0;
    border-radius: 9px;
    background: #172033;
    color: white;
    font: inherit;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.add-cart-button:hover { background: #334155; color: white; transform: translateY(-1px); }

.add-cart-button.unavailable {
    background: #e2e8f0;
    color: #94a3b8;
    cursor: not-allowed;
}

/* PAGINATION */

.products-pagination {
    display: flex;
    justify-content: center;
    margin-top: 35px;
}

.products-pagination svg {
    width: 16px !important;
    height: 16px !important;
}

/* EMPTY STATE */

.empty-products {
    padding: 65px 20px;
    border: 1px solid #e5eaf1;
    border-radius: 16px;
    background: white;
    text-align: center;
}

.empty-icon {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    margin: 0 auto 16px;
    border-radius: 18px;
    background: #f1f5f9;
    font-size: 28px;
}

.empty-products h3 { margin-bottom: 8px; color: #172033; font-size: 22px; }
.empty-products p { margin-bottom: 20px; color: #64748b; font-size: 13px; }

.browse-button {
    display: inline-flex;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 9px;
    background: #172033;
    color: white;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
}

.browse-button:hover { background: #334155; color: white; }

/* RESPONSIVE */

@media (max-width: 1100px) {
    .product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .filter-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 760px) {
    .products-hero { padding: 52px 0 58px; }
    .products-section { padding: 38px 0 55px; }
    .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
    .product-image { height: 190px; }
    .product-content { padding: 12px; }
    .products-heading h2 { font-size: 25px; }
}

@media (max-width: 520px) {
    .products-hero { padding: 42px 0 45px; }
    .products-hero h1 { font-size: 37px; letter-spacing: -1.5px; }
    .products-hero p { font-size: 13px; }

    .product-search { gap: 4px; }
    .product-search input { font-size: 11px; }
    .product-search button { padding: 11px; font-size: 11px; }

    .products-heading { align-items: flex-start; }
    .results-count { padding: 8px; font-size: 10px; }

    .filter-panel { padding: 15px; }
    .filter-heading { align-items: flex-start; }
    .filter-heading p { max-width: 220px; }
    .filter-form { grid-template-columns: 1fr; }

    .product-grid { gap: 10px; }
    .product-image { height: 165px; }
    .product-name { font-size: 12px; }
    .current-price { font-size: 16px; }
    .old-price { font-size: 10px; }
    .add-cart-button { font-size: 10px; }
    .view-product { display: none; }
}
</style>
@endpush
