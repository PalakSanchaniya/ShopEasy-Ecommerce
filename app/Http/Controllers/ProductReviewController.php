<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        // A customer may review a product they actually purchased after delivery,
        // even if the product is no longer listed as active.
        $product = Product::findOrFail($productId);
        $userId = Auth::id();

        $hasDeliveredOrder = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->whereRaw('LOWER(TRIM(status)) = ?', ['delivered']);
            })
            ->exists();

        if (!$hasDeliveredOrder) {
            return back()->with('error', 'You can review this product only after your order is delivered.');
        }

        $alreadyReviewed = ProductReview::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        DB::transaction(function () use ($product, $userId, $validated) {
            ProductReview::create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
            ]);

            $averageRating = ProductReview::where('product_id', $product->id)->avg('rating');
            $product->update(['rating' => round((float) $averageRating, 1)]);
        });

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
