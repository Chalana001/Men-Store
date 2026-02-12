<nav class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 lg:px-12">
        <div class="flex justify-between items-center h-20">
            
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-black tracking-tight">
                    Male fashion<span class="text-red-500 text-3xl">.</span>
                </a>
            </div>

            <div class="hidden lg:flex flex-1 justify-center">
                <ul class="flex space-x-10 font-semibold text-gray-500 text-[15px]">
                    <li><a href="/" class="text-black border-b-2 border-red-500 pb-1">Home</a></li>
                    <li><a href="/shop" class="hover:text-black transition-all">Shop</a></li>
                    <li><a href="#" class="hover:text-black transition-all">About</a></li>
                    <li><a href="#" class="hover:text-black transition-all">Contact</a></li>
                </ul>
            </div>

            <div class="flex items-center space-x-6">
                
                <button class="text-black hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </button>

                <button class="text-black hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                </button>

                <a href="{{ route('cart.index') }}" class="flex items-center space-x-1 cursor-pointer hover:opacity-80 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="text-sm font-bold text-black">
                        ${{ number_format($headerCartTotal ?? 0, 2) }}
                    </span>
                </a>

                <div class="border-l pl-4 border-gray-200">
                    @auth
                        <div class="dropdown dropdown-end border-l pl-4 border-gray-200" x-data="{ open: false }">
                            
                            <button @click="open = !open" @click.away="open = false" class="btn btn-ghost btn-circle avatar border-none focus:bg-transparent">
                                <div class="w-8 rounded-full ring ring-gray-100 ring-offset-2">
                                    <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                                </div>
                            </button>

                            <ul x-show="open" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                class="dropdown-content menu menu-sm mt-3 z-[100] p-2 shadow-xl bg-white rounded-box w-52 border border-gray-100 block"
                                style="display: none;">
                                
                                <li class="menu-title text-gray-400"><span>My Account</span></li>
                                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><a href="{{ route('profile.edit') }}">Profile Settings</a></li>
                                <hr class="my-1 border-gray-100">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                                        @csrf
                                        <button type="submit" class="text-red-500 w-full text-left px-3 py-2 hover:bg-red-50">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="text-[14px] font-bold uppercase tracking-wider text-black hover:text-red-500 transition-colors">
                            Sign in
                        </a>
                    @endguest
                </div>

            </div>
        </div>
    </div>
</nav>