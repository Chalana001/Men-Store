<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;

use App\Models\CartItem;

use Illuminate\Support\Facades\Auth;



class CartController extends Controller

{

    //Cart Page

    public function index()
{
    $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
    $cartItems = $cart ? $cart->items : [];
    $subtotal = collect($cartItems)->sum(function($item) {
        return $item->product->price * $item->quantity;
    });

    return view('cart', [
        'cartItems' => $cartItems,
        'subtotal' => $subtotal,
        'total' => $subtotal 
    ]);
}
    public function addToCart(Request $request)
    {

        $productId = $request->product_id;
        $qty = $request->quantity ?? 1;
        $user = Auth::user();

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {

            $cartItem->quantity += $qty;
            $cartItem->save();

        } else {

            $cart->items()->create([

                'product_id' => $productId,
                'quantity' => $qty

            ]);
        }
        return redirect()->back()->with('success', 'Product added to cart!');
    }



    //AJAX Update
    public function update(Request $request){
        $item = CartItem::find($request->id);
        if($item) {

            $item->quantity = $request->quantity;
            $item->save();
            $cart = $item->cart;
            $subtotal = $cart->items->sum(fn($i) => $i->product->price * $i->quantity);

            return response()->json([

                'success' => true,
                'item_total' => number_format($item->product->price * $item->quantity, 2),
                'subtotal' => number_format($subtotal, 2),
                'total' => number_format($subtotal, 2)

            ]);
        }
        return response()->json(['success' => false], 404);
    }

    public function remove($id){
    $cartItem = CartItem::where('id', $id)->first();

    if ($cartItem) {
        $cartItem->delete();
        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    return redirect()->back()->with('error', 'Item not found!');
}

public function checkout(){
    $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
    
    if (!$cart || $cart->items->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
    }

    $cartItems = $cart->items;
    $subtotal = $cartItems->sum(fn($i) => $i->product->price * $i->quantity);

    return view('checkout', [
        'cartItems' => $cartItems,
        'subtotal' => $subtotal,
        'total' => $subtotal
    ]);
}

}