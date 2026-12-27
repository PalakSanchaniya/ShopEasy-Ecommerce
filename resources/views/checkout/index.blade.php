@extends('layouts.app')

@section('title', 'Checkout - ShopEasy')

@section('content')
@php
    $checkoutUser = auth()->user();
@endphp

<div class="checkout-page">

    <div class="checkout-heading">
        <span class="checkout-eyebrow">SHOP EASY • SECURE CHECKOUT</span>
        <h1>Complete Your Order</h1>
        <p>Almost there! Enter your delivery details to continue.</p>
    </div>

    @if ($errors->any())
        <div class="checkout-alert" role="alert">
            <strong>Please check the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="checkout-alert" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="checkout-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="checkout-layout">

        <form action="{{ route('checkout.place') }}"
              method="POST"
              class="checkout-form"
              id="checkoutForm">
            @csrf

            {{-- CONTACT INFORMATION --}}
            <section class="checkout-card">
                <div class="checkout-card-heading">
                    <span class="checkout-step">01</span>
                    <div>
                        <h2>Contact Information</h2>
                        <p>Where can we reach you?</p>
                    </div>
                </div>

                <div class="checkout-fields">

                    <div class="checkout-field">
                        <label for="customer_name">Full Name *</label>
                        <input
                            id="customer_name"
                            name="customer_name"
                            type="text"
                            value="{{ old('customer_name', $checkoutUser->name ?? '') }}"
                            minlength="2"
                            maxlength="100"
                            pattern="[A-Za-z][A-Za-z .'-]*"
                            title="Enter your name using English letters, spaces, apostrophes, dots or hyphens."
                            autocomplete="name"
                            required>
                    </div>

                    <div class="checkout-field">
                        <label for="customer_email">Email Address *</label>
                        <input
                            id="customer_email"
                            name="customer_email"
                            type="email"
                            value="{{ old('customer_email', $checkoutUser->email ?? '') }}"
                            maxlength="255"
                            autocomplete="email"
                            required>
                    </div>

                    <div class="checkout-field full-width">
                        <label for="customer_phone">Mobile Number *</label>
                        <input
                            id="customer_phone"
                            name="customer_phone"
                            type="tel"
                            value="{{ old('customer_phone', $checkoutUser->customer_phone ?? $checkoutUser->phone ?? '') }}"
                            inputmode="numeric"
                            minlength="10"
                            maxlength="10"
                            pattern="[6-9][0-9]{9}"
                            title="Enter a valid 10-digit Indian mobile number starting with 6, 7, 8 or 9."
                            placeholder="10-digit mobile number"
                            autocomplete="tel-national"
                            required>
                        <small>Enter a valid 10-digit Indian mobile number.</small>
                    </div>

                </div>
            </section>

            {{-- DELIVERY ADDRESS --}}
            <section class="checkout-card">
                <div class="checkout-card-heading">
                    <span class="checkout-step">02</span>
                    <div>
                        <h2>Delivery Address</h2>
                        <p>Where should we deliver your order?</p>
                    </div>
                </div>

                <div class="checkout-fields">

                    <div class="checkout-field full-width">
                        <label for="address_line">House / Street / Area *</label>
                        <textarea
                            id="address_line"
                            name="address_line"
                            rows="3"
                            minlength="5"
                            maxlength="500"
                            autocomplete="street-address"
                            required>{{ old('address_line', $checkoutUser->address_line ?? $checkoutUser->address ?? '') }}</textarea>
                    </div>

                    <div class="checkout-field">
                        <label for="city">City *</label>
                        <input
                            id="city"
                            name="city"
                            type="text"
                            value="{{ old('city', $checkoutUser->city ?? '') }}"
                            minlength="2"
                            maxlength="100"
                            pattern="[A-Za-z][A-Za-z .'-]*"
                            autocomplete="address-level2"
                            required>
                    </div>

                    <div class="checkout-field">
                        <label for="state">State *</label>
                        <input
                            id="state"
                            name="state"
                            type="text"
                            value="{{ old('state', $checkoutUser->state ?? '') }}"
                            minlength="2"
                            maxlength="100"
                            pattern="[A-Za-z][A-Za-z .'-]*"
                            autocomplete="address-level1"
                            required>
                    </div>

                    <div class="checkout-field">
                        <label for="postal_code">PIN Code *</label>
                        <input
                            id="postal_code"
                            name="postal_code"
                            type="text"
                            value="{{ old('postal_code', $checkoutUser->postal_code ?? '') }}"
                            inputmode="numeric"
                            minlength="6"
                            maxlength="6"
                            pattern="[1-9][0-9]{5}"
                            title="Enter a valid 6-digit Indian PIN code."
                            autocomplete="postal-code"
                            required>
                    </div>

                    <div class="checkout-field">
                        <label for="country">Country *</label>
                        <input
                            id="country"
                            name="country"
                            type="text"
                            value="{{ old('country', $checkoutUser->country ?? 'India') }}"
                            maxlength="100"
                            autocomplete="country-name"
                            required>
                    </div>

                    <div class="checkout-field full-width">
                        <label for="notes">Delivery Instructions (Optional)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            maxlength="500"
                            placeholder="Any special delivery instructions?">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </section>

            {{-- PAYMENT METHOD --}}
            <section class="checkout-card">
                <div class="checkout-card-heading">
                    <span class="checkout-step">03</span>
                    <div>
                        <h2>Payment Method</h2>
                        <p>Choose how you would like to pay.</p>
                    </div>
                </div>

                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="cod"
                        {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                        required>
                    <span>
                        <strong>Cash on Delivery</strong>
                        <small>Pay when your order arrives.</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="online"
                        {{ old('payment_method') === 'online' ? 'checked' : '' }}>
                    <span>
                        <strong>Online Payment</strong>
                        <small>UPI, Card or Net Banking — demo simulation only, no real money charged.</small>
                    </span>
                </label>

<p class="payment-warning" id="onlinePaymentWarning" hidden>
    Demo payment only — no real money will be charged.
</p>

            </section>

            <button class="checkout-submit" type="submit" id="checkoutSubmit">
                <span>Place Order</span>
                <span>→</span>
            </button>

            <p class="checkout-secure-note">
                🔒 Check your delivery details before placing your order.
            </p>

        </form>

        {{-- ORDER SUMMARY --}}
        <aside class="checkout-summary">
            <div class="summary-heading">
                <div>
                    <h2>Order Summary</h2>
                    <p>{{ $cartItems->sum('quantity') }} items in your cart</p>
                </div>
                <span class="summary-bag">🛍️</span>
            </div>

            <div class="summary-products">
                @foreach ($cartItems as $item)
                    <div class="summary-product">

                        <div class="summary-product-image">
                            @if ($item->product && $item->product->image)
                                <img
                                    src="{{ asset('images/products/' . basename($item->product->image)) }}"
                                    alt="{{ $item->product->name }}">
                            @else
                                <span>📦</span>
                            @endif

                            <span class="summary-quantity">
                                {{ $item->quantity }}
                            </span>
                        </div>

                        <div class="summary-product-info">
                            <h3>{{ $item->product->name ?? 'Product unavailable' }}</h3>
                            <p>Qty: {{ $item->quantity }}</p>
                        </div>

                        <strong>
                            ₹{{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}
                        </strong>

                    </div>
                @endforeach
            </div>

            <div class="summary-totals">
                <div>
                    <span>Subtotal</span>
                    <strong>₹{{ number_format($subtotal, 2) }}</strong>
                </div>

                <div>
                    <span>Delivery</span>
                    <strong>
                        {{ $deliveryFee > 0 ? '₹' . number_format($deliveryFee, 2) : 'FREE' }}
                    </strong>
                </div>

                <div class="summary-grand-total">
                    <span>Total</span>
                    <strong>₹{{ number_format($total, 2) }}</strong>
                </div>
            </div>

            <div class="summary-benefit">
                <span>✓</span>
                <p>Review your details before placing your order.</p>
            </div>
        </aside>

    </div>
</div>

<style>
.checkout-page {
    max-width: 1180px;
    margin: 0 auto;
    padding: 48px 22px 70px;
    color: #172033;
}
.checkout-heading { margin-bottom: 32px; }
.checkout-eyebrow {
    color: #4169e1;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}
.checkout-heading h1 {
    margin: 10px 0;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    letter-spacing: -1.2px;
}
.checkout-heading p,
.checkout-card-heading p,
.summary-heading p {
    margin: 0;
    color: #788397;
    font-size: 14px;
}
.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(300px, .9fr);
    gap: 25px;
    align-items: start;
}
.checkout-form { display: grid; gap: 20px; }
.checkout-card,
.checkout-summary {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 18px;
    padding: 26px;
    box-shadow: 0 8px 28px rgba(20, 35, 70, .045);
}
.checkout-card-heading {
    display: flex;
    gap: 14px;
    align-items: center;
    margin-bottom: 25px;
}
.checkout-step {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #eef2ff;
    color: #4169e1;
    font-weight: 800;
}
.checkout-card-heading h2,
.summary-heading h2 {
    margin: 0 0 5px;
    font-size: 18px;
    font-weight: 750;
}
.checkout-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}
.checkout-field { min-width: 0; }
.checkout-field.full-width { grid-column: 1 / -1; }
.checkout-field label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 700;
}
.checkout-field input,
.checkout-field textarea {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid #dfe5ee;
    border-radius: 10px;
    background: #fbfcfe;
    color: #172033;
    font: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.checkout-field input:focus,
.checkout-field textarea:focus {
    border-color: #6485f3;
    box-shadow: 0 0 0 3px rgba(65, 105, 225, .10);
    background: #fff;
}
.checkout-field input:invalid:not(:placeholder-shown),
.checkout-field textarea:invalid:not(:placeholder-shown) {
    border-color: #dc2626;
}
.checkout-field small {
    display: block;
    margin-top: 6px;
    color: #788397;
    font-size: 12px;
}
.payment-option {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    margin-top: 12px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    cursor: pointer;
    transition: border-color .2s, background .2s;
}
.payment-option:has(input:checked) {
    border-color: #2563eb;
    background: #eff6ff;
}
.payment-option input {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    accent-color: #2563eb;
}
.payment-option span {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.payment-option small {
    color: #64748b;
    line-height: 1.5;
}
.payment-warning {
    margin: 14px 0 0;
    padding: 12px;
    border-radius: 9px;
    background: #fff5f5;
    color: #a52828;
    font-size: 13px;
}
.checkout-submit {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 16px 20px;
    border: 0;
    border-radius: 12px;
    background: #3158d8;
    color: white;
    font: inherit;
    font-weight: 750;
    cursor: pointer;
    transition: background .2s, transform .2s;
}
.checkout-submit:hover {
    background: #2447bd;
    transform: translateY(-1px);
}
.checkout-submit:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}
.checkout-secure-note {
    margin: -8px 0 0;
    text-align: center;
    color: #788397;
    font-size: 12px;
}
.checkout-summary { position: sticky; top: 90px; }
.summary-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 22px;
    border-bottom: 1px solid #edf0f5;
}
.summary-bag {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border-radius: 13px;
    background: #f0f3ff;
    font-size: 21px;
}
.summary-products { padding: 8px 0; }
.summary-product {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
}
.summary-product-image {
    position: relative;
    flex-shrink: 0;
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    border: 1px solid #edf0f5;
    border-radius: 11px;
    background: #fff;
}
.summary-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 5px;
}
.summary-quantity {
    position: absolute;
    top: -7px;
    right: -7px;
    min-width: 21px;
    height: 21px;
    padding: 0 5px;
    display: grid;
    place-items: center;
    border-radius: 20px;
    background: #25324a;
    color: white;
    font-size: 11px;
    font-weight: 700;
}
.summary-product-info { flex: 1; min-width: 0; }
.summary-product-info h3 {
    margin: 0 0 5px;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}
.summary-product-info p {
    margin: 0;
    color: #788397;
    font-size: 12px;
}
.summary-product > strong {
    font-size: 13px;
    white-space: nowrap;
}
.summary-totals {
    padding-top: 18px;
    border-top: 1px solid #edf0f5;
}
.summary-totals > div {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 15px;
    font-size: 14px;
}
.summary-totals > div > span { color: #788397; }
.summary-grand-total {
    padding-top: 17px;
    border-top: 1px dashed #dfe5ee;
    font-size: 17px !important;
}
.summary-grand-total > span {
    color: #172033 !important;
    font-weight: 750;
}
.summary-grand-total strong {
    color: #3158d8;
    font-size: 22px;
}
.summary-benefit {
    display: flex;
    gap: 10px;
    margin-top: 12px;
    padding: 13px;
    border-radius: 10px;
    background: #f3f7ff;
    color: #4262b5;
    font-size: 12px;
}
.summary-benefit p { margin: 0; line-height: 1.5; }
.checkout-alert,
.checkout-success {
    margin-bottom: 22px;
    padding: 16px 20px;
    border-radius: 12px;
}
.checkout-alert {
    border: 1px solid #f2c8c8;
    background: #fff5f5;
    color: #a52828;
}
.checkout-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}
.checkout-alert ul { margin-bottom: 0; padding-left: 20px; }

@media (max-width: 800px) {
    .checkout-layout { grid-template-columns: 1fr; }
    .checkout-summary { position: static; grid-row: 1; }
}
@media (max-width: 520px) {
    .checkout-page { padding: 30px 14px 45px; }
    .checkout-card,
    .checkout-summary { padding: 19px; border-radius: 15px; }
    .checkout-fields { grid-template-columns: 1fr; }
    .checkout-field.full-width { grid-column: auto; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('checkoutForm');
    const onlineRadio = document.querySelector('input[name="payment_method"][value="online"]');
    const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
    const warning = document.getElementById('onlinePaymentWarning');
    const submitButton = document.getElementById('checkoutSubmit');

    // Restrict mobile number to digits only.
    const phone = document.getElementById('customer_phone');
    phone.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    // Restrict PIN code to digits only.
    const pin = document.getElementById('postal_code');
    pin.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });

    // Online payment is unavailable until a gateway is configured.
    function checkPaymentMethod() {
        const onlineSelected = onlineRadio.checked;
        warning.hidden = !onlineSelected;
        submitButton.disabled = onlineSelected;
    }

    onlineRadio.addEventListener('change', checkPaymentMethod);
    codRadio.addEventListener('change', checkPaymentMethod);
    checkPaymentMethod();

// Demo online payment is available.
function checkPaymentMethod() {
    const onlineSelected = onlineRadio.checked;

    warning.hidden = true;
    submitButton.disabled = false;

    submitButton.querySelector('span:first-child').textContent =
        onlineSelected ? 'Continue to Demo Payment' : 'Place Order';
}

onlineRadio.addEventListener('change', checkPaymentMethod);
codRadio.addEventListener('change', checkPaymentMethod);
checkPaymentMethod();

// Validate the form and prevent duplicate submissions.
form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
        return;
    }

    submitButton.disabled = true;
    submitButton.querySelector('span:first-child').textContent =
        onlineRadio.checked ? 'Opening Demo Payment...' : 'Placing Order...';
});
});
</script>
@endsection
