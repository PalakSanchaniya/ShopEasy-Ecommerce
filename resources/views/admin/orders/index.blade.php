
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management | ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --gold: #d4af37;
            --gold-light: #fff5d6;
            --page-bg: #f4f5f7;
            --text-dark: #222;
            --muted: #777;
            --border: #e8e8e8;
            --navbar: #171717;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--page-bg);
            color: var(--text-dark);
        }

        /* Navbar */
        .admin-navbar {
            background: var(--navbar);
            color: #fff;
            padding: 14px 28px;
            border-bottom: 3px solid var(--gold);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--gold);
            text-decoration: none;
        }

        .brand span {
            color: #fff;
        }

        .brand small {
            display: block;
            color: #ccc;
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-btn {
            color: #fff;
            text-decoration: none;
            border: 1px solid #444;
            border-radius: 7px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-btn i {
            color: var(--gold);
            margin-right: 5px;
        }

        .nav-btn:hover {
            border-color: var(--gold);
            color: var(--gold-light);
        }

        /* Main layout */
        .main-container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .heading-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .heading-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: var(--gold-light);
            color: #a88416;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 6px;
            color: #172033;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
        }

        /* Orders table card */
        .content-card {
            background: #fff;
            border: 1px solid #e5eaf1;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
            overflow: hidden;
        }

        .content-card-header {
            padding: 19px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--border);
            background: #fff;
        }

        .content-card-title {
            font-size: 16px;
            font-weight: 750;
            margin: 0;
            color: #172033;
        }

        .content-card-title i {
            color: #a88416;
            margin-right: 8px;
        }

        .total-badge {
            background: #fffaf0;
            color: #806719;
            border: 1px solid #f0dfaa;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-responsive {
            width: 100%;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            vertical-align: middle;
            background: #fff;
        }

        .orders-table thead th {
            background: #f8f6ef;
            color: #66521c;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 1px solid #e9dfc5;
            white-space: nowrap;
        }

        .orders-table tbody td {
            padding: 16px 15px;
            font-size: 12px;
            border-bottom: 1px solid #ededed;
            color: #292929;
            background: #fff;
        }

        .orders-table tbody tr:last-child td {
            border-bottom: none;
        }

        .orders-table tbody tr:hover td {
            background: #fffdf7;
        }

        .order-number {
            color: #8b6c15;
            font-weight: 800;
            white-space: nowrap;
        }

        .secondary-text {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .amount {
            font-weight: 800;
            white-space: nowrap;
        }

        /* Order status badges */
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing,
        .status-confirmed {
            background: #e5efff;
            color: #2454a6;
        }

        .status-shipped {
            background: #f0e7ff;
            color: #6b35a5;
        }

        .status-delivered,
        .status-completed {
            background: #e2f5e9;
            color: #18763a;
        }

        .status-cancelled {
            background: #fde8e8;
            color: #b42318;
        }

        .status-default {
            background: #f1f3f5;
            color: #495057;
        }

        /* Update status form */
        .status-form {
            min-width: 145px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .status-form .form-select {
            font-size: 11px;
            border: 1px solid #dedede;
            border-radius: 6px;
            padding: 8px;
            background-color: #fff;
            color: #222;
        }

        .status-form .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem #d4af3725;
        }

        .save-btn {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: #171717;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            transition: background .2s ease;
        }

        .save-btn:hover {
            background: var(--gold-light);
            color: #171717;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 65px 20px;
            color: var(--muted);
            background: #fff;
        }

        .empty-state i {
            font-size: 38px;
            color: #b08d20;
            margin-bottom: 15px;
        }

        .empty-state h5 {
            color: #172033;
            font-weight: 750;
        }

        /* Pagination */
        .pagination {
            margin: 0;
            padding: 18px;
        }

        .pagination .page-link {
            color: #806719;
            border-color: var(--border);
        }

        .pagination .active .page-link {
            background: var(--gold);
            border-color: var(--gold);
            color: #171717;
        }

        .alert {
            border-radius: 8px;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .main-container {
                padding: 22px 16px;
            }

            .orders-table thead th,
            .orders-table tbody td {
                padding: 12px 10px;
            }
        }

        @media (max-width: 768px) {
            .admin-navbar {
                padding: 13px 16px;
            }

            .brand {
                font-size: 20px;
            }

            .nav-btn {
                padding: 9px;
            }

            .nav-btn .btn-text {
                display: none;
            }

            .main-container {
                padding: 20px 12px;
            }

            .page-header {
                align-items: flex-start;
            }

            .page-title {
                font-size: 21px;
            }

            .heading-icon {
                width: 45px;
                height: 45px;
            }

            .content-card-header {
                padding: 15px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<header class="admin-navbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="fa-solid fa-bag-shopping"></i>
        Shop<span>Easy</span>
        <small>ADMINISTRATION PANEL</small>
    </a>

    <div class="nav-actions">
        <a href="{{ route('admin.dashboard') }}" class="nav-btn">
            <i class="fa-solid fa-gauge-high"></i>
            <span class="btn-text">Dashboard</span>
        </a>
    </div>
</header>

<main class="main-container">

    <div class="page-header">
        <div class="heading-group">
            <div class="heading-icon">
                <i class="fa-solid fa-box-open"></i>
            </div>

            <div>
                <h1 class="page-title">Orders Management</h1>
                <p class="page-subtitle">
                    View customer orders and manage order status.
                </p>
            </div>
        </div>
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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Only the All Customer Orders box remains --}}
    <section class="content-card">
        <div class="content-card-header">
            <h2 class="content-card-title">
                <i class="fa-solid fa-list-check"></i>
                All Customer Orders
            </h2>

            <span class="total-badge">
                <i class="fa-solid fa-box me-1"></i>
                Total: {{ $orders->total() }} orders
            </span>
        </div>

        @if($orders->count())
            <div class="table-responsive">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Order Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Current Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
@php
    $currentStatus = strtolower($order->status ?? 'pending');

    $knownStatuses = [
        'pending',
        'placed',
        'processing',
        'confirmed',
        'shipped',
        'delivered',
        'completed',
        'cancelled',
        'payment_failed',
    ];

    $statusClass = in_array($currentStatus, $knownStatuses)
        ? 'status-' . $currentStatus
        : 'status-default';
@endphp

                            <tr>
                                <td>
                                    <div class="order-number">
                                        {{ $order->order_number ?? 'Order #' . $order->id }}
                                    </div>
                                    <div class="secondary-text">
                                        ID: {{ $order->id }}
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $order->customer_name ?? 'N/A' }}</strong>
                                    <div class="secondary-text">
                                        {{ $order->customer_email ?? '' }}
                                    </div>
                                    <div class="secondary-text">
                                        {{ $order->customer_phone ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        {{ $order->created_at ? $order->created_at->format('d M Y') : '—' }}
                                    </strong>
                                    <div class="secondary-text">
                                        {{ $order->created_at ? $order->created_at->format('h:i A') : '' }}
                                    </div>
                                </td>

                                <td class="amount">
                                    ₹{{ number_format((float) ($order->total ?? 0), 2) }}
                                </td>

                                <td>
                                    <strong>
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}
                                    </strong>
                                    <div class="secondary-text">
                                        Payment:
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'N/A')) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($currentStatus) }}
                                    </span>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('admin.orders.updateStatus', $order) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="status" class="form-select" required>
                                            
@foreach([
    'pending',
    'placed',
    'processing',
    'confirmed',
    'shipped',
    'delivered',
    'completed',
    'cancelled',
    'payment_failed'
] as $status)
                                                <option
                                                    value="{{ $status }}"
                                                    @selected($currentStatus === $status)
                                                >
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="save-btn">
                                            <i class="fa-solid fa-check me-1"></i>
                                            Save Status
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fa-solid fa-box-open d-block"></i>
                <h5>No Orders Found</h5>
                <p class="mb-0">
                    Orders will appear here when customers place them.
                </p>
            </div>
        @endif
    </section>

</main>

</body>
</html>
