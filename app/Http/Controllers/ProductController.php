<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory'])
            ->where('status', true);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('brand', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'rating':
                $query->orderBy('rating', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('status', true)
            ->with('subcategories')
            ->get();

        $subcategories = Subcategory::where('status', true)->get();

        $brands = Product::where('status', true)
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('products.index', compact(
            'products',
            'categories',
            'subcategories',
            'brands'
        ));
    }

   
public function show($id)
{
    $product = Product::with([
        'category',
        'subcategory',
        'reviews.user',
    ])
        ->where('status', true)
        ->findOrFail($id);

    return view('products.show', compact('product'));
}


    public function deals()
    {
        $products = Product::with(['category', 'subcategory'])
            ->where('status', true)
            ->whereNotNull('old_price')
            ->whereColumn('old_price', '>', 'price')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('deals.index', compact('products'));
    }
}
