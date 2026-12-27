<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Request Details - ShopEasy</title>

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

        .info-label {
            color: #777;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            min-height: 43px;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea.form-control {
            min-height: 110px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            background: #fff;
            color: #222;
            border: 1px solid #ddd;
            text-decoration: none;
            font-weight: 700;
        }

        .back-btn:hover {
            background: #f1f1f1;
        }

        .save-btn {
            padding: 11px 20px;
            border: 1px solid #202124;
            border-radius: 8px;
            background: #202124;
            color: white;
            font-weight: 700;
        }

        .save-btn:hover {
            background: #d4af37;
            border-color: #d4af37;
            color: #111;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #f3f4f6;
            color: #444;
            font-size: 12px;
            font-weight: 700;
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

        .status-rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media (max-width: 767px) {
            .page-heading {
                font-size: 24px;
            }

            .panel-body {
                padding: 17px;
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

            <h1 class="page-heading mb-2">
                Return Request #{{ $returnRequest->id }}
            </h1>

            <p class="subtitle mb-0">
                Review the customer's request and update its status.
            </p>
        </div>

        <a href="{{ route('admin.returns.index') }}" class="back-btn">
            &larr; Back to Return Requests
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct these errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Request and customer information --}}
    <div class="panel">
        <div class="panel-heading">Request Information</div>

        <div class="panel-body">
            <div class="row g-4">

                <div class="col-12 col-md-6">
                    <div class="info-label">Request ID</div>
                    <div class="info-value">#{{ $returnRequest->id }}</div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Request Date</div>
                    <div class="info-value">
                        {{ $returnRequest->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Customer Name</div>
                    <div class="info-value">
                        {{ $returnRequest->user->name ?? 'Customer unavailable' }}
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Customer Email</div>
                    <div class="info-value">
                        {{ $returnRequest->user->email ?? '—' }}
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Order Number</div>
                    <div class="info-value">
                        {{ $returnRequest->order->order_number
                            ?? ('Order #' . ($returnRequest->order_id ?? '—')) }}
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Product</div>
                    <div class="info-value">
                        {{ $returnRequest->orderItem->product_name
                            ?? $returnRequest->orderItem->name
                            ?? ('Item #' . ($returnRequest->order_item_id ?? '—')) }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label">Return Reason</div>
                    <div class="info-value">
                        {{ $returnRequest->reason ?? '—' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label">Customer Details</div>
                    <div class="info-value" style="font-weight:400;white-space:pre-line;">
                        {{ $returnRequest->details ?: 'No additional details provided.' }}
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Current Request Status</div>
                    <div>
                        <span class="status-badge status-{{ strtolower($returnRequest->status ?? 'requested') }}">
                            {{ ucfirst(str_replace('_', ' ', $returnRequest->status ?? 'requested')) }}
                        </span>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="info-label">Current Refund Status</div>
                    <div>
                        <span class="status-badge status-{{ strtolower($returnRequest->refund_status ?? 'pending') }}">
                            {{ ucfirst(str_replace('_', ' ', $returnRequest->refund_status ?? 'not_applicable')) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Admin update form --}}
    <div class="panel">
        <div class="panel-heading">Manage Return Request</div>

        <div class="panel-body">
            <form action="{{ route('admin.returns.update', $returnRequest) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label">
                            Request Status
                        </label>

                        <select id="status" name="status" class="form-select" required>
                            @foreach([
                                'requested' => 'Requested',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'completed' => 'Completed',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('status', $returnRequest->status) === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="refund_status" class="form-label">
                            Refund Status
                        </label>

                        <select id="refund_status"
                                name="refund_status"
                                class="form-select"
                                required>
                            @foreach([
                                'not_applicable' => 'Not Applicable',
                                'pending' => 'Pending',
                                'processed' => 'Processed',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('refund_status', $returnRequest->refund_status ?? 'not_applicable') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted">
                            This records refund status; it does not transfer money.
                        </small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="refund_amount" class="form-label">
                            Refund Amount (₹)
                        </label>

                        <input type="number"
                               id="refund_amount"
                               name="refund_amount"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('refund_amount', $returnRequest->refund_amount) }}"
                               placeholder="Enter refund amount">
                    </div>

                    <div class="col-12">
                        <label for="admin_notes" class="form-label">
                            Admin Notes
                        </label>

                        <textarea id="admin_notes"
                                  name="admin_notes"
                                  class="form-control"
                                  maxlength="1000"
                                  placeholder="Add internal notes about this request">{{ old('admin_notes', $returnRequest->admin_notes) }}</textarea>
                    </div>

                    <div class="col-12 d-flex flex-wrap justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.returns.index') }}"
                           class="back-btn">
                            Cancel
                        </a>

                        <button type="submit" class="save-btn">
                            Save Changes
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</div>
</body>
</html>
