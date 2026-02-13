<div class="flex flex-col lg:flex-row gap-8 container mx-auto px-4 lg:px-12 py-12">
    <div class="w-full lg:w-1/4">
        <div class="bg-white border border-gray-100 p-6">
            <h3 class="text-sm font-bold uppercase tracking-wider mb-8 border-b pb-4">My Account</h3>
            <nav class="space-y-4">
                <a href="{{ route('dashboard') }}" class="block text-sm font-bold uppercase {{ request()->routeIs('dashboard') ? 'text-red-500' : 'text-gray-600 hover:text-black' }}">
                    Dashboard
                </a>
                <a href="{{ route('profile.edit') }}" class="block text-sm font-bold uppercase {{ request()->routeIs('profile.edit') ? 'text-red-500' : 'text-gray-600 hover:text-black' }}">
                    Profile Settings
                </a>
                <a href="{{ route('orders.index') }}" class="block text-sm font-bold uppercase {{ request()->routeIs('orders.index') ? 'text-red-500' : 'text-gray-600 hover:text-black' }}">
                    My Orders
                </a>
                <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t border-gray-100">
                    @csrf
                    <button type="submit" class="text-sm font-bold uppercase text-gray-400 hover:text-red-500 transition">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </div>

    <div class="w-full lg:w-3/4">
        {{ $slot }}
    </div>
</div>