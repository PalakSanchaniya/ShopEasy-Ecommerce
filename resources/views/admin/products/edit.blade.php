
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --dark: #171717;
            --gold: #d9b052;
            --gold-dark: #bd9136;
            --page-bg: #f4f4f4;
            --text: #242424;
            --muted: #777;
            --border: #e7e7e7;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .admin-header {
            min-height: 62px;
            padding: 0 5%;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .admin-brand {
            color: var(--gold);
            text-decoration: none;
            font-size: 21px;
            font-weight: 700;
        }

        .admin-brand:hover { color: #f1d783; }

        .admin-label {
            color: white;
            font-size: 12px;
            font-weight: 400;
        }

        .dashboard-link {
            color: #eee;
            text-decoration: none;
            font-size: 13px;
        }

        .dashboard-link:hover { color: var(--gold); }

        .admin-main {
            max-width: 1050px;
            margin: 0 auto;
            padding: 30px 22px 45px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #666;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .back-link:hover { color: #9b7624; }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 7px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .form-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(0,0,0,.045);
        }

        .form-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .header-icon {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            background: #fff4d8;
            color: #9c741e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .form-card-header h2 {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .form-card-header p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .form-card-body { padding: 26px; }

        .section-label {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 18px;
            padding-bottom: 11px;
            border-bottom: 1px solid #eee;
        }

        .form-label {
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            min-height: 43px;
            border: 1px solid #dedede;
            border-radius: 7px;
            padding: 10px 12px;
            font-size: 13px;
            box-shadow: none !important;
        }

        textarea.form-control {
            min-height: 115px;
            resize: vertical;
        }

        .form-control:focus, .form-select:focus {
            border-color: #d9b052;
            box-shadow: 0 0 0 3px rgba(217,176,82,.15) !important;
        }

        .form-hint {
            display: block;
            color: #888;
            font-size: 11px;
            margin-top: 6px;
        }

        .current-image-box {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px;
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .current-image {
            width: 78px;
            height: 78px;
            object-fit: contain;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 7px;
            padding: 5px;
        }

        .image-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .image-note {
            color: #888;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 26px;
            background: #fcfcfc;
            border-top: 1px solid var(--border);
        }

        .footer-note {
            color: #888;
            font-size: 11px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .btn-gold, .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--dark);
            border: 1px solid var(--gold);
        }

        .btn-gold:hover {
            background: var(--gold-dark);
            border-color: var(--gold-dark);
            color: var(--dark);
        }

        .btn-cancel {
            background: white;
            color: #555;
            border: 1px solid #ddd;
        }

        .btn-cancel:hover {
            background: #f2f2f2;
            color: #222;
        }

        .alert { font-size: 13px; }

        @media (max-width: 600px) {
            .admin-header { padding: 0 15px; }
            .admin-main { padding: 22px 12px 30px; }
            .page-heading h1 { font-size: 23px; }
            .form-card-header { padding: 17px; }
            .form-card-body { padding: 18px; }
            .form-footer { padding: 16px 18px; }
            .footer-note { width: 100%; }
            .form-actions { width: 100%; }
            .form-actions a, .form-actions button { flex: 1; }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <i class="fa-solid fa-bag-shopping"></i> ShopEasy
        <span class="admin-label">/ Admin</span>
    </a>

    <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
        <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
    </a>
</header>

<main class="admin-main">

    <a href="{{ route('admin.products.index') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Products
    </a>

    <div class="page-heading">
        <h1>Edit Product</h1>
        <p>Update product information in your ShopEasy store.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST">
        @csrf
        @method('PUT')

        <section class="form-card">

            <div class="form-card-header">
                <div class="header-icon">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h2>Product Information</h2>
                    <p>Editing: {{ $product->name }}</p>
                </div>
            </div>

            <div class="form-card-body">

                <h3 class="section-label">Basic Details</h3>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Product Name *</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $product->name) }}"
                               placeholder="Enter product name"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Brand</label>
                        <input type="text"
                               name="brand"
                               class="form-control"
                               value="{{ old('brand', $product->brand) }}"
                               placeholder="Enter brand name">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Subcategory</label>
                        <select name="subcategory_id" class="form-select">
                            <option value="">No subcategory</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}"
                                    {{ (string) old('subcategory_id', $product->subcategory_id) === (string) $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-hint">Choose a subcategory if applicable.</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe the product">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <h3 class="section-label">Pricing & Inventory</h3>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('price', $product->price) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Old Price (₹)</label>
                        <input type="number"
                               name="old_price"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('old_price', $product->old_price) }}">
                        <small class="form-hint">Optional original price for discounts.</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stock Quantity *</label>
                        <input type="number"
                               name="stock"
                               class="form-control"
                               min="0"
                               value="{{ old('stock', $product->stock) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Rating</label>
                        <input type="number"
                               name="rating"
                               class="form-control"
                               min="0"
                               max="5"
                               step="0.1"
                               value="{{ old('rating', $product->rating) }}">
                        <small class="form-hint">Use a value from 0 to 5.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="1" {{ (string) old('status', $product->status) === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ (string) old('status', $product->status) === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>

                <h3 class="section-label">Product Image</h3>

                @if($product->image)
                    <div class="current-image-box">
                        <img src="{{ asset($product->image) }}"
                             alt="{{ $product->name }}"
                             class="current-image"
                             onerror="this.style.display='none'">

                        <div>
                            <div class="image-title">Current Product Image</div>
                            <div class="image-note">{{ $product->image }}</div>
                        </div>
                    </div>
                @endif

                <div class="mb-2">
                    <label class="form-label">Image Path</label>
                    <input type="text"
                           name="image"
                           class="form-control"
                           value="{{ old('image', $product->image) }}"
                           placeholder="e.g. images/products/laptop.jpg">
                    <small class="form-hint">
                        Enter an existing image path. This field does not upload files.
                    </small>
                </div>

            </div>

            <div class="form-footer">
                <div class="footer-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Fields marked with * are required.
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.products.index') }}" class="btn-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="btn-gold">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Product
                    </button>
                </div>
            </div>

        </section>
    </form>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
