<x-layout>
    <div class="bg-[#f3f2ee] py-8">
        <div class="container mx-auto px-4 lg:px-12 text-center">
            <h2 class="text-2xl font-bold uppercase tracking-widest">My Orders</h2>
        </div>
    </div>

    <x-user-sidebar>
        <div class="bg-white border border-gray-100 p-8 shadow-sm">
            <h4 class="text-sm font-bold uppercase tracking-wider mb-6">Order History</h4>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 uppercase text-[10px] tracking-widest font-bold text-gray-600">
                            <th class="p-4 border-b">Tracking No</th>
                            <th class="p-4 border-b">Date</th>
                            <th class="p-4 border-b">Total</th>
                            <th class="p-4 border-b text-center">Status</th>
                            <th class="p-4 border-b text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition border-b border-gray-50">
                            <td class="p-4 font-bold text-black">{{ $order->tracking_no }}</td>
                            <td class="p-4 text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="p-4 font-bold text-black">${{ number_format($order->total_price, 2) }}</td>
                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-[10px] font-bold uppercase rounded-full {{ $order->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('orders.view', $order->id) }}" class="text-[10px] font-bold uppercase text-red-500 hover:underline">View Details</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-400 italic">
                                You haven't placed any orders yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-user-sidebar>
</x-layout>