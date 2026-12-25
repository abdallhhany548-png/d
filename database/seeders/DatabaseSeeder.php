<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->seedCatalog();
        $this->seedCustomersAndOrders();
    }

    private function seedCatalog(): void
    {
        $catalog = [
            ['Home', 'Warm, useful things for every room.', 'home', [
                ['Ceramic Mug',  'Hand-glazed 350 ml mug that keeps coffee warm a little longer.', 180,  'ceramic-mug'],
                ['Desk Lamp',    'Adjustable lamp with a soft, warm light. Easy on the eyes late at night.', 650,  'desk-lamp'],
                ['Plant Pot',    'Terracotta-style pot with a drainage hole and a matching saucer.', 240,  'plant-pot'],
            ]],
            ['Fashion', 'Easy pieces you will actually wear.', 'fashion', [
                ['Canvas Tote',    'Heavy cotton tote with a reinforced base. Fits a laptop and groceries.', 220,  'canvas-tote'],
                ['Denim Jacket',   'Classic cut in mid-weight denim that softens with every wash.', 1450, 'denim-jacket'],
                ['Running Shoes',  'Light, cushioned and breathable for daily runs and long walks.', 1890, 'running-shoes'],
            ]],
            ['Tech', 'Small gadgets that make the day smoother.', 'tech', [
                ['Wireless Headphones', 'Over-ear Bluetooth headphones with up to 30 hours of battery.', 1750, 'wireless-headphones'],
                ['Power Bank',          '10,000 mAh pocket battery with fast charging over USB-C.', 520,  'power-bank'],
                ['Bluetooth Speaker',   'Compact speaker with surprisingly big sound and a splash-proof body.', 980,  'bluetooth-speaker'],
            ]],
            ['Stationery', 'For notes, plans and good handwriting.', 'stationery', [
                ['Hardcover Notebook', 'A5 notebook, 192 dotted pages, lies flat when open.', 140, 'hardcover-notebook'],
                ['Fountain Pen',       'Smooth steel nib with a comfortable grip. Ink cartridge included.', 310, 'fountain-pen'],
                ['Sticky Notes Set',   'Six colours, 600 sheets. Sticks firmly and peels off cleanly.', 70,  'sticky-notes'],
            ]],
        ];

        foreach ($catalog as [$name, $description, $image, $products]) {
            $category = Category::create([
                'name'        => $name,
                'description' => $description,
                'image'       => "images/seed/categories/{$image}.svg",
            ]);

            foreach ($products as [$productName, $productDescription, $price, $productImage]) {
                $category->products()->create([
                    'name'        => $productName,
                    'description' => $productDescription,
                    'price'       => $price,
                    'image'       => "images/seed/products/{$productImage}.svg",
                ]);
            }
        }
    }

    private function seedCustomersAndOrders(): void
    {
        $customers = collect([
            ['Ahmed Hassan',  'ahmed.hassan@example.com',  '01012345678', 'Shibin El Kom, Monufia'],
            ['Mona Ali',      'mona.ali@example.com',      '01123456789', 'Tanta, Gharbia'],
            ['Omar Khaled',   'omar.khaled@example.com',   '01234567890', 'Nasr City, Cairo'],
            ['Salma Ibrahim', 'salma.ibrahim@example.com', '01512345678', 'Smouha, Alexandria'],
        ])->map(fn ($c) => Customer::create([
            'name' => $c[0], 'email' => $c[1], 'phone' => $c[2], 'address' => $c[3],
        ]));

        // [customer index, status, [product name => quantity]]
        $orders = [
            [0, 'delivered', ['Wireless Headphones' => 1, 'Power Bank' => 2]],
            [1, 'shipped',   ['Canvas Tote' => 1, 'Hardcover Notebook' => 3]],
            [2, 'paid',      ['Desk Lamp' => 1, 'Ceramic Mug' => 2]],
            [3, 'pending',   ['Running Shoes' => 1]],
            [0, 'cancelled', ['Bluetooth Speaker' => 1]],
            [1, 'delivered', ['Fountain Pen' => 2, 'Sticky Notes Set' => 4, 'Plant Pot' => 1]],
        ];

        foreach ($orders as [$customerIndex, $status, $lines]) {
            $order = Order::create([
                'customer_id' => $customers[$customerIndex]->id,
                'status'      => $status,
                'total'       => 0,
            ]);

            $total = 0;

            foreach ($lines as $productName => $quantity) {
                $product = Product::where('name', $productName)->firstOrFail();

                $order->products()->attach($product->id, [
                    'quantity'   => $quantity,
                    'unit_price' => $product->price,
                ]);

                $total += $product->price * $quantity;
            }

            $order->update(['total' => $total]);
        }
    }
}
