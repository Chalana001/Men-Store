<x-layout>
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 lg:px-12">
            <div class="flex flex-col lg:flex-row gap-12">
                
                <div class="w-full lg:w-2/3">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="uppercase text-xs font-bold text-gray-800 tracking-wider py-4 w-1/2">Product</th>
                                    <th class="uppercase text-xs font-bold text-gray-800 tracking-wider py-4 text-center">Quantity</th>
                                    <th class="uppercase text-xs font-bold text-gray-800 tracking-wider py-4 text-right">Total</th>
                                    <th class="py-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cartItems as $item)
                                    <tr class="border-b border-gray-100 group cart-item-row" 
                                        data-id="{{ $item->id }}" 
                                        data-price="{{ $item->product->price }}">
                                        
                                        <td class="py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-20 h-24 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                                    <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <h6 class="text-gray-900 font-semibold text-sm mb-1">{{ $item->product->name }}</h6>
                                                    <h5 class="text-black font-bold text-base">${{ number_format($item->product->price, 2) }}</h5>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-6">
                                            <div class="flex justify-center">
                                                <div class="flex items-center border border-gray-200 rounded-sm w-24 h-9">
                                                    <button class="px-2 text-gray-600 hover:bg-gray-100 h-full qty-btn" data-action="decrement">-</button>
                                                    <input type="text" class="qty-input w-full text-center font-bold text-sm text-gray-800 focus:outline-none border-none h-full bg-transparent" value="{{ $item->quantity }}" readonly>
                                                    <button class="px-2 text-gray-600 hover:bg-gray-100 h-full qty-btn" data-action="increment">+</button>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-6 text-right">
                                            <span class="item-total text-base font-bold text-gray-800">
                                                ${{ number_format($item->product->price * $item->quantity, 2) }}
                                            </span>
                                        </td>

                                        <td class="py-6 text-right">
                                            <a href="{{ route('cart.remove', $item->id) }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-black hover:text-white transition duration-300 inline-flex">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-gray-500 font-medium italic">
                                            Your shopping cart is empty.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center mt-8 gap-4">
                        <a href="{{ route('shop.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-bold uppercase tracking-wider text-xs hover:bg-black hover:text-white hover:border-black transition">
                            Continue Shopping
                        </a>
                        <button class="px-6 py-3 border border-gray-300 text-gray-700 font-bold uppercase tracking-wider text-xs flex items-center gap-2 hover:bg-black hover:text-white hover:border-black transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 animate-spin">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            Update Cart
                        </button>
                    </div>
                </div>

                <div class="w-full lg:w-1/3 space-y-8">
                    <div>
                        <h6 class="uppercase text-sm font-bold text-gray-800 tracking-wider mb-4">Discount codes</h6>
                        <form class="flex">
                            <input type="text" placeholder="Coupon code" class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black placeholder-gray-400 rounded-none">
                            <button type="submit" class="bg-black text-white px-6 uppercase font-bold tracking-wider text-xs whitespace-nowrap hover:bg-gray-800 transition rounded-none">Apply</button>
                        </form>
                    </div>

                    <div class="bg-[#f3f2ee] p-8 rounded-sm">
                        <h6 class="uppercase text-sm font-bold text-gray-800 tracking-wider mb-6">Cart total</h6>
                        <ul class="space-y-4 mb-6">
                            <li class="flex justify-between text-gray-600 text-sm">
                                Subtotal 
                                <span id="cart-subtotal" class="font-bold text-red-500">${{ number_format($subtotal, 2) }}</span>
                            </li>
                            <li class="flex justify-between text-gray-600 text-base pt-4 border-t border-gray-200">
                                Total 
                                <span id="cart-total" class="font-bold text-red-500 text-lg">${{ number_format($total, 2) }}</span>
                            </li>
                        </ul>
                        <a href="#" class="block w-full bg-black text-white text-center py-3 uppercase font-bold tracking-wider text-sm hover:bg-gray-800 transition">
                            Proceed to checkout
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // හැම + සහ - බටන් එකකටම event listener එකක් දානවා
            document.querySelectorAll('.qty-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const action = this.getAttribute('data-action');
                    const row = this.closest('tr'); // අදාළ පේළිය හොයාගන්නවා
                    const input = row.querySelector('.qty-input');
                    let value = parseInt(input.value);

                    // අගය වෙනස් කරනවා
                    if (action === 'increment') {
                        value++;
                    } else if (action === 'decrement' && value > 1) {
                        value--;
                    }
                    input.value = value;

                    // ගණන් ටික update කරන function එක කෝල් කරනවා
                    updateCartTotals();
                });
            });

            function updateCartTotals() {
                let subtotal = 0;

                // හැම පේළියක් ගානේම ගිහින් එකතුව හදනවා
                document.querySelectorAll('.cart-item-row').forEach(row => {
                    const price = parseFloat(row.getAttribute('data-price'));
                    const qty = parseInt(row.querySelector('.qty-input').value);
                    const itemTotal = price * qty;

                    // 1. ඒ පේළියේ Total එක update කරනවා
                    row.querySelector('.item-total').innerText = '$' + itemTotal.toFixed(2);

                    // Subtotal එකට එකතු කරනවා
                    subtotal += itemTotal;
                });

                // 2. අන්තිමට යට තියෙන Subtotal සහ Total update කරනවා
                const formattedSubtotal = '$' + subtotal.toFixed(2);
                document.getElementById('cart-subtotal').innerText = formattedSubtotal;
                document.getElementById('cart-total').innerText = formattedSubtotal;
            }
        });
    </script>
</x-layout>