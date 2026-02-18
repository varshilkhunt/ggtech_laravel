<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Category;

class HomeController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(12)->withQueryString();

        $wishlistProductIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())
                ->pluck('product_id')
                ->toArray()
            : [];

        if (auth()->check()) {

            $cartProductIds = Cart::where('user_id', auth()->id())
                ->pluck('product_id')
                ->toArray();

            $cartCount = Cart::where('user_id', auth()->id())
                ->sum('quantity');

        } else {

            $sessionCart = session()->get('cart', []);

            $cartProductIds = array_keys($sessionCart);
            $cartCount = count($sessionCart);
        }

        $categories = Category::all();

        return view('dashboard', compact(
            'products',
            'wishlistProductIds',
            'cartProductIds',
            'cartCount',
            'categories'
        ));
    }
}
