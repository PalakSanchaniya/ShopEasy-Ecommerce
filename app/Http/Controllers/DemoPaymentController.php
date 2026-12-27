<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DemoPaymentController extends Controller
{
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'This order is already marked as paid.');
        }

        return view('payment.demo', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'This order is already marked as paid.');
        }

        $validated = $request->validate([
            'method' => ['required', Rule::in(['upi', 'card', 'netbanking'])],
            'result' => ['required', Rule::in(['success', 'failed'])],
        ]);

        $order->payment_method = 'online';
        $order->payment_status = $validated['result'] === 'success'
            ? 'paid'
            : 'failed';

        if ($validated['result'] === 'success') {
            $order->status = 'placed';
        } else {
            $order->status = 'payment_failed';
        }

        $order->save();

        return redirect()
            ->route('payment.demo.result', $order->id)
            ->with('demo_method', $validated['method']);
    }

    public function result(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payment.result', compact('order'));
    }
}
