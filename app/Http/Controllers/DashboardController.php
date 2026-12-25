<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'stats' => [
                'products'   => Product::count(),
                'categories' => Category::count(),
                'customers'  => Customer::count(),
                'orders'     => Order::count(),
                'revenue'    => Order::where('status', '!=', 'cancelled')->sum('total'),
            ],
            'recentOrders' => Order::with('customer')->latest()->take(5)->get(),
        ]);
    }
}
