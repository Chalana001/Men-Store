<x-layout>
    <div class="bg-[#f3f2ee] py-8 mb-12">
        <div class="container mx-auto px-4 lg:px-12 text-center">
            <h2 class="text-2xl font-bold uppercase tracking-widest">Check Out</h2>
            <div class="text-xs font-bold uppercase mt-2">
                <a href="{{ route('home') }}">Home</a> > <a href="{{ route('cart.index') }}">Shopping Cart</a> > <span>Check Out</span>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

    <section class="pb-20">
        <div class="container mx-auto px-4 lg:px-12">
            <form action="{{ route('checkout.placeOrder') }}" method="POST"> @csrf
                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <div class="w-full lg:w-2/3">
                        <h4 class="text-sm font-bold uppercase tracking-wider border-b pb-4 mb-8">Billing Details</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold uppercase mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold uppercase mb-2">Address <span class="text-red-500">*</span></label>
                                <input type="text" name="address" placeholder="Street Address" class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm mb-4">
                                <input type="text" name="city" placeholder="Town / City" class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase mb-2">Phone <span class="text-red-500">*</span></label>
                                <input type="text" name="phone" class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase mb-2">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm">
                            </div>

                            <div class="md:col-span-2 mt-4">
                                <label class="block text-xs font-bold uppercase mb-2">Order Notes (Optional)</label>
                                <textarea name="notes" rows="4" placeholder="Notes about your order, e.g. special notes for delivery." class="w-full border border-gray-300 rounded-none px-4 py-3 focus:border-black outline-none text-sm"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-1/3 bg-[#f3f2ee] p-8">
                        <h4 class="text-sm font-bold uppercase tracking-wider border-b border-gray-300 pb-4 mb-6">Your Order</h4>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between font-bold text-xs uppercase tracking-widest text-gray-500">
                                <span>Product</span>
                                <span>Total</span>
                            </div>
                            
                            <ul class="space-y-3 border-b border-gray-300 pb-6">
                                @foreach($cartItems as $item)
                                    <li class="flex justify-between text-sm">
                                        <span class="text-gray-600">{{ $item->product->name }} x {{ $item->quantity }}</span>
                                        <span class="font-bold">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <ul class="space-y-4">
                                <li class="flex justify-between text-sm font-bold uppercase">
                                    Subtotal <span>${{ number_format($subtotal, 2) }}</span>
                                </li>
                                <li class="flex justify-between text-base font-bold uppercase">
                                    Total <span class="text-red-500">${{ number_format($total, 2) }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-8 space-y-4 border-t border-gray-300 pt-6">
                            <div class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="cod" id="cod" checked class="accent-black">
                                <label for="cod" class="text-xs font-bold uppercase cursor-pointer">Cash on Delivery</label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="card" id="card" class="accent-black">
                                <label for="card" class="text-xs font-bold uppercase cursor-pointer">Card Payment (Online)</label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-black text-white font-bold uppercase tracking-widest py-4 mt-8 hover:bg-gray-800 transition duration-300">
                            Place Order
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </section>
</x-layout>