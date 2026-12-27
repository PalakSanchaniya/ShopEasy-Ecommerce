<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Requests - ShopEasy Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            color: #222;
            font-family: Arial, sans-serif;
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

        .panel {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
            margin-bottom: 24px;
        }

        .panel-heading {
            padding: 18px 22px;
            background: #fffdf6;
            border-bottom: 1px solid #eee7d2;
            font-weight: 800;
        }

        .panel-body {
            padding: 22px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            background: #202124;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
        }

        .back-btn:hover {
            background: #d4af37;
            color: #111;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            border-radius: 8px;
            font-size: 13px;
        }

        .btn-search {
            min-height: 42px;
            padding: 9px 18px;
            border: 1px solid #202124;
            border-radius: 8px;
            background: #202124;
            color: #fff;
            font-weight: 700;
        }

        .btn-search:hover {
            background: #d4af37;
            color: #111;
            border-color: #d4af37;
        }

        .table-responsive {
            width: 100%;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            padding: 14px;
            background: #202124;
            color: #fff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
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
            background: #f3f4f6;
            color: #444;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-requested,
        .status-pending {
            background: #fff1c9;
            color: #946200;
        }

        .status-approved,
        .status-completed,
        .status-processed {
            background: #dcfce7;
            color: #166534;
        }

        .status-rejected,
        .status-failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .details-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            background: #202124;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .details-btn:hover {
            background: #d4af37;
            color: #111;
        }

        .empty-message {
            padding: 35px 15px;
            text-align: center;
            color: #777;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media (max-width: 767px) {
            .page-heading {
                font-size: 24px;
            }

            .panel-body {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<div class="container page-wrapper">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="small fw-bold text-uppercase mb-2"
                 style="color:#a17a08;letter-spacing:1.3px;">
                ShopEasy Admin
            </div>

            <h1 class="page-heading mb-2">Return Requests</h1>

            <p class="subtitle mb-0">
                Review customer return requests and manage their status.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            &larr; Admin Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Search and Filter --}}
    <div class="panel">
        <div class="panel-heading">Search &amp; Filter Requests</div>

        <div class="panel-body">
            <form method="GET" action="{{ route('admin.returns.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6">
                        <label for="search" class="form-label">Search</label>

                        <input type="text"
                               id="search"
                               name="search"
                               class="form-control"
                               placeholder="Customer, email, order number or reason"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="status" class="form-label">Request Status</label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>

                            @foreach(['requested', 'approved', 'rejected', 'completed'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn-search flex-grow-1">
                            Search
                        </button>

                        <a href="{{ route('admin.returns.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Requests Table --}}
    <div class="panel">
        <div class="panel-heading d-flex flex-wrap justify-content-between gap-2">
            <span>All Return Requests</span>

            <span class="text-muted small">
                {{ $requests->total() }} request(s) found
            </span>
        </div>

        @if($requests->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Customer</th>
                        <th>Order Number</th>
                        <th>Product</th>
                        <th>Reason</th>
                        <th>Request Status</th>
                        <th>Refund Status</th>
                        <th>Requested On</th>
                        <th>Action</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($requests as $returnRequest)
                        @php
                            $requestStatus = strtolower($returnRequest->status ?? 'requested');
                            $refundStatus = strtolower($returnRequest->refund_status ?? 'not_applicable');

                            $requestClass = in_array($requestStatus, [
                                'requested', 'approved', 'rejected', 'completed'
                            ]) ? 'status-' . $requestStatus : '';

                            $refundClass = in_array($refundStatus, [
                                'pending', 'processed', 'failed'
                            ]) ? 'status-' . $refundStatus : '';
                        @endphp

                        <tr>
                            <td class="fw-bold">#{{ $returnRequest->id }}</td>

                            <td>
                                <div class="fw-bold">
                                    {{ $returnRequest->user->name ?? 'Customer unavailable' }}
                                </div>

                                <div class="text-muted small">
                                    {{ $returnRequest->user->email ?? '—' }}
                                </div>
                            </td>

                            <td>
                                {{ $returnRequest->order->order_number
                                    ?? ('Order #' . ($returnRequest->order_id ?? '—')) }}
                            </td>

                            <td>
                                {{ $returnRequest->orderItem->product_name
                                    ?? $returnRequest->orderItem->name
                                    ?? 'Product #' . ($returnRequest->order_item_id ?? '—') }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($returnRequest->reason ?? '—', 35) }}
                            </td>

                            <td>
                                <span class="status-badge {{ $requestClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $requestStatus)) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $refundClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $refundStatus)) }}
                                </span>
                            </td>

                            <td>
                                {{ $returnRequest->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.returns.show', $returnRequest) }}"
                                   class="details-btn">
                                    View Details &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $requests->links() }}
            </div>
        @else
            <div class="empty-message">
                <h5 class="fw-bold">No Return Requests Found</h5>
                <p class="mb-0">
                    Return requests will appear here when customers submit them.
                </p>
            </div>
        @endif
    </div>

</div>
</body>
</html>
