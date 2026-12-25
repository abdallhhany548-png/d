<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'products'])->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data  = $request->validate($this->rules());
        $items = $this->items($data);

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'status'      => $data['status'],
                'notes'       => $data['notes'] ?? null,
                'total'       => 0,
            ]);

            $this->syncItems($order, $items);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'products']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('products');

        return view('orders.edit', $this->formData() + [
            'order'      => $order,
            'quantities' => $order->products->mapWithKeys(fn ($product) => [$product->id => $product->pivot->quantity])->all(),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data  = $request->validate($this->rules());
        $items = $this->items($data);

        DB::transaction(function () use ($order, $data, $items) {
            $order->update([
                'customer_id' => $data['customer_id'],
                'status'      => $data['status'],
                'notes'       => $data['notes'] ?? null,
            ]);

            $this->syncItems($order, $items);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete(); // order_product rows go with it (cascade)

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    /**
     * Keeps only the products with a quantity above zero: [product_id => quantity].
     */
    private function items(array $data): Collection
    {
        $items = collect($data['quantities'] ?? [])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn ($quantity) => $quantity > 0);

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'quantities' => 'Add at least one product to the order.',
            ]);
        }

        if (Product::whereIn('id', $items->keys())->count() !== $items->count()) {
            throw ValidationException::withMessages([
                'quantities' => 'One of the selected products no longer exists.',
            ]);
        }

        return $items;
    }

    /**
     * Saves the order lines and recalculates the total.
     * A product that is already in the order keeps the price it was ordered at.
     */
    private function syncItems(Order $order, Collection $items): void
    {
        $products = Product::whereIn('id', $items->keys())->get()->keyBy('id');
        $existing = $order->products()->get()->keyBy('id');

        $lines = [];
        $total = 0;

        foreach ($items as $productId => $quantity) {
            $price = $existing->has($productId)
                ? $existing[$productId]->pivot->unit_price
                : $products[$productId]->price;

            $lines[$productId] = ['quantity' => $quantity, 'unit_price' => $price];
            $total += $price * $quantity;
        }

        $order->products()->sync($lines);
        $order->update(['total' => round($total, 2)]);
    }

    private function rules(): array
    {
        return [
            'customer_id'  => ['required', 'exists:customers,id'],
            'status'       => ['required', Rule::in(Order::STATUSES)],
            'notes'        => ['nullable', 'string', 'max:500'],
            'quantities'   => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    private function formData(): array
    {
        return [
            'customers' => Customer::orderBy('name')->get(),
            'products'  => Product::with('category')->orderBy('name')->get(),
        ];
    }
}
