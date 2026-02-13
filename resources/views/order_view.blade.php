<x-layout>
    <div class="bg-[#f3f2ee] py-8">
        <div class="container mx-auto px-4 lg:px-12">
            <h2 class="text-2xl font-bold uppercase tracking-widest text-center">Order Details</h2>
            <p class="text-center text-xs mt-2 font-bold uppercase text-gray-500">Tracking No: {{ $order->tracking_no }}</p>
        </div>
    </div>

    <x-user-sidebar>
        <div class="bg-white border border-gray-100 p-8 shadow-sm">
            <div class="flex justify-between items-center border-b pb-6 mb-8">
                <div>
                    <h4 class="text-sm font-bold uppercase mb-1">Order Information</h4>
                    <p class="text-xs text-gray-500 italic">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <span class="px-4 py-1 text-[10px] font-bold uppercase bg-black text-white">
                    Status: {{ $order->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-10 text-sm">
                <div>
                    <h5 class="font-bold uppercase text-xs mb-4 border-b pb-2">Shipping Address</h5>
                    <p class="text-gray-600 leading-relaxed">
                        <strong>{{ $order->billing_name }}</strong><br>
                        {{ $order->billing_address }}<br>
                        {{ $order->billing_city }}<br>
                        Phone: {{ $order->billing_phone }}
                    </p>
                </div>
            </div>

            <h5 class="font-bold uppercase text-xs mb-4">Ordered Items</h5>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-600 tracking-widest">
                        <tr>
                            <th class="p-4 border-b">Product</th>
                            <th class="p-4 border-b text-center">Price</th>
                            <th class="p-4 border-b text-center">Qty</th>
                            <th class="p-4 border-b text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-black">
                        @foreach($order->items as $item)
                        <tr class="border-b border-gray-50">
                            <td class="p-4 font-bold">{{ $item->product->name }}</td>
                            <td class="p-4 text-center">${{ number_format($item->price, 2) }}</td>
                            <td class="p-4 text-center">{{ $item->quantity }}</td>
                            <td class="p-4 text-right font-bold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50">
                            <td colspan="3" class="p-4 text-right font-bold uppercase text-xs">Total Amount</td>
                            <td class="p-4 text-right font-bold text-lg text-red-500">${{ number_format($order->total_price, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-10">
                <a href="{{ route('orders.index') }}" class="text-[10px] font-bold uppercase bg-gray-100 px-6 py-3 hover:bg-black hover:text-white transition">
                    Back to Orders
                </a>
            </div>
        </div>
    </x-user-sidebar>
</x-layout>