<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - ShopEasy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f5f7;
            color: #252525;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: #171717;
            color: white;
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
        }

        .brand span {
            color: #d4af37;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .page-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px 22px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #777;
            margin: 0;
            font-size: 14px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            color: #222;
            text-decoration: none;
            font-weight: 600;
            transition: .2s;
        }

        .back-btn:hover {
            background: #d4af37;
            border-color: #d4af37;
            color: #171717;
        }

        .summary-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 22px;
        }

        .summary-label {
            color: #777;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .summary-number {
            font-size: 28px;
            font-weight: 800;
            margin-top: 6px;
        }

        .users-card {
            background: white;
            border: 1px solid #e9e9e9;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
        }

        .users-card-header {
            padding: 20px 22px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .users-card-header h5 {
            margin: 0;
            font-weight: 800;
        }

        .table-responsive {
            width: 100%;
        }

        .users-table {
            width: 100%;
            min-width: 1120px;
            border-collapse: collapse;
        }

        .users-table th {
            background: #faf8ef;
            color: #66541b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px 16px;
            white-space: nowrap;
            border-bottom: 1px solid #eee5c9;
        }

        .users-table td {
            padding: 16px;
            font-size: 13px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .users-table tbody tr {
            transition: background .2s;
        }

        .users-table tbody tr:hover {
            background: #fffdf6;
        }

        .user-name {
            font-weight: 700;
            color: #222;
        }

        .user-email {
            color: #777;
            overflow-wrap: anywhere;
        }

        .user-avatar {
            display: inline-flex;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f7edc9;
            color: #856b13;
            font-weight: 800;
            align-items: center;
            justify-content: center;
            margin-right: 9px;
            flex-shrink: 0;
        }

        .count-badge {
            display: inline-block;
            min-width: 30px;
            padding: 5px 9px;
            border-radius: 20px;
            text-align: center;
            background: #f1f1f1;
            font-weight: 700;
        }

        .return-badge {
            background: #fff1d6;
            color: #875c00;
        }

        .details-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid #202124;
            border-radius: 8px;
            background: #202124;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .details-btn:hover {
            background: #d4af37;
            border-color: #d4af37;
            color: #171717;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #777;
        }

        .empty-state h5 {
            color: #222;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .pagination {
            margin: 0;
            flex-wrap: wrap;
        }

        .pagination .page-link {
            color: #333;
        }

        .pagination .active .page-link {
            background: #202124;
            border-color: #202124;
            color: white;
        }

        .footer-note {
            color: #888;
            font-size: 12px;
            text-align: center;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 16px;
            }

            .page-wrapper {
                padding: 22px 12px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .users-card-header {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">Shop<span>Easy</span></div>

    <a href="{{ route('admin.dashboard') }}">
        &larr; Back to Dashboard
    </a>
</header>

<main class="page-wrapper">

    <div class="page-heading">
        <div>
            <div class="small fw-bold text-uppercase mb-2"
                 style="color:#9a7b17; letter-spacing:1.2px;">
                Admin Panel
            </div>

            <h1>User Management</h1>

            <p>Manage registered customers and review their shopping activity.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Registered Customer Summary --}}
    <div class="summary-card">
        <div class="summary-label">Customers on This Page</div>
        <div class="summary-number">{{ $users->count() }}</div>
        <small class="text-muted">
            Total registered customers: {{ $users->total() }}
        </small>
    </div>

    {{-- Search and Filter --}}
    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="summary-card mb-4">

        <h5 class="fw-bold mb-3">Search & Filter Customers</h5>

        <div class="row g-3 align-items-end">

            <div class="col-12 col-md-5">
                <label for="search" class="form-label fw-semibold">
                    Search Customer
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    placeholder="Name, email or phone..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="orders" class="form-label fw-semibold">
                    Order Activity
                </label>

                <select name="orders" id="orders" class="form-select">
                    <option value="">All Customers</option>

                    <option value="with_orders"
                        @selected(request('orders') === 'with_orders')>
                        With Orders
                    </option>

                    <option value="without_orders"
                        @selected(request('orders') === 'without_orders')>
                        Without Orders
                    </option>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label for="returns" class="form-label fw-semibold">
                    Return Activity
                </label>

                <select name="returns" id="returns" class="form-select">
                    <option value="">All</option>

                    <option value="with_returns"
                        @selected(request('returns') === 'with_returns')>
                        With Returns
                    </option>

                    <option value="without_returns"
                        @selected(request('returns') === 'without_returns')>
                        Without Returns
                    </option>
                </select>
            </div>

            <div class="col-6 col-md-1">
                <button type="submit" class="btn btn-dark w-100">
                    Search
                </button>
            </div>

            <div class="col-6 col-md-1">
                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- Registered Customers Table --}}
    <section class="users-card">

        <div class="users-card-header">
            <h5>Registered Customers</h5>

            <span class="text-muted small">
                {{ $users->total() }} customer(s) total
            </span>
        </div>

        @if($users->count())

            <div class="table-responsive">
                <table class="users-table">

                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Orders</th>
                            <th>Return Requests</th>
                            <th>Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($users as $user)
                            <tr>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="user-avatar">
                                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                        </span>

                                        <div>
                                            <div class="user-name">
                                                {{ $user->name ?? 'N/A' }}
                                            </div>

                                            <small class="text-muted">
                                                ID: {{ $user->id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td class="user-email">
                                    {{ $user->email ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $user->customer_phone ?: 'N/A' }}
                                </td>

                                <td>
                                    @php
                                        $location = collect([
                                            $user->city,
                                            $user->state
                                        ])->filter()->implode(', ');
                                    @endphp

                                    {{ $location ?: 'N/A' }}
                                </td>

                                <td>
                                    <span class="count-badge">
                                        {{ $user->orders_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="count-badge return-badge">
                                        {{ $user->return_requests_count }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="details-btn">
                                        View Details &rarr;
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3">

                <small class="text-muted">
                    Showing {{ $users->firstItem() ?? 0 }}
                    to {{ $users->lastItem() ?? 0 }}
                    of {{ $users->total() }} customers
                </small>

                {{ $users->links() }}

            </div>

        @else

            <div class="empty-state">
                <h5>No Registered Customers Found</h5>

                <p class="mb-0">
                    Try changing your search or filter options.
                </p>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-dark mt-3">
                    Clear Search & Filters
                </a>
            </div>

        @endif

    </section>

    <div class="footer-note">
        ShopEasy Admin Panel &mdash; User Management
    </div>

</main>

</body>
</html>
