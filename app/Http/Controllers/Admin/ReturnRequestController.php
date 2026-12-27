<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReturnRequestController extends Controller
{
    /**
     * Display and filter return requests.
     */
    public function index(Request $request)
    {
        $query = ReturnRequest::with([
            'user',
            'order',
            'orderItem',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('details', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->paginate(10)->withQueryString();

        return view('admin.returns.index', compact('requests'));
    }

    /**
     * Show a single return request.
     */
    public function show(ReturnRequest $returnRequest)
    {
        $returnRequest->load(['user', 'order', 'orderItem']);

        return view('admin.returns.show', compact('returnRequest'));
    }

    /**
     * Update return request decision and refund information.
     */
    public function update(Request $request, ReturnRequest $returnRequest)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['requested', 'approved', 'rejected', 'completed']),
            ],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'refund_status' => [
                'required',
                Rule::in(['not_applicable', 'pending', 'processed']),
            ],
        ]);

        $returnRequest->status = $validated['status'];
        $returnRequest->admin_notes = $validated['admin_notes'] ?? null;
        $returnRequest->refund_amount = $validated['refund_amount'] ?? null;
        $returnRequest->refund_status = $validated['refund_status'];
        $returnRequest->save();

        return redirect()
            ->route('admin.returns.show', $returnRequest)
            ->with('success', 'Return request updated successfully.');
    }
}
