<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories Management - ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #171717;
            --gold: #d9b052;
            --gold-hover: #c49a36;
            --page-bg: #f4f5f7;
            --text-dark: #222;
            --muted: #777;
            --border: #ececec;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
            font-size: 14px;
        }

        .admin-header {
            min-height: 65px;
            padding: 0 30px;
            background: var(--sidebar-bg);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .admin-brand {
            color: var(--gold);
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-brand:hover {
            color: #f3d783;
        }

        .admin-brand small {
            color: #aaa;
            font-size: 13px;
            font-weight: 400;
        }

        .dashboard-link {
            color: #ddd;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }

        .dashboard-link:hover {
            color: var(--gold);
        }

        .admin-main {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 25px 45px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            font-size: 24px;
            font-weight: 700;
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
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid var(--gold);
            border-radius: 8px;
            background: var(--gold);
            color: #171717;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            transition: all 0.2s ease;
            box-shadow: 0 2px 5px rgba(217, 176, 82, 0.2);
        }

        .gold-btn:hover {
            background: var(--gold-hover);
            border-color: var(--gold-hover);
            color: #171717;
            transform: translateY(-1px);
        }

        .category-panel {
            width: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .panel-heading {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid var(--border);
            background: #fff;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-heading h2 i {
            color: var(--gold);
        }

        .total-count {
            background: #fff8e6;
            color: #8c711d;
            border: 1px solid #f0dfaa;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .categories-table {
            width: 100%;
            min-width: 650px;
            margin: 0;
            border-collapse: collapse;
        }

        .categories-table thead th {
            padding: 14px 20px;
            background: #fafafa;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .categories-table tbody td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
            font-size: 13px;
        }

        .categories-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .categories-table tbody tr {
            transition: background 0.15s ease;
        }

        .categories-table tbody tr:hover {
            background: #fffaf0;
        }

        .category-name {
            color: #111;
            font-weight: 650;
        }

        .category-slug {
            color: var(--muted);
            font-family: monospace;
            background: #f4f4f4;
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active {
            color: #168047;
            background: #e0f5e8;
        }

        .status-inactive {
            color: #b52d2d;
            background: #fde7e7;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .edit-btn {
            color: #8c6415;
            background: #fff7e3;
            border-color: #ead6a3;
        }

        .edit-btn:hover {
            color: #171717;
            background: var(--gold);
            border-color: var(--gold);
        }

        .delete-btn {
            color: #bd3434;
            background: #fff1f1;
            border-color: #f0cccc;
        }

        .delete-btn:hover {
            color: #fff;
            background: #c83b3b;
            border-color: #c83b3b;
        }

        .alert {
            font-size: 13px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state > i {
            margin-bottom: 15px;
            color: var(--gold);
            font-size: 45px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            color: #222;
            font-size: 18px;
            font-weight: 700;
        }

        .empty-state p {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .admin-header {
                padding: 0 15px;
            }

            .admin-main {
                padding: 20px 15px;
            }

            .page-heading h1 {
                font-size: 20px;
            }

            .panel-heading {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <i class="fa-solid fa-lock text-warning"></i>
        <span>ShopEasy <small>/ Admin</small></span>
    </a>

    <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>
</header>

<main class="admin-main">

    <div class="page-heading">
        <div>
            <h1>Categories Management</h1>
            <p>Create and manage your ShopEasy product categories efficiently.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="gold-btn">
            <i class="fa-solid fa-plus"></i>
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="category-panel">

        <div class="panel-heading">
            <h2>
                <i class="fa-solid fa-layer-group"></i>
                All Categories
            </h2>

            <span class="total-count">
                Total: {{ $categories->count() }}
            </span>
        </div>

        @if($categories->count())

            <div class="table-scroll">
                <table class="categories-table">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <span class="category-name">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="category-slug">
                                        {{ $category->slug }}
                                    </span>
                                </td>

                                <td>
                                    @if($category->status)
                                        <span class="status-badge status-active">Active</span>
                                    @else
                                        <span class="status-badge status-inactive">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="action-btn edit-btn"
                                           title="Edit category">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete-btn"
                                                    title="Delete category">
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

        @else
            <div class="empty-state">
                <i class="fa-solid fa-layer-group d-block"></i>
                <h3>No categories found</h3>
                <p>Create your first product category to get started with your store.</p>

                <a href="{{ route('admin.categories.create') }}" class="gold-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add Category
                </a>
            </div>
        @endif

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>