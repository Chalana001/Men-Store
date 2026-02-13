<x-layout>
    <div class="bg-[#f3f2ee] py-8">
        <div class="container mx-auto px-4 lg:px-12">
            <h2 class="text-2xl font-bold uppercase tracking-widest">Dashboard</h2>
        </div>
    </div>

    <x-user-sidebar>
        <div class="bg-white border border-gray-100 p-8">
            <h4 class="text-lg font-bold mb-4">Hello, {{ Auth::user()->name }}!</h4>
            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-[#f3f2ee] p-6 text-center">
                    <span class="block text-3xl font-bold mb-2">{{ $totalOrders }}</span>
                    <span class="text-xs uppercase font-bold text-gray-500">Total Orders</span>
                </div>
                <div class="bg-[#f3f2ee] p-6 text-center border-l-4 border-red-500">
                    <span class="block text-3xl font-bold mb-2">Active</span>
                    <span class="text-xs uppercase font-bold text-gray-500">Account Status</span>
                </div>
            </div>
        </div>
    </x-user-sidebar>
</x-layout>