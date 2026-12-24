<?php

namespace App\Http\Controllers;

use App\Product;
use App\Order;
use App\Visits;
use App\Domain;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'breadcrumbs', 'settings']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $title = __('a.dashboard');
        $visitors = Visits::countVisits();
        $visits = Visits::count();
        $orders = Order::count();
        $products = Product::count();
        $domains = Domain::getDomains();

        $sources = '';
        foreach ($domains as $key => $value) {
            $sources = $sources . '"' . $value->name . '",';
        }

        return view('dashboard.index', [
            'title' => $title,
            'visitors' => $visitors,
            'visits' => $visits,
            'orders' => $orders,
            'products' => $products,
            'domains' => $sources,
        ]);
    }

}
