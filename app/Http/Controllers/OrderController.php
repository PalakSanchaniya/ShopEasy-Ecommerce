<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items', 'returnRequests'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($order)
    {
        // Logged-in customer nu potanu order j load thase.
        $order = Order::with([
            'items.product.reviews.user',
            'returnRequests',
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($order);

        // Aa order na products mate customer e aapela reviews.
        $productIds = $order->items
            ->pluck('product_id')
            ->filter()
            ->unique();

        $userReviews = ProductReview::where('user_id', Auth::id())
            ->whereIn('product_id', $productIds)
            ->get()
            ->keyBy('product_id');

        return view('orders.show', [
            'order' => $order,
            'userReviews' => $userReviews,
        ]);
    }

    public function cancel(Request $request, $orderId)
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($orderId);

        // Order place karyana 15 divas sudhi cancellation.
        if (now()->greaterThan(
            Carbon::parse($order->created_at)->addDays(15)
        )) {
            return back()->with(
                'error',
                'This order can no longer be cancelled because 15 days have passed.'
            );
        }

        $status = strtolower($order->status);

        if (in_array($status, [
            'cancelled',
            'delivered',
            'shipped',
            'returned',
        ])) {
            return back()->with(
                'error',
                'This order cannot be cancelled because its current status does not allow cancellation.'
            );
        }

        DB::transaction(function () use ($order) {
            $order->status = 'cancelled';

            if (
                strtolower($order->payment_method) === 'cod'
                && strtolower($order->payment_status) === 'pending'
            ) {
                $order->payment_status = 'cancelled';
            }

            $order->save();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Your order has been cancelled successfully.');
    }
}
