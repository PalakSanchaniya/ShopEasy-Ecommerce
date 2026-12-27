<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display registered customers with search and filters.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->withCount(['orders', 'returnRequests'])
            ->where('is_admin', 0);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->orders === 'with_orders') {
            $query->has('orders');
        } elseif ($request->orders === 'without_orders') {
            $query->doesntHave('orders');
        }

        if ($request->returns === 'with_returns') {
            $query->has('returnRequests');
        } elseif ($request->returns === 'without_returns') {
            $query->doesntHave('returnRequests');
        }

        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display a customer's profile, orders and return requests.
     */
    public function show(User $user)
    {
        abort_if((int) $user->is_admin === 1, 404);

        $user->load([
            'orders' => function ($query) {
                $query->withCount('returnRequests')->latest();
            },
            'returnRequests' => function ($query) {
                $query->latest();
            },
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Display the customer edit form.
     */
    public function edit(User $user)
    {
        abort_if((int) $user->is_admin === 1, 404);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update a customer's profile.
     */
    public function update(Request $request, User $user)
    {
        abort_if((int) $user->is_admin === 1, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'address_line' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->customer_phone = $validated['customer_phone'] ?? null;
        $user->address_line = $validated['address_line'] ?? null;
        $user->city = $validated['city'] ?? null;
        $user->state = $validated['state'] ?? null;
        $user->postal_code = $validated['postal_code'] ?? null;
        $user->country = $validated['country'] ?? null;

        $user->save();

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Customer details updated successfully.');
    }
}
