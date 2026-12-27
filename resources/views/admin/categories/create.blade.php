
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            color: #222;
            font-size: 14px;
        }

        .admin-header {
            min-height: 62px;
            padding: 0 28px;
            background: #171717;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .admin-brand {
            color: #e1b64d;
            font-size: 21px;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-brand:hover {
            color: #f1d783;
        }

        .admin-brand small {
            color: #fff;
            font-size: 12px;
            font-weight: 400;
        }

        .dashboard-link {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .dashboard-link:hover {
            color: #e1b64d;
        }

        .admin-main {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 32px 22px 50px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #686868;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #a77d21;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            font-size: 26px;
            font-weight: 750;
            color: #202020;
        }

        .page-heading p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff1cc;
            color: #a77d21;
            font-size: 21px;
        }

        .form-panel {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
        }

        .form-panel-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid #ededed;
        }

        .form-panel-header i {
            color: #bd9637;
            font-size: 18px;
        }

        .form-panel-header h2 {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 700;
        }

        .form-panel-header p {
            margin: 0;
            color: #888;
            font-size: 12px;
        }

        .form-body {
            padding: 26px 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 13px;
            font-weight: 700;
        }

        .required {
            color: #c0392b;
        }

        .form-control,
        .form-select {
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #dedede;
            border-radius: 7px;
            background-color: #fff;
            color: #222;
            font-size: 13px;
            box-shadow: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #d4ad50;
            box-shadow: 0 0 0 3px rgba(212, 173, 80, .15);
        }

        .form-text {
            margin-top: 7px;
            color: #888;
            font-size: 11px;
        }

        .field-group {
            margin-bottom: 22px;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 24px;
            background: #fafafa;
            border-top: 1px solid #ededed;
        }

        .footer-note {
            color: #888;
            font-size: 11px;
        }

        .footer-note i {
            margin-right: 5px;
            color: #bd9637;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-gold {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 18px;
            border: 1px solid #d9b052;
            border-radius: 7px;
            background: #d9b052;
            color: #171717;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gold:hover {
            background: #c59b36;
            border-color: #c59b36;
            color: #171717;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 17px;
            border: 1px solid #dedede;
            border-radius: 7px;
            background: #fff;
            color: #444;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #f0f0f0;
            color: #222;
        }

        .alert {
            font-size: 13px;
            border-radius: 8px;
        }

        .alert ul {
            padding-left: 20px;
        }

        @media (max-width: 600px) {
            .admin-header {
                padding: 0 15px;
            }

            .admin-main {
                padding: 22px 13px 35px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .form-panel-header,
            .form-body {
                padding: 19px 16px;
            }

            .form-footer {
                padding: 16px;
                align-items: stretch;
            }

            .footer-note {
                margin-bottom: 5px;
            }

            .form-actions {
                width: 100%;
            }

            .form-actions > * {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <i class="fa-solid fa-lock me-1"></i> ShopEasy
        <small>/ Admin</small>
    </a>

    <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
        <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
    </a>
</header>

<main class="admin-main">

    <a href="{{ route('admin.categories.index') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Categories
    </a>

    <div class="page-heading">
        <div>
            <h1>Add Category</h1>
            <p>Create a new category for your ShopEasy products.</p>
        </div>

        <div class="heading-icon">
            <i class="fa-solid fa-layer-group"></i>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fa-solid fa-circle-exclamation me-1"></i>
                Please fix the following errors:</strong>
            <ul class="mt-2 mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="form-panel">

        <div class="form-panel-header">
            <i class="fa-solid fa-pen-to-square"></i>
            <div>
                <h2>Category Information</h2>
                <p>Enter the basic details below.</p>
            </div>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="form-body">

                <div class="field-group">
                    <label for="name" class="form-label">
                        Category Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="e.g. Electronics"
                        maxlength="255"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Choose a clear name that describes the product group.
                    </div>
                </div>

                <div class="field-group">
                    <label for="slug" class="form-label">Slug (Optional)</label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        class="form-control @error('slug') is-invalid @enderror"
                        value="{{ old('slug') }}"
                        placeholder="e.g. electronics"
                        maxlength="255"
                    >

                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Leave this blank to generate a slug automatically from the category name.
                    </div>
                </div>

                <div class="field-group mb-0">
                    <label for="description" class="form-label">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Write a short description of this category..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group mb-0 mt-4">
                    <label for="status" class="form-label">
                        Category Status <span class="required">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ (string) old('status', '1') === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Active categories can be used in your store according to your application logic.
                    </div>
                </div>

            </div>

            <div class="form-footer">
                <div class="footer-note">
                    <i class="fa-solid fa-asterisk"></i>
                    Fields marked with * are required.
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="btn-gold">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Category
                    </button>
                </div>
            </div>

        </form>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
