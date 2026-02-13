<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('orders', compact('orders'));
    }

    public function view($id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->with('items.product')
                      ->firstOrFail();

        return view('order_view', compact('order'));
    }
}
