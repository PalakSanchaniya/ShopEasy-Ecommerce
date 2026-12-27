@extends('layouts.app')

@section('title', 'Add Product - ShopEasy')

@section('content')
<style>
    .product-form-page {
        background: #f5f6fa;
        min-height: 85vh;
        padding: 32px 0 50px;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h2 {
        font-weight: 750;
        color: #202124;
        margin-bottom: 6px;
    }

    .form-heading p {
        color: #777;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        padding: 28px;
        box-shadow: 0 5px 22px rgba(0, 0, 0, .04);
    }

    .form-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #222;
        padding-bottom: 13px;
        margin: 8px 0 22px;
        border-bottom: 1px solid #eee;
    }

    .form-label {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dedede;
        border-radius: 8px;
        padding: 11px 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #d4a64a;
        box-shadow: 0 0 0 .2rem rgba(212, 166, 74, .15);
    }

    .form-hint {
        color: #888;
        font-size: 12px;
        margin-top: 6px;
    }

    .btn-gold {
        background: #d4a64a;
        border: 1px solid #d4a64a;
        color: #171717;
        border-radius: 8px;
        padding: 11px 20px;
        font-weight: 700;
    }

    .btn-gold:hover {
        background: #bd9136;
        border-color: #bd9136;
        color: #171717;
    }

    .btn-cancel {
        background: #fff;
        border: 1px solid #ddd;
        color: #555;
        border-radius: 8px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #f5f5f5;
        color: #222;
    }

    @media (max-width: 576px) {
        .form-card {
            padding: 18px;
        }
    }
</style>

<div class="product-form-page">
    <div class="container">

        <div class="form-heading">
            <h2>
                <i class="fas fa-plus-circle me-2"
                   style="color:#c49a3a"></i>
                Add New Product
            </h2>
            <p>Add a new product to your ShopEasy store.</p>
        </div>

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

        <div class="form-card">
            <form action="{{ route('admin.products.store') }}"
                  method="POST">
                @csrf

                <h5 class="form-section-title">
                    <i class="fas fa-info-circle me-2"
                       style="color:#c49a3a"></i>
                    Basic Information
                </h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Product Name *</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter product name"
                            maxlength="255"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Brand</label>
                        <input
                            type="text"
                            name="brand"
                            class="form-control"
                            value="{{ old('brand') }}"
                            placeholder="Enter brand name"
                            maxlength="255">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category *</label>
                        <select name="category_id"
                                class="form-select"
                                required>
                            <option value="">Select category</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Subcategory</label>
                        <select name="subcategory_id"
                                class="form-select">
                            <option value="">No subcategory</option>

                            @foreach($subcategories as $subcategory)
                                <option
                                    value="{{ $subcategory->id }}"
                                    {{ old('subcategory_id') == $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Describe the product">{{ old('description') }}</textarea>
                    </div>
                </div>

                <h5 class="form-section-title mt-4">
                    <i class="fas fa-rupee-sign me-2"
                       style="color:#c49a3a"></i>
                    Price and Inventory
                </h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Selling Price (₹) *</label>
                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Old Price (₹)</label>
                        <input
                            type="number"
                            name="old_price"
                            class="form-control"
                            value="{{ old('old_price') }}"
                            min="0"
                            step="0.01"
                            placeholder="Optional">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stock Quantity *</label>
                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            step="1"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Product Image Path</label>
                        <input
                            type="text"
                            name="image"
                            class="form-control"
                            value="{{ old('image') }}"
                            placeholder="images/products/laptop.jpg"
                            maxlength="255">

                        <div class="form-hint">
                            Enter the path of an image already stored in the public folder.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Rating</label>
                        <input
                            type="number"
                            name="rating"
                            class="form-control"
                            value="{{ old('rating', 0) }}"
                            min="0"
                            max="5"
                            step="0.1"
                            placeholder="0 to 5">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Product Status *</label>
                        <select name="status"
                                class="form-select"
                                required>
                            <option value="1"
                                {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4 pt-3 border-top">
                    <button type="submit" class="btn-gold">
                        <i class="fas fa-save me-2"></i>
                        Save Product
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                       class="btn-cancel">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
