<x-layout>
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-12">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <div class="text-sm breadcrumbs text-gray-500">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Shop</li>
                </ul>
            </div>
            
            <div class="flex gap-4">
                <form method="GET" action="{{ route('shop.index') }}" class="flex gap-2">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                    
                    <select name="sort" onchange="this.form.submit()" class="select select-bordered select-sm w-full max-w-xs">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                        <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>

                <form method="GET" action="{{ route('shop.index') }}">
                    <div class="join">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="input input-bordered input-sm join-item" />
                        <button class="btn btn-sm btn-neutral join-item">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-12">
            
            <aside class="w-full md:w-1/4 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold uppercase mb-4 border-b pb-2">Categories</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li>
                            <a href="{{ route('shop.index') }}" class="{{ !request('category') ? 'text-black font-bold' : '' }}">All Categories</a>
                        </li>
                        @foreach($categories as $category)
                            <li class="flex justify-between">
                                <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $category->slug, 'page' => 1])) }}" 
                                   class="hover:text-black transition {{ request('category') == $category->slug ? 'text-black font-bold' : '' }}">
                                    {{ $category->name }}
                                </a>
                                <span class="text-gray-400 text-sm">({{ $category->products_count }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold uppercase mb-4 border-b pb-2">Branding</h3>
                    <ul class="space-y-2 text-gray-600">
                         @foreach($brands as $brand)
                            <li class="flex justify-between">
                                <a href="{{ route('shop.index', array_merge(request()->query(), ['brand' => $brand->slug, 'page' => 1])) }}" 
                                   class="hover:text-black transition {{ request('brand') == $brand->slug ? 'text-black font-bold' : '' }}">
                                    {{ $brand->name }}
                                </a>
                                <span class="text-gray-400 text-sm">({{ $brand->products_count }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold uppercase mb-4 border-b pb-2">Filter Price</h3>
                    <form method="GET" action="{{ route('shop.index') }}">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif

                        <div class="flex items-center gap-2 mb-4">
                            <input type="number" name="min_price" value="{{ request('min_price', 0) }}" class="input input-bordered input-xs w-20" placeholder="Min">
                            <span>-</span>
                            <input type="number" name="max_price" value="{{ request('max_price', 500) }}" class="input input-bordered input-xs w-20" placeholder="Max">
                        </div>
                        <button type="submit" class="btn btn-black btn-sm w-full uppercase text-xs">Filter</button>
                    </form>
                </div>

            </aside>

            <div class="w-full md:w-3/4">
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($products as $product)
                            <div class="group">
                                <div class="relative overflow-hidden mb-4 bg-gray-100">
                                    <img src="{{ $product->image }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                                    
                                    @if($product->featured)
                                        <span class="absolute top-3 left-3 bg-black text-white text-[10px] px-2 py-1 uppercase font-bold tracking-wider">New</span>
                                    @endif

                                    <form action="{{ route('cart.add') }}" method="POST" class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition duration-300 translate-y-4 group-hover:translate-y-0">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        
                                        <button type="submit" class="bg-white text-black w-10 h-10 flex items-center justify-center shadow-md hover:bg-black hover:text-white transition-colors duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                                
                                <div>
                                    <h6 class="text-gray-500 text-xs font-bold uppercase mb-1">{{ $product->category->name ?? 'Fashion' }}</h6>
                                    <h2 class="font-bold text-gray-900 text-lg group-hover:text-red-500 transition">{{ $product->name }}</h2>
                                    <div class="flex items-center gap-2 mt-1">
                                        <p class="font-bold text-black">${{ number_format($product->price, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-20">
                        <h3 class="text-xl font-bold text-gray-400">No products found :(</h3>
                        <a href="{{ route('shop.index') }}" class="btn btn-link">Clear Filters</a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-layout>