<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category');
        $term = trim((string) $request->query('q', ''));

        $categories = Category::withCount('products')->orderBy('name')->get();

        $products = Product::with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($term !== '', fn ($query) => $query->where('name', 'like', "%{$term}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'categories' => $categories,
            'products'   => $products,
            'categoryId' => $categoryId,
            'term'       => $term,
        ]);
    }

    public function show(Product $product)
    {
        $product->load('category');

        $related = Product::where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
