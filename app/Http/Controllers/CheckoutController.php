<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get()
            ->filter(fn ($item) =>
                $item->product &&
                $item->product->status &&
                $item->quantity > 0 &&
                $item->product->stock >= $item->quantity
            )
            ->values();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty or a product is unavailable.');
        }

        $subtotal = $cartItems->sum(
            fn ($item) => (float) $item->product->price * $item->quantity
        );

        $deliveryFee = 0;
        $total = $subtotal + $deliveryFee;

        return view('checkout.index', compact(
            'cartItems',
            'subtotal',
            'deliveryFee',
            'total'
        ));
    }

    public function place(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\pM][\pL\pM\s.\'-]*$/u',
            ],

            'customer_email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'customer_phone' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
            ],

            'address_line' => [
                'required',
                'string',
                'min:5',
                'max:500',
            ],

            'city' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\pM][\pL\pM\s.\'-]*$/u',
            ],

            'state' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\pM][\pL\pM\s.\'-]*$/u',
            ],

            'postal_code' => [
                'required',
                'regex:/^[1-9][0-9]{5}$/',
            ],

            'country' => [
                'required',
                'string',
                'max:100',
                Rule::in(['India']),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:500',
            ],

            'payment_method' => [
                'required',
                Rule::in(['cod', 'online']),
            ],
        ], [
            'customer_name.regex' => 'Enter a valid name.',
            'customer_email.email' => 'Enter a valid email address.',
            'customer_email.unique' => 'This email is already used by another account.',
            'customer_phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'address_line.min' => 'Enter your complete house, street or area.',
            'city.regex' => 'Enter a valid city name.',
            'state.regex' => 'Enter a valid state name.',
            'postal_code.regex' => 'Enter a valid 6-digit Indian PIN code.',
            'country.in' => 'Currently, delivery is available only in India.',
            'payment_method.in' => 'Select Cash on Delivery or Demo Online Payment.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Create order and reserve product stock
        |--------------------------------------------------------------------------
        */

        $order = DB::transaction(function () use ($validated, $user) {
            $cartItems = Cart::where('user_id', $user->id)
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty. Add products before checkout.',
                ]);
            }

            $orderLines = [];
            $subtotal = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    !$product->status ||
                    $cartItem->quantity < 1 ||
                    $product->stock < $cartItem->quantity
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product is unavailable or out of stock. Please review your cart.',
                    ]);
                }

                $unitPrice = (float) $product->price;

                $lineTotal = round(
                    $unitPrice * $cartItem->quantity,
                    2
                );

                $subtotal += $lineTotal;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = 0;
            $total = round($subtotal + $deliveryFee, 2);

            $order = Order::create([
                'user_id' => $user->id,

                'order_number' => 'SE-'
                    . now()->format('YmdHis')
                    . '-'
                    . Str::upper(Str::random(5)),

                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,

                'status' => 'placed',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',

                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],

                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'postal_code' => $validated['postal_code'],
                'country' => $validated['country'],

                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($orderLines as $line) {
                $product = $line['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'brand' => $product->brand,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);

                // Reduce stock when the order is created.
                $product->decrement('stock', $line['quantity']);
            }

            // Save the customer's checkout details for next time.
            $user->forceFill([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'postal_code' => $validated['postal_code'],
                'country' => $validated['country'],
            ])->save();

            // Clear the cart after creating the order.
            Cart::where('user_id', $user->id)->delete();

            return $order;
        });

        /*
        |--------------------------------------------------------------------------
        | Redirect according to payment method
        |--------------------------------------------------------------------------
        */

        if ($validated['payment_method'] === 'online') {
            return redirect()
                ->route('payment.demo', $order->id)
                ->with(
                    'success',
                    'Order created. Complete the demo payment below.'
                );
        }

        return redirect()
            ->route('orders.show', $order->id)
            ->with(
                'success',
                'Order ' . $order->order_number . ' placed successfully!'
            );
    }
}
