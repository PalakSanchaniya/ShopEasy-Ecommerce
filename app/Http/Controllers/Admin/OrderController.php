<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'placed',
                    'processing',
                    'confirmed',
                    'shipped',
                    'delivered',
                    'completed',
                    'cancelled',
                    'payment_failed',
                ]),
            ],
        ]);

        // Do not mark an unpaid online order as shipped or delivered.
        if (
            $order->payment_method === 'online' &&
            $order->payment_status !== 'paid' &&
            in_array($validated['status'], [
                'shipped',
                'delivered',
                'completed',
            ], true)
        ) {
            return redirect()
                ->route('admin.orders.index')
                ->with(
                    'error',
                    'An online order must be paid before it can be shipped or completed.'
                );
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully!');
    }
}
