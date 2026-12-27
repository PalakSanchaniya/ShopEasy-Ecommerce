<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnRequestController extends Controller
{
    public function store(Request $request, $orderId)
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $item = OrderItem::where('id', $validated['order_item_id'])
            ->where('order_id', $order->id)
            ->firstOrFail();

        if (in_array(strtolower($order->status), ['cancelled', 'returned'])) {
            return back()->with('error', 'This order is not eligible for a return request.');
        }

        $alreadyRequested = ReturnRequest::where('user_id', Auth::id())
            ->where('order_id', $order->id)
            ->where('order_item_id', $item->id)
            ->whereIn('status', ['requested', 'approved'])
            ->exists();

        if ($alreadyRequested) {
            return back()->with('error', 'A return request already exists for this item.');
        }

        ReturnRequest::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'requested',
        ]);

        return back()->with('success', 'Your return request has been submitted successfully.');
    }
}