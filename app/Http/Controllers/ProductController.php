<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\ImageStorage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['image'] = ImageStorage::sync($request, null, 'products');

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', $this->formData() + compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        $data['image'] = ImageStorage::sync($request, $product->image, 'products');

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // order_product.product_id is restricted, so a product that was already ordered can't be removed.
        if ($product->orders()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Cannot delete a product that appears in orders.');
        }

        ImageStorage::delete($product->image);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'price'        => ['required', 'numeric', 'min:0', 'max:99999999'],
            'category_id'  => ['required', 'exists:categories,id'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
        ];
    }
}
