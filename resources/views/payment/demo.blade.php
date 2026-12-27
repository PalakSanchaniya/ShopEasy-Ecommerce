@extends('layouts.app')

@section('title', 'Demo Online Payment - ShopEasy')

@section('content')
<style>
    .demo-payment-page {
        background: #f5f6f8;
        min-height: 75vh;
        padding: 45px 15px;
    }

    .payment-card {
        max-width: 760px;
        margin: auto;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(0,0,0,.06);
    }

    .payment-header {
        background: #202124;
        color: #fff;
        padding: 28px;
    }

    .payment-header h2 {
        font-weight: 800;
        margin-bottom: 8px;
    }

    .demo-warning {
        background: #fff7dc;
        color: #765700;
        border: 1px solid #f0d98b;
        border-radius: 10px;
        padding: 13px 15px;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .payment-body {
        padding: 28px;
    }

    .amount-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f8f8;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 22px;
    }

    .amount-value {
        font-size: 27px;
        font-weight: 800;
        color: #936f08;
    }

    .payment-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 12px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }

    .payment-option:has(input:checked) {
        border-color: #b58b12;
        background: #fffaf0;
    }

    .payment-option input {
        accent-color: #a17a08;
        width: 18px;
        height: 18px;
    }

    .payment-option strong {
        display: block;
        color: #222;
    }

    .payment-option small {
        color: #777;
    }

    .simulate-btn {
        width: 100%;
        border: 0;
        border-radius: 10px;
        padding: 14px;
        color: #fff;
        background: #202124;
        font-weight: 700;
        margin-top: 10px;
    }

    .simulate-btn:hover {
        background: #a17a08;
    }

    .cancel-link {
        display: block;
        text-align: center;
        margin-top: 18px;
        color: #555;
        text-decoration: none;
    }

    @media (max-width: 576px) {
        .payment-body, .payment-header {
            padding: 21px;
        }

        .amount-value {
            font-size: 22px;
        }
    }
</style>

<div class="demo-payment-page">
    <div class="payment-card">

        <div class="payment-header">
            <div class="small text-uppercase mb-2"
                 style="letter-spacing:1.5px;color:#e6c65b;">
                <i class="fa-solid fa-shield-halved me-1"></i>
                ShopEasy Checkout
            </div>

            <h2>Online Payment</h2>
            <p class="mb-0 text-white-50">
                Choose a demo payment method for your order.
            </p>
        </div>

        <div class="payment-body">

            <div class="demo-warning">
                <i class="fa-solid fa-circle-info me-1"></i>
                <strong>Demo simulation only.</strong>
                No real payment will be processed and no money will be deducted.
                Do not enter real card, bank or UPI details.
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    Please select a valid payment method and result.
                </div>
            @endif

            <div class="amount-box">
                <div>
                    <div class="text-muted small mb-1">Order Number</div>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="text-end">
                    <div class="text-muted small mb-1">Amount</div>
                    <div class="amount-value">
                        ₹{{ number_format((float) $order->total, 2) }}
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Select Payment Method</h5>

            <form method="POST"
                  action="{{ route('payment.demo.process', $order->id) }}">
                @csrf

                <label class="payment-option">
                    <input type="radio" name="method" value="upi"
                           {{ old('method', 'upi') === 'upi' ? 'checked' : '' }}>
                    <span>
                        <strong><i class="fa-solid fa-mobile-screen me-2"></i>UPI</strong>
                        <small>Demo UPI payment simulation</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="method" value="card"
                           {{ old('method') === 'card' ? 'checked' : '' }}>
                    <span>
                        <strong><i class="fa-regular fa-credit-card me-2"></i>Credit / Debit Card</strong>
                        <small>No card number or CVV required</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="method" value="netbanking"
                           {{ old('method') === 'netbanking' ? 'checked' : '' }}>
                    <span>
                        <strong><i class="fa-solid fa-building-columns me-2"></i>Net Banking</strong>
                        <small>Demo banking payment simulation</small>
                    </span>
                </label>

                <hr class="my-4">

                <h6 class="fw-bold mb-3">Simulate Payment Result</h6>

                <p class="small text-muted">
                    Choose the result to test both successful and failed payments.
                </p>

                <button type="submit" class="simulate-btn">
                    <i class="fa-solid fa-lock me-2"></i>
                    Simulate Payment
                </button>
            </form>

            <a href="{{ route('orders.show', $order->id) }}" class="cancel-link">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back to Order Details
            </a>

        </div>
    </div>
</div>
@endsection
