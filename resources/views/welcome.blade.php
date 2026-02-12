<x-layout>
    @php
        $slides = [
            'https://preview.colorlib.com/theme/malefashion/img/hero/hero-1.jpg',
            'https://preview.colorlib.com/theme/malefashion/img/hero/hero-2.jpg'
        ];


    @endphp

<section class="relative h-[80vh] w-full bg-[#f3f2ee] overflow-hidden">
    <div class="swiper mySwiper h-full w-full">
        <div class="swiper-wrapper">
            @foreach($slides as $image)
                <div class="swiper-slide relative flex items-center"> <div class="absolute inset-0 bg-cover bg-center z-0" 
                        style="background-image: url('{{ $image }}');">
                    </div>
                    
                    <div class="relative z-10 w-full px-6 lg:pl-32" style="display: flex; flex-direction: column; justify-content: center; min-height: 80vh;">
                        <div class="max-w-xl"> 
                            <h6 class="text-red-500 font-bold uppercase tracking-[4px] text-[14px] mb-4 animate-slide-up">
                                Summer Collection
                            </h6>
                            <h1 class="text-black text-5xl lg:text-6xl font-bold leading-tight mb-6 animate-slide-up delay-100">
                                Fall - Winter Collections 2030
                            </h1>
                            <p class="text-gray-600 text-lg mb-8 animate-slide-up delay-200">
                                A specialist label creating luxury essentials. Ethically crafted with an unwavering commitment to exceptional quality.
                            </p>
                            <a href="#" class="inline-flex items-center gap-2 bg-black text-white px-9 py-4 font-bold uppercase tracking-widest hover:bg-gray-800 transition-all animate-slide-up delay-300">
                                Shop Now <span class="text-xl">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
            
        <div class="absolute inset-0 w-full pointer-events-none z-20 flex items-center justify-between px-4 lg:px-10">
            <div class="swiper-button-prev !static !text-black pointer-events-auto"></div>
            
            <div class="swiper-button-next !text-black !static pointer-events-auto"></div>
        </div>
    </div>
</section>
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-16">
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-2xl font-bold uppercase tracking-widest border-l-4 border-red-500 pl-4">Featured Products</h2>
        <a href="#" class="text-sm font-bold border-b-2 border-black pb-1 hover:text-red-500 hover:border-red-500 transition-all">View All</a>
    </div>
    
    <div class="flex overflow-x-auto gap-8 pb-8 snap-x scrollbar-hide">
        @foreach($products as $product)
            <div class="flex-none w-[280px] snap-start card bg-base-100 shadow-sm border border-gray-100 group">
                <figure class="relative overflow-hidden pt-4 px-4">
                    <div class="absolute top-6 left-6 z-10">
                        <span class="bg-black text-white text-[10px] font-bold px-3 py-1 uppercase">New</span>
                    </div>
                    
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                         class="rounded-xl h-72 w-full object-cover group-hover:scale-105 transition-transform duration-500" />
                </figure>
                
                <div class="card-body p-5">
                    <h2 class="card-title text-sm font-medium text-gray-800 line-clamp-1">{{ $product->name }}</h2>
                    <div class="flex items-center gap-1 text-orange-400 text-xs">
                        <span>★★★★★</span>
                    </div>
                    <p class="text-lg font-bold text-black">${{ number_format($product->price, 2) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
</x-layout>