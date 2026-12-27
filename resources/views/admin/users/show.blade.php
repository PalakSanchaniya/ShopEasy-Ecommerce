
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - ShopEasy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .page-wrapper {
            padding: 35px 0 55px;
        }

        .page-heading {
            font-size: 29px;
            font-weight: 800;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 16px;
            background: #fff;
            color: #222;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #d4af37;
            color: #111;
        }

        .section-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .section-heading {
            padding: 18px 22px;
            background: #fffdf6;
            border-bottom: 1px solid #eee7d2;
            font-size: 17px;
            font-weight: 800;
        }

        .section-body {
            padding: 22px;
        }

        .info-label {
            color: #777;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .stat-card {
            padding: 18px;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
            height: 100%;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            color: #987408;
        }

        .stat-label {
            color: #777;
            font-size: 13px;
        }

        .table-responsive {
            width: 100%;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: #202124;
            color: #fff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px;
            font-size: 13px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #f3f4f6;
            color: #444;
            white-space: nowrap;
        }

        .status-success {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fff1c9;
            color: #946200;
        }

        .status-failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty-message {
            padding: 28px 15px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 767px) {
            .page-heading {
                font-size: 24px;
            }

            .section-body {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<div class="container page-wrapper">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="small fw-bold text-uppercase mb-2"
                 style="color:#a17a08;letter-spacing:1.3px;">
                ShopEasy Admin
            </div>

            <h1 class="page-heading mb-2">Customer Details</h1>

            <p class="subtitle mb-0">
                View customer information, orders and return requests.
            </p>
        </div>

<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.users.index') }}" class="back-btn">
        &larr; Back to Customers
    </a>

    <a href="{{ route('admin.users.edit', $user) }}"
       class="back-btn"
       style="background:#202124;color:#fff;border-color:#202124;">
        Edit Customer
    </a>
</div>
    </div>

    {{-- Customer Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Customer Name</div>
                <div class="fw-bold mt-2">{{ $user->name }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Orders</div>
                <div class="stat-number">{{ $user->orders->count() }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Return Requests</div>
                <div class="stat-number">{{ $user->returnRequests->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Customer Profile --}}
    <div class="section-card">
        <div class="section-heading">Customer Profile</div>

        <div class="section-body">
            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $user->name ?: '—' }}</div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">{{ $user->email ?: '—' }}</div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Phone Number</div>
                    <div class="info-value">{{ $user->customer_phone ?: '—' }}</div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Registered On</div>
                    <div class="info-value">
                        {{ $user->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label">Address</div>
                    <div class="info-value">
                        {{ $user->address_line ?: '—' }}
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="info-label">City</div>
                    <div class="info-value">{{ $user->city ?: '—' }}</div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="info-label">State</div>
                    <div class="info-value">{{ $user->state ?: '—' }}</div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="info-label">Postal Code</div>
                    <div class="info-value">{{ $user->postal_code ?: '—' }}</div>
                </div>

                <div class="col-12">
                    <div class="info-label">Country</div>
                    <div class="info-value">{{ $user->country ?: '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Order History --}}
    <div class="section-card">
        <div class="section-heading">Order History</div>

        @if($user->orders->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Return Requests</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($user->orders as $order)
                        @php
                            $paymentStatus = strtolower($order->payment_status ?? 'unknown');

                            $paymentClass = in_array($paymentStatus, ['paid', 'completed', 'success'])
                                ? 'status-success'
                                : (in_array($paymentStatus, ['failed', 'cancelled'])
                                    ? 'status-failed'
                                    : 'status-pending');
                        @endphp

                        <tr>
                            <td class="fw-bold">
                                {{ $order->order_number ?? ('Order #' . $order->id) }}
                            </td>

                            <td>{{ $order->created_at?->format('d M Y') ?? '—' }}</td>

                            <td class="fw-bold">
                                ₹{{ number_format((float) ($order->total ?? 0), 2) }}
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}
                            </td>

                            <td>
                                <span class="status-badge {{ $paymentClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'N/A')) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge">
                                    {{ ucfirst(str_replace('_', ' ', $order->status ?? 'pending')) }}
                                </span>
                            </td>

                            <td>{{ $order->return_requests_count ?? $order->returnRequests->count() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-message">
                This customer has not placed any orders yet.
            </div>
        @endif
    </div>

    {{-- Return Request History --}}
    <div class="section-card">
        <div class="section-heading">Return Request History</div>

        @if($user->returnRequests->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Order ID</th>
                        <th>Request Status</th>
                        <th>Requested On</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($user->returnRequests as $returnRequest)
                        <tr>
                            <td class="fw-bold">#{{ $returnRequest->id }}</td>
                            <td>{{ $returnRequest->order_id ?? '—' }}</td>
                            <td>
                                <span class="status-badge">
                                    {{ ucfirst(str_replace('_', ' ', $returnRequest->status ?? 'pending')) }}
                                </span>
                            </td>
                            <td>
                                {{ $returnRequest->created_at?->format('d M Y') ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-message">
                This customer has no return requests.
            </div>
        @endif
    </div>

    <div class="text-center text-muted small mt-4">
        ShopEasy &copy; {{ date('Y') }} — Customer Management
    </div>

</div>
</body>
</html>
