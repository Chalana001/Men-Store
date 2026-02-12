<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home(){
        $products = Product::featured()->take(5)->get(); 
        return view('welcome', compact('products'));
    }

    public function index(Request $request){
        // Sidebar
        $categories = \App\Models\Category::withCount('products')->get();
        $brands = \App\Models\Brand::withCount('products')->get();

        // Products Filter
        $query = Product::query();

        //Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        //Category Filter
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        //Brand Filter
        if ($request->filled('brand')) {
            $query->whereHas('brand', function($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        //Price Filter (Min & Max)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        //Sorting
        if ($request->sort === 'price_low_high') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_high_low') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(9)->withQueryString();

        return view('shop', compact('products', 'categories', 'brands'));
    }
}
