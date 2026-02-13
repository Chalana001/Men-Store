<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Enums\OrderStatus;

class CheckoutController extends Controller
{
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
        ]);

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'tracking_no' => 'MALE-' . strtoupper(Str::random(10)),
                'billing_name' => $request->name,
                'billing_email' => $request->email,
                'billing_phone' => $request->phone,
                'billing_address' => $request->address,
                'billing_city' => $request->city,
                'total_price' => $cart->items->sum(fn($i) => $i->product->price * $i->quantity),
                'payment_method' => $request->payment_method,
                'status' => ($request->payment_method == 'card') 
                            ? OrderStatus::PENDING_PAYMENT 
                            : OrderStatus::PENDING,
                'notes' => $request->notes,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            DB::commit();

            if ($request->payment_method == 'card') {
                Stripe::setApiKey(env('STRIPE_SECRET'));

                $checkout_session = Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Order #' . $order->tracking_no,
                            ],
                            'unit_amount' => (int)($order->total_price * 100),
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => route('payment.success', [], true) . "?order_id=" . $order->id,
                    'cancel_url' => route('payment.cancel', [], true),
                ]);
                return redirect($checkout_session->url);
            }

            $cart->items()->delete();
            return redirect()->route('dashboard')->with('success', 'Order placed successfully! Tracking number: ' . $order->tracking_no);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function handlePaymentSuccess(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        if ($order->status === OrderStatus::PENDING_PAYMENT) {
            $order->update(['status' => OrderStatus::PENDING]);

            $cart = Cart::where('user_id', Auth::id())->first();
            if($cart) {
                $cart->items()->delete();
            }

            return redirect()->route('dashboard')->with('success', 'Card payment successful! Your order is being processed.');
        }

        return redirect()->route('dashboard');
    }

    public function handlePaymentCancel()
    {
        return redirect()->route('checkout')->with('error', 'Payment was cancelled. You can try again.');
    }
}