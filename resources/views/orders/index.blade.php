@extends('layouts.app')
@section('title', 'My Orders - ShopEasy')
@section('content')

<div class="my-orders-page">
<div class="orders-heading">

        <div>

            <span class="eyebrow">YOUR ACCOUNT</span>

            <h1>My Orders</h1>

            <p>View your purchases, order details and bills in one place.</p>

        </div>



        <a href="{{ route('products.index') }}" class="continue-shopping">

            <span>＋</span> Continue Shopping

        </a>

    </div>



    @if(session('success'))

        <div class="orders-alert success-alert">✓ {{ session('success') }}</div>

    @endif



    @if(session('error'))

        <div class="orders-alert error-alert">{{ session('error') }}</div>

    @endif



    @if($orders->count())

        <div class="orders-list">

            @foreach($orders as $order)

                @php

                    $orderStatus = strtolower(trim((string) ($order->status ?? '')));

                    $paymentStatus = strtolower($order->payment_status ?? 'pending');

                    $paymentMethod = strtolower($order->payment_method ?? '');

                    $isCancelled = $orderStatus === 'cancelled';

                    $isDelivered = $orderStatus === 'delivered';



                    $displayPaymentStatus = $isCancelled && $paymentStatus === 'pending'

                        ? 'cancelled'

                        : $paymentStatus;

                @endphp



                <article class="order-card">



                    <div class="order-card-top">

                        <div class="order-heading-info">

                            <span class="label">ORDER NUMBER</span>

                            <h2>{{ $order->order_number }}</h2>



                            <span class="order-date">

                                <span>🗓</span>

                                Placed on {{ $order->created_at->format('d M Y, h:i A') }}

                            </span>

                        </div>



                        <span class="status status-{{ \Illuminate\Support\Str::slug($orderStatus) }}">

                            {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}

                        </span>

                    </div>



                    <div class="ordered-products">

                        <div class="section-heading">

                            <h3>📦 Items Ordered</h3>

                            <span>

                                {{ $order->items->sum('quantity') }}

                                {{ $order->items->sum('quantity') == 1 ? 'item' : 'items' }}

                            </span>

                        </div>



                        @forelse($order->items as $item)

                            @php

                                $itemReturnRequests = $order->returnRequests

                                    ->where('order_item_id', $item->id);



                                $activeReturn = $itemReturnRequests->first(function ($return) {

                                    return in_array(strtolower($return->status), ['requested', 'approved']);

                                });



                                $previousReturn = $itemReturnRequests->sortByDesc('created_at')->first();



                                $existingReview = null;
                                $canReview = strtolower(trim((string) ($order->status ?? ''))) === 'delivered'
                                    && !empty($item->product_id);

                                if ($canReview) {
                                    $existingReview = \App\Models\ProductReview::where('product_id', $item->product_id)
                                        ->where('user_id', auth()->id())
                                        ->first();
                                }

                            @endphp



                            <div class="ordered-product">

                                <div class="product-image-box">

                                    @if($item->product_image)

                                        <img

                                            src="{{ \Illuminate\Support\Str::startsWith($item->product_image, ['http://', 'https://']) ? $item->product_image : asset('images/' . ltrim($item->product_image, '/')) }}"

                                            alt="{{ $item->product_name }}"

                                            loading="lazy"

                                        >

                                    @else

                                        <div class="product-placeholder">📦</div>

                                    @endif

                                </div>



                                <div class="ordered-product-info">

                                    <strong>{{ $item->product_name }}</strong>



                                    @if($item->brand)

                                        <span class="product-brand">Brand: {{ $item->brand }}</span>

                                    @endif



                                    <span>Quantity: {{ $item->quantity }}</span>

                                    <span>₹{{ number_format((float) $item->unit_price, 2) }} per item</span>

                                </div>



                                <div class="ordered-product-total">

                                    <span>Item Total</span>

                                    <strong>₹{{ number_format((float) $item->line_total, 2) }}</strong>

                                </div>

                            </div>



                            {{-- PRODUCT REVIEW --}}
                            <div class="review-section">
                                @if(empty($item->product_id))
                                    <div class="review-status review-unavailable">
                                        <strong>Product review unavailable</strong>
                                        <p>This order item is not linked to a product record, so a review cannot be attached.</p>
                                    </div>
                                @elseif(!$isDelivered)
                                    <div class="review-status review-pending">
                                        <strong>⭐ Review available after delivery</strong>
                                        <p>Current order status: {{ ucfirst($orderStatus ?: 'unknown') }}. Once this order is marked Delivered, you can rate {{ $item->product_name }} here.</p>
                                    </div>
                                @elseif($existingReview)
                                    <div class="review-status">
                                        <strong>✓ You reviewed this product</strong>
                                        <div class="review-stars">
                                            @for($star = 1; $star <= 5; $star++)
                                                <span class="{{ $star <= $existingReview->rating ? 'star-filled' : 'star-empty' }}">★</span>
                                            @endfor
                                        </div>
                                        @if($existingReview->review)
                                            <p>{{ $existingReview->review }}</p>
                                        @endif
                                    </div>
                                @else
                                    <details class="review-details" open>
                                        <summary class="review-summary">⭐ Write a Product Review</summary>
                                        <div class="review-form-panel">
                                            <h4>Review {{ $item->product_name }}</h4>
                                            <p>Your order has been delivered. Share your experience with this product.</p>
                                            @if($errors->any())
                                                <div class="orders-alert error-alert">Please check your rating and review, then try again.</div>
                                            @endif
                                            <form method="POST" action="{{ route('reviews.store', $item->product_id) }}">
                                                @csrf
                                                <div class="review-form-group">
                                                    <label for="rating-{{ $item->id }}">Your Rating</label>
                                                    <select id="rating-{{ $item->id }}" name="rating" required>
                                                        <option value="">Select rating</option>
                                                        <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>★★★★★ - Excellent</option>
                                                        <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>★★★★☆ - Very Good</option>
                                                        <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>★★★☆☆ - Good</option>
                                                        <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>★★☆☆☆ - Fair</option>
                                                        <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>★☆☆☆☆ - Poor</option>
                                                    </select>
                                                </div>
                                                <div class="review-form-group">
                                                    <label for="review-{{ $item->id }}">Your Review <span>(Optional)</span></label>
                                                    <textarea id="review-{{ $item->id }}" name="review" rows="3" maxlength="1000" placeholder="Share your experience with this product...">{{ old('review') }}</textarea>
                                                </div>
                                                <button type="submit" class="submit-review-btn">Submit Review →</button>
                                            </form>
                                        </div>
                                    </details>
                                @endif
                            </div>

                            {{-- RETURN STATUS AND REQUEST --}}

                            @if($isCancelled)

                                <div class="return-status-box cancelled-order-notice">

                                    <div class="return-status-icon">✕</div>

                                    <div>

                                        <strong>Order Cancelled</strong>

                                        <p>This order has been cancelled. No return request is needed.</p>

                                    </div>

                                </div>



                            @elseif($activeReturn)

                                <div class="return-status-box">

                                    <div class="return-status-icon">↩</div>

                                    <div>

                                        <strong>Return Request Submitted</strong>

                                        <p>

                                            Status:

                                            <span class="return-status-label">{{ ucfirst($activeReturn->status) }}</span>

                                        </p>

                                    </div>

                                </div>



                            @elseif($orderStatus !== 'returned')

                                <details class="return-request-details">

                                    <summary class="return-summary">

                                        <span>↩</span> Request Return

                                    </summary>



                                    <div class="return-form-panel">

                                        <h4>Return this product</h4>

                                        <p>Select the reason for your return and submit your request.</p>



                                        <form method="POST" action="{{ route('returns.store', $order->id) }}">

                                            @csrf



                                            <input type="hidden" name="order_item_id" value="{{ $item->id }}">



                                            <div class="return-form-group">

                                                <label for="reason-{{ $item->id }}">Reason for return</label>

                                                <select id="reason-{{ $item->id }}" name="reason" required>

                                                    <option value="">Choose a reason</option>

                                                    <option value="Damaged product">Damaged product</option>

                                                    <option value="Wrong product received">Wrong product received</option>

                                                    <option value="Product not as described">Product not as described</option>

                                                    <option value="Quality issue">Quality issue</option>

                                                    <option value="Other">Other</option>

                                                </select>

                                            </div>



                                            <div class="return-form-group">

                                                <label for="details-{{ $item->id }}">

                                                    Additional details <span>(Optional)</span>

                                                </label>

                                                <textarea

                                                    id="details-{{ $item->id }}"

                                                    name="details"

                                                    rows="3"

                                                    maxlength="1000"

                                                    placeholder="Explain the reason for your return..."

                                                ></textarea>

                                            </div>



                                            <button type="submit" class="submit-return-btn">

                                                Submit Return Request →

                                            </button>

                                        </form>

                                    </div>

                                </details>



                                @if($previousReturn && strtolower($previousReturn->status) === 'rejected')

                                    <p class="previous-return-note">

                                        Your previous return request was rejected. You may submit a new request.

                                    </p>

                                @endif

                            @endif



                        @empty

                            <p class="no-items">Product details are not available for this order.</p>

                        @endforelse

                    </div>



                    <div class="order-information">

                        <div class="order-detail">

                            <span class="label">SUBTOTAL</span>

                            <strong>₹{{ number_format((float) $order->subtotal, 2) }}</strong>

                        </div>



                        <div class="order-detail">

                            <span class="label">DELIVERY FEE</span>

                            <strong>

                                @if((float) $order->delivery_fee == 0)

                                    FREE

                                @else

                                    ₹{{ number_format((float) $order->delivery_fee, 2) }}

                                @endif

                            </strong>

                        </div>



                        <div class="order-detail total-detail">

                            <span class="label">TOTAL AMOUNT</span>

                            <strong>₹{{ number_format((float) $order->total, 2) }}</strong>

                        </div>



                        <div class="order-detail">

                            <span class="label">PAYMENT METHOD</span>

                            <strong>

                                @if($paymentMethod === 'cod')

                                    💵 Cash on Delivery

                                @else

                                    {{ ucfirst($order->payment_method ?? 'Not specified') }}

                                @endif

                            </strong>

                        </div>



                        <div class="order-detail">

                            <span class="label">PAYMENT STATUS</span>

                            <span class="payment-badge payment-{{ \Illuminate\Support\Str::slug($displayPaymentStatus) }}">

                                {{ ucfirst(str_replace('_', ' ', $displayPaymentStatus)) }}

                            </span>

                        </div>

                    </div>



                    <div class="delivery-information">

                        <div class="delivery-icon">📍</div>



                        <div class="delivery-address">

                            <h3>Delivery Address</h3>

                            <strong>{{ $order->customer_name }}</strong>

                            <p>{{ $order->address_line }}</p>

                            <p>{{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}</p>

                            <p>{{ $order->country }}</p>

                            <p><span>☎</span> {{ $order->customer_phone }}</p>

                        </div>

                    </div>



                    <div class="order-card-actions">

                        @if(!$isCancelled && $paymentMethod === 'cod' && $paymentStatus === 'pending')

                            <div class="cod-notice">

                                💵 Please pay when your order is delivered.

                            </div>

                        @endif



                        @if(

                            $order->created_at &&

                            now()->lessThanOrEqualTo($order->created_at->copy()->addDays(15)) &&

                            !in_array($orderStatus, ['cancelled', 'delivered', 'shipped', 'returned'])

                        )

                            <form

                                method="POST"

                                action="{{ route('orders.cancel', $order->id) }}"

                                onsubmit="return confirm('Are you sure you want to cancel this order?');"

                            >

                                @csrf

                                <button type="submit" class="cancel-order-btn">

                                    ✕ Cancel Order

                                </button>

                            </form>

                        @endif



                        <a href="{{ route('orders.show', $order->id) }}" class="view-bill">

                            🧾 View Bill <span>→</span>

                        </a>

                    </div>



                </article>

            @endforeach

        </div>



        <div class="pagination">

            {{ $orders->links() }}

        </div>



    @else

        <div class="empty-orders">

            <div class="empty-icon">📦</div>

            <h2>No orders yet</h2>

            <p>

                You haven't placed any orders yet.

                Explore our products and find something you love.

            </p>

            <a href="{{ route('products.index') }}" class="continue-shopping">

                Explore Products →

            </a>

        </div>

    @endif

</div>



<style>

.my-orders-page{max-width:1120px;margin:42px auto;padding:0 20px 55px;color:#172033}

.orders-heading{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:30px}

.eyebrow,.label{color:#64748b;font-size:11px;font-weight:750;letter-spacing:1px}

.orders-heading h1{margin:8px 0;font-size:clamp(28px,4vw,36px);font-weight:800;letter-spacing:-1px}

.orders-heading p{color:#64748b;margin:0;font-size:14px}

.continue-shopping,.view-bill{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 17px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;font-size:13px;font-weight:700;white-space:nowrap;transition:background .2s,transform .2s}

.continue-shopping:hover{background:#1d4ed8;color:#fff;transform:translateY(-1px)}

.orders-alert{padding:14px 17px;margin-bottom:20px;border-radius:10px;font-size:14px}

.success-alert{background:#dcfce7;color:#166534}

.error-alert{background:#fee2e2;color:#991b1b}

.order-card{padding:24px;margin-bottom:20px;border:1px solid #e5eaf2;border-radius:17px;background:#fff;box-shadow:0 5px 22px rgba(15,23,42,.045)}

.order-card-top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;padding-bottom:21px;border-bottom:1px solid #edf0f5}

.order-heading-info h2{margin:7px 0;font-size:18px;font-weight:800;overflow-wrap:anywhere}

.order-date{display:inline-flex;align-items:center;gap:6px;color:#64748b;font-size:12px}

.status{display:inline-block;padding:7px 12px;border-radius:30px;background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:750;white-space:nowrap}

.status-pending{background:#fef3c7;color:#92400e}

.status-placed{background:#dbeafe;color:#1d4ed8}

.status-processing{background:#ede9fe;color:#6d28d9}

.status-shipped{background:#e0f2fe;color:#075985}

.status-delivered{background:#dcfce7;color:#166534}

.status-cancelled,.status-returned{background:#fee2e2;color:#991b1b}

.ordered-products{padding:21px 0;border-bottom:1px solid #edf0f5}

.section-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}

.section-heading h3,.delivery-address h3{margin:0;font-size:15px;font-weight:800}

.section-heading>span{color:#64748b;font-size:12px}

.ordered-product{display:flex;align-items:center;gap:15px;padding:13px 0}

.ordered-product+.ordered-product{border-top:1px solid #f0f2f6}

.product-image-box,.product-placeholder{width:76px;height:76px;flex-shrink:0;display:grid;place-items:center;border:1px solid #e7ebf2;border-radius:12px;background:#f8fafc;overflow:hidden}

.product-image-box img{width:100%;height:100%;object-fit:contain;padding:5px}

.product-placeholder{font-size:28px}

.ordered-product-info{display:flex;flex:1;min-width:0;flex-direction:column;gap:5px}

.ordered-product-info>strong{color:#172033;font-size:14px;font-weight:750;overflow-wrap:anywhere}

.ordered-product-info span{color:#64748b;font-size:12px}

.ordered-product-info .product-brand{color:#475569}

.ordered-product-total{display:flex;flex-direction:column;align-items:flex-end;gap:5px;text-align:right}

.ordered-product-total span{color:#64748b;font-size:11px}

.ordered-product-total strong{font-size:14px;white-space:nowrap}

.no-items{color:#64748b;font-size:13px}



/\* Review section \*/

.review-section{margin:0 0 16px 91px}

.review-details{margin:0}

.review-summary{display:inline-flex;align-items:center;gap:8px;padding:10px 13px;border:1px solid #bfdbfe;border-radius:9px;color:#1d4ed8;background:#eff6ff;font-size:12px;font-weight:750;cursor:pointer;list-style:none}

.review-summary::-webkit-details-marker{display:none}

.review-summary:hover{background:#dbeafe}

.review-form-panel{max-width:510px;margin-top:12px;padding:18px;border:1px solid #dbeafe;border-radius:12px;background:#f8fbff}

.review-form-panel h4{margin:0 0 6px;font-size:15px;font-weight:800}

.review-form-panel>p{margin:0 0 16px;color:#64748b;font-size:12px;line-height:1.6}

.review-form-group{display:flex;flex-direction:column;gap:7px;margin-bottom:14px}

.review-form-group label{color:#334155;font-size:12px;font-weight:750}

.review-form-group label span{color:#64748b;font-weight:400}

.review-form-group select,.review-form-group textarea{width:100%;padding:10px 11px;border:1px solid #cbd5e1;border-radius:8px;outline:none;background:#fff;color:#172033;font:inherit;font-size:13px}

.review-form-group select:focus,.review-form-group textarea:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}

.review-form-group textarea{resize:vertical}

.submit-review-btn{padding:11px 15px;border:none;border-radius:9px;background:#2563eb;color:#fff;font-size:12px;font-weight:750;cursor:pointer}

.submit-review-btn:hover{background:#1d4ed8}

.review-status{padding:13px 15px;border:1px solid #bbf7d0;border-radius:10px;background:#f0fdf4}
.review-pending{border-color:#bfdbfe;background:#eff6ff}
.review-pending>strong{color:#1d4ed8}
.review-unavailable{border-color:#e2e8f0;background:#f8fafc}
.review-unavailable>strong{color:#475569}

.review-status>strong{color:#166534;font-size:13px}

.review-status p{margin:7px 0 0;color:#475569;font-size:13px;white-space:pre-wrap}

.review-stars{margin-top:6px;letter-spacing:2px;font-size:18px}

.star-filled{color:#f59e0b}

.star-empty{color:#cbd5e1}



/\* Return section \*/

.return-request-details{margin:0 0 14px 91px}

.return-summary{display:inline-flex;align-items:center;gap:8px;padding:9px 13px;border:1px solid #cbd5e1;border-radius:9px;color:#334155;background:#f8fafc;font-size:12px;font-weight:750;cursor:pointer;list-style:none}

.return-summary::-webkit-details-marker{display:none}

.return-summary:hover{background:#eff6ff;border-color:#93c5fd}

.return-form-panel{max-width:510px;margin-top:12px;padding:18px;border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc}

.return-form-panel h4{margin:0 0 6px;font-size:15px;font-weight:800}

.return-form-panel>p{margin:0 0 16px;color:#64748b;font-size:12px;line-height:1.6}

.return-form-group{display:flex;flex-direction:column;gap:7px;margin-bottom:14px}

.return-form-group label{color:#334155;font-size:12px;font-weight:750}

.return-form-group label span{color:#64748b;font-weight:400}

.return-form-group select,.return-form-group textarea{width:100%;padding:10px 11px;border:1px solid #cbd5e1;border-radius:8px;outline:none;background:#fff;color:#172033;font:inherit;font-size:13px}

.return-form-group select:focus,.return-form-group textarea:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}

.return-form-group textarea{resize:vertical}

.submit-return-btn{padding:11px 15px;border:none;border-radius:9px;background:#172033;color:#fff;font-size:12px;font-weight:750;cursor:pointer}

.submit-return-btn:hover{background:#334155}

.return-status-box{display:flex;align-items:center;gap:11px;margin:0 0 14px 91px;padding:12px 14px;border:1px solid #bfdbfe;border-radius:10px;background:#eff6ff}

.return-status-icon{display:grid;place-items:center;width:32px;height:32px;flex-shrink:0;border-radius:8px;background:#dbeafe;color:#1d4ed8;font-size:18px}

.return-status-box strong{color:#1e3a8a;font-size:12px}

.return-status-box p{margin:4px 0 0;color:#475569;font-size:12px}

.return-status-label{font-weight:800;text-transform:capitalize}

.cancelled-order-notice{border-color:#fecaca;background:#fff1f2}

.cancelled-order-notice .return-status-icon{background:#fee2e2;color:#b91c1c}

.cancelled-order-notice strong{color:#991b1b}

.previous-return-note{margin:0 0 14px 91px;color:#991b1b;font-size:12px}

.order-information{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px 18px;padding:22px 0;border-bottom:1px solid #edf0f5}

.order-detail{display:flex;min-width:0;flex-direction:column;align-items:flex-start;gap:8px}

.order-detail strong{font-size:13px;font-weight:750;overflow-wrap:anywhere}

.total-detail strong{color:#1d4ed8;font-size:18px}

.payment-badge{display:inline-block;padding:5px 9px;border-radius:7px;font-size:12px;font-weight:750}

.payment-pending{background:#fef3c7;color:#92400e}

.payment-paid,.payment-completed{background:#dcfce7;color:#166534}

.payment-failed,.payment-cancelled{background:#fee2e2;color:#991b1b}

.delivery-information{display:flex;align-items:flex-start;gap:13px;padding:21px 0}

.delivery-icon{display:grid;place-items:center;width:38px;height:38px;flex-shrink:0;border-radius:10px;background:#eff6ff;font-size:18px}

.delivery-address h3{margin-bottom:9px}

.delivery-address strong{font-size:13px}

.delivery-address p{margin:4px 0;color:#64748b;font-size:12px;line-height:1.6;overflow-wrap:anywhere}

.order-card-actions{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;padding-top:17px;border-top:1px solid #edf0f5}

.cod-notice{color:#92400e;background:#fff7ed;border-radius:9px;padding:10px 12px;font-size:12px}

.view-bill{margin-left:auto;background:#eff6ff;color:#1d4ed8}

.view-bill:hover{background:#dbeafe;color:#1d4ed8}

.cancel-order-btn{display:inline-flex;align-items:center;justify-content:center;padding:11px 15px;border:1px solid #fecaca;border-radius:9px;background:#fff1f2;color:#be123c;font-size:12px;font-weight:750;cursor:pointer;font-family:inherit}

.cancel-order-btn:hover{background:#ffe4e6}

.order-card-actions form{display:inline-flex;margin:0}

.empty-orders{text-align:center;padding:65px 20px;border:1px dashed #cbd5e1;border-radius:18px;background:#f8fafc}

.empty-icon{font-size:45px;margin-bottom:12px}

.empty-orders h2{margin:0 0 8px;font-size:22px}

.empty-orders p{max-width:430px;margin:0 auto 22px;color:#64748b;font-size:14px;line-height:1.7}

.pagination{margin-top:25px}



@media(max-width:760px){

    .orders-heading{align-items:flex-start;flex-direction:column}

    .order-information{grid-template-columns:repeat(2,minmax(0,1fr))}

    .return-request-details,.return-status-box,.previous-return-note,.review-section{margin-left:0}

}



@media(max-width:460px){

    .my-orders-page{margin-top:28px;padding:0 13px 35px}

    .order-card{padding:17px;border-radius:13px}

    .order-card-top{flex-direction:column}

    .ordered-product{align-items:flex-start;gap:10px}

    .product-image-box,.product-placeholder{width:60px;height:60px}

    .ordered-product-total strong{font-size:12px}

    .order-information{gap:18px 12px}

    .order-detail strong{font-size:12px}

    .total-detail strong{font-size:16px}

    .order-card-actions{align-items:stretch;flex-direction:column}

    .order-card-actions form,.cancel-order-btn,.view-bill{width:100%}

    .view-bill{margin-left:0}

    .return-form-panel,.review-form-panel{padding:14px}

    .submit-return-btn,.submit-review-btn{width:100%}

}

</style>

@endsection