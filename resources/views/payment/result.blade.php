@extends('layouts.app')

@section('title', 'Payment Result - ShopEasy')

@section('content')
<style>
    .payment-result-page {
        min-height: 70vh;
        padding: 55px 15px;
        background: #f5f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .result-card {
        width: 100%;
        max-width: 560px;
        padding: 40px 30px;
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 18px;
        text-align: center;
        box-shadow: 0 8px 28px rgba(0,0,0,.06);
    }

    .result-icon {
        width: 78px;
        height: 78px;
        margin: 0 auto 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
    }

    .result-success {
        background: #dcfce7;
        color: #15803d;
    }

    .result-failed {
        background: #fee2e2;
        color: #b91c1c;
    }

    .result-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .result-card h2 {
        font-weight: 800;
        margin-bottom: 12px;
    }

    .result-description {
        color: #6b7280;
        line-height: 1.7;
    }

    .result-details {
        margin: 25px 0;
        padding: 18px;
        border: 1px solid #eee;
        border-radius: 12px;
        text-align: left;
    }

    .result-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 9px 0;
        font-size: 14px;
    }

    .result-row + .result-row {
        border-top: 1px solid #eee;
    }

    .result-row span:first-child {
        color: #777;
    }

    .result-row strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    .result-amount {
        color: #936f08;
        font-size: 18px;
    }

    .result-btn {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 9px;
        background: #202124;
        color: #fff;
        text-decoration: none;
        font-weight: 700;
    }

    .result-btn:hover {
        background: #a17a08;
        color: #fff;
    }

    .demo-note {
        margin-top: 22px;
        padding: 12px;
        background: #fff7dc;
        border-radius: 9px;
        color: #765700;
        font-size: 12px;
    }
</style>

@php
    $paymentStatus = strtolower($order->payment_status ?? 'pending');

    if ($paymentStatus === 'paid') {
        $iconClass = 'result-success';
        $icon = 'fa-check';
        $heading = 'Payment Successful!';
        $description = 'Your demo payment was marked as successful. Your order has been placed.';
        $statusLabel = 'Paid (Demo)';
    } elseif ($paymentStatus === 'failed') {
        $iconClass = 'result-failed';
        $icon = 'fa-xmark';
        $heading = 'Payment Failed';
        $description = 'The demo payment was unsuccessful. No money has been deducted.';
        $statusLabel = 'Failed';
    } else {
        $iconClass = 'result-pending';
        $icon = 'fa-clock';
        $heading = 'Payment Pending';
        $description = 'Your payment has not been completed yet.';
        $statusLabel = ucfirst($paymentStatus);
    }
@endphp

<div class="payment-result-page">
    <div class="result-card">

        <div class="result-icon {{ $iconClass }}">
            <i class="fa-solid {{ $icon }}"></i>
        </div>

        <h2>{{ $heading }}</h2>

        <p class="result-description">
            {{ $description }}
        </p>

        <div class="result-details">
            <div class="result-row">
                <span>Order Number</span>
                <strong>{{ $order->order_number ?? 'Order #' . $order->id }}</strong>
            </div>

            <div class="result-row">
                <span>Order Amount</span>
                <strong class="result-amount">
                    ₹{{ number_format((float) $order->total, 2) }}
                </strong>
            </div>

            <div class="result-row">
                <span>Payment Method</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</strong>
            </div>

            <div class="result-row">
                <span>Payment Status</span>
                <strong>{{ $statusLabel }}</strong>
            </div>
        </div>

        <a href="{{ route('orders.show', $order->id) }}" class="result-btn">
            <i class="fa-solid fa-box me-2"></i>
            View Order Details
        </a>

        <div class="demo-note">
            <i class="fa-solid fa-circle-info me-1"></i>
            Demo simulation only. This page does not confirm or process any real-world payment.
        </div>

    </div>
</div>
@endsection
