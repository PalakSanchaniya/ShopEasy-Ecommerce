
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products Management | ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --admin-dark: #191919;
            --admin-dark-soft: #242424;
            --gold: #d9b451;
            --gold-dark: #b58d2e;
            --page-bg: #f4f5f7;
            --text: #252525;
            --muted: #7b7b7b;
            --border: #e7e7e7;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        /* Admin-only header */
        .admin-header {
            min-height: 68px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: var(--admin-dark);
            border-bottom: 3px solid var(--gold);
        }

        .admin-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--gold);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: .2px;
        }

        .admin-brand:hover {
            color: #f3d985;
        }

        .admin-brand .brand-icon {
            width: 37px;
            height: 37px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--gold);
            color: var(--admin-dark);
        }

        .admin-label {
            display: block;
            margin-top: 2px;
            color: #bcbcbc;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-user {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid #414141;
            border-radius: 8px;
            color: #f5f5f5;
            font-size: 12px;
        }

        .admin-user i {
            color: var(--gold);
        }

        .dashboard-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid #484848;
            border-radius: 7px;
            color: #f5f5f5;
            text-decoration: none;
            font-size: 12px;
            transition: .2s ease;
        }

        .dashboard-link:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        /* Main page */
        .admin-main {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 32px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .heading-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff1c9;
            color: #a57c1c;
            font-size: 21px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .gold-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 17px;
            border: 1px solid var(--gold);
            border-radius: 8px;
            background: var(--gold);
            color: #191919;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .gold-btn:hover {
            background: #edca6c;
            border-color: #edca6c;
            color: #191919;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 8px;
            font-size: 13px;
        }

        /* Products card */
        .products-panel {
            width: 100%;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .045);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 23px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .panel-title-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #fff4d6;
            color: #a57c1c;
        }

        .total-count {
            padding: 7px 11px;
            border: 1px solid #eee5d0;
            border-radius: 7px;
            background: #fffbf1;
            color: #80621d;
            font-size: 12px;
            font-weight: 700;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .products-table {
            width: 100%;
            min-width: 820px;
            margin: 0;
            border-collapse: collapse;
        }

        .products-table thead th {
            padding: 14px 17px;
            background: #f8f6f0;
            border-bottom: 1px solid #e9e1cf;
            color: #6d6554;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .products-table tbody td {
            padding: 14px 17px;
            border-bottom: 1px solid #eeeeee;
            vertical-align: middle;
            font-size: 13px;
        }

        .products-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .products-table tbody tr {
            transition: background .15s ease;
        }

        .products-table tbody tr:hover {
            background: #fffcf5;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 220px;
        }

        .product-image {
            width: 58px;
            height: 58px;
            display: block;
            flex-shrink: 0;
            padding: 4px;
            object-fit: contain;
            border: 1px solid #e9e9e9;
            border-radius: 9px;
            background: #fff;
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b69a54;
            font-size: 20px;
        }

        .product-name {
            margin-bottom: 5px;
            color: #262626;
            font-size: 13px;
            font-weight: 750;
        }

        .product-brand {
            color: #898989;
            font-size: 11px;
        }

        .product-category {
            color: #555;
            white-space: nowrap;
        }

        .price-current {
            color: #252525;
            font-size: 13px;
            font-weight: 750;
            white-space: nowrap;
        }

        .price-old {
            margin-top: 4px;
            color: #999;
            font-size: 11px;
            text-decoration: line-through;
            white-space: nowrap;
        }

        .stock-pill {
            display: inline-block;
            min-width: 35px;
            padding: 6px 9px;
            border-radius: 6px;
            background: #eaf7ee;
            color: #207b42;
            font-size: 12px;
            font-weight: 750;
            text-align: center;
        }

        .stock-pill.low {
            background: #fff0ee;
            color: #bd3730;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .status::before {
            width: 6px;
            height: 6px;
            display: inline-block;
            border-radius: 50%;
            content: "";
        }

        .active-status {
            background: #e7f7ed;
            color: #187c42;
        }

        .active-status::before {
            background: #24a15a;
        }

        .inactive-status {
            background: #fff0f0;
            color: #b82e2e;
        }

        .inactive-status::before {
            background: #cf3d3d;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-buttons form {
            margin: 0;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .edit-btn {
            border: 1px solid #ecd9a6;
            background: #fff5dc;
            color: #8b681c;
        }

        .edit-btn:hover {
            border-color: var(--gold);
            background: var(--gold);
            color: #171717;
        }

        .delete-btn {
            border: 1px solid #f0cece;
            background: #fff1f1;
            color: #b83232;
        }

        .delete-btn:hover {
            border-color: #c53a3a;
            background: #c53a3a;
            color: #fff;
        }

        /* Pagination: use Bootstrap 5 view explicitly */
        .pagination-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 18px 23px;
            border-top: 1px solid var(--border);
            background: #fff;
        }

        .results-text {
            color: #777;
            font-size: 12px;
        }

        .pagination-area nav {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .pagination-area nav > div:first-child {
            display: none !important;
        }

        .pagination-area nav > div:last-child {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination-area .pagination {
            display: flex !important;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            margin: 0 !important;
            padding: 0;
            list-style: none;
        }

        .pagination-area .page-item {
            display: inline-flex;
            margin: 0;
        }

        .pagination-area .page-link {
            width: auto;
            min-width: 35px;
            height: 35px;
            padding: 7px 11px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border: 1px solid #e1e1e1;
            border-radius: 7px !important;
            background: #fff;
            color: #444;
            font-size: 12px;
            line-height: 1;
            text-decoration: none;
            box-shadow: none !important;
        }

        .pagination-area .page-link svg {
            display: none !important;
        }

        .pagination-area .page-link span[aria-hidden="true"] {
            display: inline !important;
            font-size: 12px !important;
            line-height: 1 !important;
        }

        .pagination-area .page-item.active .page-link {
            border-color: var(--gold);
            background: var(--gold);
            color: #191919;
        }

        .pagination-area .page-item.disabled .page-link {
            background: #f7f7f7;
            color: #aaa;
        }

        .pagination-area .page-link:hover {
            border-color: var(--gold);
            color: #8a681b;
            background: #fffbf0;
        }

        /* Empty state */
        .empty-state {
            padding: 60px 20px;
            color: #777;
            text-align: center;
        }

        .empty-state > i {
            margin-bottom: 15px;
            color: #c3a04a;
            font-size: 42px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            color: #333;
            font-size: 18px;
            font-weight: 750;
        }

        .empty-state p {
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-header {
                padding: 12px 15px;
            }

            .admin-brand {
                font-size: 18px;
            }

            .admin-user {
                display: none;
            }

            .admin-main {
                padding: 22px 13px 30px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .heading-icon {
                width: 44px;
                height: 44px;
            }

            .panel-heading {
                padding: 15px;
            }

            .pagination-area {
                justify-content: center;
                padding: 15px;
            }

            .pagination-area nav {
                justify-content: center;
                max-width: 100%;
            }

            .pagination-area .pagination {
                justify-content: center;
            }
        }

        @media (max-width: 430px) {
            .dashboard-link {
                padding: 9px;
                font-size: 11px;
            }

            .admin-main {
                padding-right: 9px;
                padding-left: 9px;
            }

            .heading-left {
                gap: 10px;
            }

            .page-heading h1 {
                font-size: 20px;
            }

            .gold-btn {
                padding: 10px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <span class="brand-icon">
            <i class="fa-solid fa-bag-shopping"></i>
        </span>
        <span>
            ShopEasy
            <span class="admin-label">Administration Panel</span>
        </span>
    </a>

    <div class="header-actions">
        <span class="admin-user">
            <i class="fa-solid fa-user-shield"></i>
            Administrator
        </span>

        <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
            <i class="fa-solid fa-gauge-high"></i>
            Dashboard
        </a>
    </div>
</header>

<main class="admin-main">

    <div class="page-heading">
        <div class="heading-left">
            <div class="heading-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div>
                <h1>Products Management</h1>
                <p>Manage your store inventory, pricing and product status.</p>
            </div>
        </div>

        <a href="{{ route('admin.products.create') }}" class="gold-btn">
            <i class="fa-solid fa-plus"></i>
            Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please check the form and try again.
        </div>
    @endif

    <section class="products-panel">

        <div class="panel-heading">
            <h2 class="panel-title">
                <span class="panel-title-icon">
                    <i class="fa-solid fa-box-open"></i>
                </span>
                All Products
            </h2>

            <span class="total-count">
                <i class="fa-solid fa-cubes-stacked me-1"></i>
                Total: {{ $products->total() }} products
            </span>
        </div>

        @if($products->count())
            <div class="table-scroll">
                <table class="products-table">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="product-info">
                                    @if($product->image)
                                        <img
                                            src="{{ asset($product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="product-image"
                                            onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">

                                        <div class="product-image image-placeholder" style="display:none;">
                                            <i class="fa-regular fa-image"></i>
                                        </div>
                                    @else
                                        <div class="product-image image-placeholder">
                                            <i class="fa-regular fa-image"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="product-name">{{ $product->name }}</div>

                                        <div class="product-brand">
                                            {{ $product->brand ?: 'No brand specified' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="product-category">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>

                            <td>
                                <div class="price-current">
                                    ₹{{ number_format((float) $product->price, 2) }}
                                </div>

                                @if($product->old_price)
                                    <div class="price-old">
                                        ₹{{ number_format((float) $product->old_price, 2) }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="stock-pill {{ $product->stock <= 5 ? 'low' : '' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            <td>
                                @if($product->status)
                                    <span class="status active-status">Active</span>
                                @else
                                    <span class="status inactive-status">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('admin.products.edit', $product) }}"
                                        class="action-btn edit-btn"
                                        title="Edit product"
                                        aria-label="Edit {{ $product->name }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete-btn"
                                            title="Delete product"
                                            aria-label="Delete {{ $product->name }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-area">
                <div class="results-text">
                    Showing
                    <strong>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $products->total() }}</strong> products
                </div>

                {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        @else
            <div class="empty-state">
                <i class="fa-solid fa-box-open d-block"></i>
                <h3>No products found</h3>
                <p>There are no products to display yet.</p>

                <a href="{{ route('admin.products.create') }}" class="gold-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add Your First Product
                </a>
            </div>
        @endif

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
