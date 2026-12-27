
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - ShopEasy</title>

    <style>
        :root {
            --gold: #b99535;
            --dark: #1b1b1b;
            --muted: #6b7280;
            --line: #e5e7eb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f2f3f5;
            color: #222;
            font-family: Arial, Helvetica, sans-serif;
        }

        .topbar {
            background: var(--dark);
            color: #fff;
            padding: 14px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: var(--gold);
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .back-link {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .page {
            max-width: 900px;
            margin: 24px auto;
            padding: 0 14px;
        }

        .invoice {
            background: #fff;
            padding: 32px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 5px 24px rgba(0,0,0,.06);
        }

        .invoice-head {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 2px solid var(--gold);
        }

        .invoice-label {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .muted { color: var(--muted); }

        .small {
            font-size: 11px;
            line-height: 1.6;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr 1fr;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--line);
        }

        .detail-block { min-width: 0; }

        .eyebrow {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .detail-block p {
            margin: 0 0 4px;
            font-size: 11px;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .section-heading {
            margin: 20px 0 10px;
            font-size: 14px;
            font-weight: 800;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            padding: 10px 8px;
            background: #f5f5f5;
            color: #555;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .items-table td {
            padding: 10px 8px;
            border-bottom: 1px solid var(--line);
            font-size: 11px;
            vertical-align: top;
        }

        .text-right { text-align: right !important; }

        .totals {
            width: 280px;
            max-width: 100%;
            margin: 16px 0 0 auto;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            font-size: 12px;
        }

        .grand-total {
            margin-top: 5px;
            padding-top: 10px;
            border-top: 2px solid var(--dark);
            font-size: 17px;
            font-weight: 800;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            background: #f4f0e3;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .thank-you {
            margin-top: 22px;
            padding: 12px;
            border-left: 3px solid var(--gold);
            background: #faf8f1;
            font-size: 11px;
            line-height: 1.6;
        }

        .invoice-footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            text-align: center;
            color: var(--muted);
            font-size: 10px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin: 16px 0 30px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gold { background: var(--gold); color: #171717; }
        .btn-dark { background: var(--dark); color: #fff; }

        /* Reviews */
        .review-section {
            display: block;
            margin-top: 28px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
        }

        .review-section h2 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .review-card {
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
        }

        .review-product-name {
            margin: 0 0 10px;
            font-size: 15px;
            font-weight: 700;
        }

        .review-form label.field-label {
            display: block;
            margin: 12px 0 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .review-form select,
        .review-form textarea {
            display: block;
            width: 100%;
            max-width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font: inherit;
            font-size: 13px;
        }

        .review-form textarea {
            min-height: 85px;
            resize: vertical;
        }

        .review-form button {
            margin-top: 10px;
            padding: 10px 14px;
            border: 0;
            border-radius: 5px;
            background: var(--dark);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .review-message {
            margin: 12px 0;
            padding: 10px 12px;
            border-radius: 5px;
            background: #f9fafb;
            font-size: 13px;
        }

        .review-message.success {
            background: #ecfdf5;
            color: #166534;
        }

        .review-message.error {
            background: #fef2f2;
            color: #991b1b;
        }

        .reviewed-label {
            color: #166534;
            font-size: 13px;
            font-weight: 700;
        }

        @media (max-width: 650px) {
            .invoice { padding: 18px 12px; }
            .invoice-head { flex-direction: column; }
            .details-grid { grid-template-columns: 1fr; gap: 14px; }
            .invoice-label { font-size: 25px; }
            .topbar { padding: 13px; }

            .items-table th,
            .items-table td {
                padding: 7px 5px;
                font-size: 10px;
            }

            .review-section { padding: 14px; }
            .actions { flex-wrap: wrap; }
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        @media print {
            html, body {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .topbar, .actions, .no-print {
                display: none !important;
            }

            .page {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .invoice {
                width: 100%;
                padding: 0;
                border: 0;
                box-shadow: none;
            }

            .invoice-head,
            .details-grid,
            .totals,
            .thank-you,
            .invoice-footer {
                break-inside: avoid;
            }

            .items-table { page-break-inside: auto; }
            .items-table tr { break-inside: avoid; }

            .items-table th {
                background: #f1f1f1 !important;
            }
        }
    </style>
</head>

<body>
@php
    $items = $order->items ?? collect();
    $calculatedSubtotal = 0;

    foreach ($items as $item) {
        $quantity = (float) ($item->quantity ?? 0);
        $price = (float) ($item->price ?? $item->unit_price ?? 0);

        if ($price <= 0 && optional($item->product)->price !== null) {
            $price = (float) $item->product->price;
        }

        $calculatedSubtotal += $price * $quantity;
    }

    $storedSubtotal = (float) ($order->subtotal ?? 0);
    $deliveryFee = (float) ($order->delivery_fee ?? 0);
    $storedTotal = (float) ($order->total ?? 0);

    $subtotal = $storedSubtotal > 0 ? $storedSubtotal : $calculatedSubtotal;
    $grandTotal = $storedTotal > 0 ? $storedTotal : ($subtotal + $deliveryFee);

    $isDelivered = strtolower((string) $order->status) === 'delivered';
    $userReviews = $userReviews ?? collect();
@endphp

<header class="topbar">
    <a href="{{ route('home') }}" class="brand">ShopEasy</a>
    <a href="{{ route('orders.index') }}" class="back-link">&#8592; My Orders</a>
</header>

<main class="page">
    <section class="invoice">
        <div class="invoice-head">
            <div>
                <a href="{{ route('home') }}" class="brand">ShopEasy</a>
                <div class="muted small" style="margin-top:6px;">ONLINE SHOPPING STORE</div>
                <div class="muted small">Thank you for your purchase.</div>
            </div>

            <div>
                <div class="invoice-label">INVOICE</div>
                <div class="small muted">
                    Invoice No: {{ $order->order_number ?: ('ORD-' . $order->id) }}
                </div>
                <div class="small muted">
                    Date: {{ optional($order->created_at)->format('d M Y') ?? '—' }}
                </div>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-block">
                <div class="eyebrow">Billed To</div>
                <p><strong>{{ $order->customer_name ?: 'Customer' }}</strong></p>

                @if($order->customer_email)
                    <p>{{ $order->customer_email }}</p>
                @endif

                @if($order->customer_phone)
                    <p>{{ $order->customer_phone }}</p>
                @endif
            </div>

            <div class="detail-block">
                <div class="eyebrow">Delivery Address</div>
                <p>{{ $order->address_line ?: 'Address not available' }}</p>
                <p>
                    {{ collect([$order->city, $order->state, $order->postal_code])->filter()->implode(', ') }}
                </p>

                @if($order->country)
                    <p>{{ $order->country }}</p>
                @endif
            </div>

            <div class="detail-block">
                <div class="eyebrow">Order Details</div>
                <p>Order ID: <strong>#{{ $order->id }}</strong></p>
                <p>Status: <span class="status">{{ $order->status ?: 'Pending' }}</span></p>
                <p>Payment: <strong>{{ $order->payment_method ?: 'Not specified' }}</strong></p>
                <p>Payment status: <strong>{{ $order->payment_status ?: 'Not specified' }}</strong></p>
            </div>
        </div>

        <h2 class="section-heading">Purchased Items</h2>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:7%;">No.</th>
                    <th>Product Description</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $quantity = (float) ($item->quantity ?? 0);
                        $price = (float) ($item->price ?? $item->unit_price ?? 0);

                        if ($price <= 0 && optional($item->product)->price !== null) {
                            $price = (float) $item->product->price;
                        }

                        $lineTotal = $price * $quantity;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ optional($item->product)->name ?? ($item->product_name ?? 'Product Item') }}</strong></td>
                        <td class="text-right">₹{{ number_format($price, 2) }}</td>
                        <td class="text-right">{{ number_format($quantity, 0) }}</td>
                        <td class="text-right"><strong>₹{{ number_format($lineTotal, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            No purchased items were found for this order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span class="muted">Subtotal</span>
                <strong>₹{{ number_format($subtotal, 2) }}</strong>
            </div>
            <div class="total-row">
                <span class="muted">Delivery Fee</span>
                <strong>
                    @if($deliveryFee <= 0)
                        FREE
                    @else
                        ₹{{ number_format($deliveryFee, 2) }}
                    @endif
                </strong>
            </div>
            <div class="total-row grand-total">
                <span>Grand Total</span>
                <span>₹{{ number_format($grandTotal, 2) }}</span>
            </div>
        </div>

        @if($order->notes)
            <div class="thank-you"><strong>Order Notes:</strong> {{ $order->notes }}</div>
        @endif

        <div class="thank-you">
            <strong>Thank you for shopping with ShopEasy!</strong><br>
            Please keep this invoice for your records.
        </div>

        <footer class="invoice-footer">
            <strong>ShopEasy</strong><br>
            Invoice generated electronically for your order.
        </footer>
    </section>

    {{-- Review heading is always visible. The form is allowed only for delivered orders. --}}
    <section class="review-section no-print">
        <h2>Rate Your Purchased Products</h2>
        <p class="muted small">
            Share your experience with products from this order.
            Reviews are available only after the order is delivered.
        </p>

        @if(session('success'))
            <div class="review-message success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="review-message error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="review-message error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!$isDelivered)
            <div class="review-message">
                You can review these products after your order is delivered.
            </div>
        @elseif($items->isEmpty())
            <p class="muted">No products were found for this order.</p>
        @else
            @foreach($items as $item)
                @php
                    $product = $item->product;
                    $productId = $item->product_id;
                    $alreadyReviewed = $productId && $userReviews->has($productId);
                @endphp

                @if($product && $productId)
                    <div class="review-card">
                        <h3 class="review-product-name">{{ $product->name }}</h3>

                        @if($alreadyReviewed)
                            <p class="reviewed-label">✓ You have already reviewed this product.</p>
                            <p class="muted small">
                                Your rating: {{ $userReviews->get($productId)->rating }} / 5
                            </p>
                        @else
                            <form class="review-form" method="POST"
                                  action="{{ route('reviews.store', $productId) }}">
                                @csrf

                                <label class="field-label" for="rating-{{ $productId }}">
                                    Your Rating (1 to 5 stars)
                                </label>
                                <select id="rating-{{ $productId }}" name="rating" required>
                                    <option value="">Choose rating</option>
                                    <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>★★★★★ - Excellent</option>
                                    <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>★★★★☆ - Very Good</option>
                                    <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>★★★☆☆ - Good</option>
                                    <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>★★☆☆☆ - Fair</option>
                                    <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>★☆☆☆☆ - Poor</option>
                                </select>

                                <label class="field-label" for="review-{{ $productId }}">
                                    Your Review (optional)
                                </label>
                                <textarea id="review-{{ $productId }}" name="review"
                                          maxlength="1000"
                                          placeholder="What did you think about this product?">{{ old('review') }}</textarea>

                                <button type="submit">Submit Review</button>
                            </form>
                        @endif
                    </div>
                @endif
            @endforeach
        @endif
    </section>

    <div class="actions">
        <a href="{{ route('orders.index') }}" class="btn btn-dark">Back to Orders</a>
        <button type="button" class="btn btn-gold" onclick="window.print()">
            Download / Save as PDF
        </button>
    </div>
</main>
</body>
</html>
