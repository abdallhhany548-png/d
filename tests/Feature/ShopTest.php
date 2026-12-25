<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function makeProduct(string $name = 'Mug', float $price = 100): Product
    {
        $category = Category::firstOrCreate(['name' => 'Home']);

        return $category->products()->create(['name' => $name, 'price' => $price]);
    }

    public function test_every_page_loads(): void
    {
        $product  = $this->makeProduct();
        $customer = Customer::create(['name' => 'Ali', 'email' => 'ali@example.com', 'phone' => '0100']);
        $order    = Order::create(['customer_id' => $customer->id, 'status' => 'pending', 'total' => 100]);
        $order->products()->attach($product->id, ['quantity' => 1, 'unit_price' => 100]);

        $urls = [
            '/', '/?q=Mug', '/?category=' . $product->category_id, "/shop/{$product->id}",
            '/admin',
            '/admin/products', '/admin/products/create', "/admin/products/{$product->id}/edit",
            '/admin/categories', '/admin/categories/create', "/admin/categories/{$product->category_id}/edit",
            '/admin/customers', '/admin/customers/create', "/admin/customers/{$customer->id}/edit",
            '/admin/orders', '/admin/orders/create', "/admin/orders/{$order->id}", "/admin/orders/{$order->id}/edit",
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_an_order_is_created_with_the_right_total(): void
    {
        $mug      = $this->makeProduct('Mug', 100);
        $lamp     = $this->makeProduct('Lamp', 250);
        $customer = Customer::create(['name' => 'Ali', 'email' => 'ali@example.com', 'phone' => '0100']);

        $this->post('/admin/orders', [
            'customer_id' => $customer->id,
            'status'      => 'pending',
            'quantities'  => [$mug->id => 2, $lamp->id => 1],
        ])->assertRedirect();

        $order = Order::firstOrFail();

        $this->assertEquals(450, $order->total);
        $this->assertCount(2, $order->products);
    }

    public function test_an_order_needs_at_least_one_product(): void
    {
        $mug      = $this->makeProduct();
        $customer = Customer::create(['name' => 'Ali', 'email' => 'ali@example.com', 'phone' => '0100']);

        $this->post('/admin/orders', [
            'customer_id' => $customer->id,
            'status'      => 'pending',
            'quantities'  => [$mug->id => 0],
        ])->assertSessionHasErrors('quantities');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_a_category_with_products_cannot_be_deleted(): void
    {
        $product = $this->makeProduct();

        $this->delete("/admin/categories/{$product->category_id}")->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
    }
}
