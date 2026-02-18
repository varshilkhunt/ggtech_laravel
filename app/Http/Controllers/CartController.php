<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Mail\TestMail;

class CartController extends Controller
{
    public function addAjax(Request $request)
    {
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json(['status' => 'error']);
        }


        // ================= GUEST =================
        if (!auth()->check()) {

            $cart = session()->get('cart', []);

            // already exists → do nothing (only 1 qty allowed)
            if (isset($cart[$product->id])) {
                return response()->json([
                    'status' => 'exists',
                    'cart_count' => count($cart)
                ]);
            }

            $cart[$product->id] = 1;
            session()->put('cart', $cart);

            return response()->json([
                'status' => 'success',
                'cart_count' => count($cart)
            ]);
        }

        // ================= LOGGED USER =================

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {

    // If stock is 0 or exceeded
                if ($product->stock <= 0 || $cartItem->quantity + 1 > $product->stock) {
                    return response()->json(['status' => 'out_of_stock']);
                }

                $cartItem->increment('quantity');

         }


         else {

            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');

        return response()->json([
            'status' => 'success',
            'cart_count' => $cartCount
        ]);
    }


    public function removeAjax(Request $request)
    {
        // ========= GUEST =========
        if (!auth()->check()) {

            $cart = session()->get('cart', []);

            unset($cart[$request->product_id]);

            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'cart_count' => count($cart)
            ]);
        }

        // ========= USER =========
        Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->delete();

        $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');

        return response()->json([
            'success' => true,
            'cart_count' => $cartCount
        ]);
    }



    public function increaseAjax(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'status' => 'login_required'
            ]);
        }

        $cartItem = Cart::with('product')
            ->where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if (!$cartItem || !$cartItem->product) {
            return response()->json([
                'status' => 'error'
            ]);
        }

        if ($cartItem->quantity >= $cartItem->product->stock) {
            return response()->json([
                'status' => 'stock_limit'
            ]);
        }

        $cartItem->increment('quantity');

        $lineTotal = $cartItem->quantity * $cartItem->product->price;

        $grandTotal = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

        $cartCount = Cart::where('user_id', auth()->id())
            ->sum('quantity');

        return response()->json([
            'status' => 'success',
            'qty' => $cartItem->quantity,
            'line_total' => $lineTotal,
            'grand_total' => $grandTotal,
            'cart_count' => $cartCount
        ]);
    }



    public function decreaseAjax(Request $request)
    {
        // ========= GUEST =========
        if (!auth()->check()) {

            $cart = session()->get('cart', []); 

            if (isset($cart[$request->product_id])) {
                unset($cart[$request->product_id]);
                session()->put('cart', $cart);
            }

            return response()->json([
                'status' => 'removed',
                'grand_total' => 0,
                'cart_count' => array_sum($cart)
            ]);
        }


        $cartItem = Cart::with('product')
            ->where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if (!$cartItem || !$cartItem->product) {
            return response()->json([
                'status' => 'error'
            ]);
        }

        if ($cartItem->quantity <= 1) {

            $cartItem->delete();

            $grandTotal = Cart::with('product')
                ->where('user_id', auth()->id())
                ->get()
                ->sum(function ($item) {
                    return $item->quantity * $item->product->price;
                });

            $cartCount = Cart::where('user_id', auth()->id())
                ->sum('quantity');

            return response()->json([
                'status' => 'removed',
                'grand_total' => $grandTotal,
                'cart_count' => $cartCount
            ]);
        }

        $cartItem->decrement('quantity');

        $lineTotal = $cartItem->quantity * $cartItem->product->price;

        $grandTotal = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

        $cartCount = Cart::where('user_id', auth()->id())
            ->sum('quantity');

        return response()->json([
            'status' => 'success',
            'qty' => $cartItem->quantity,
            'line_total' => $lineTotal,
            'grand_total' => $grandTotal,
            'cart_count' => $cartCount
        ]);
    }

    

   



    // ================= BUY NOW =================
    public function buyNow(Request $request)
    {

        if (!auth()->check()) {
            session()->put('buy_now_temp', [
                'product_id' => $request->product_id,
                'quantity'   => 1
            ]);

            return response()->json([
                'status' => 'login_required'
            ]);
        }


        $product = Product::find($request->product_id);

        if (!$product || $product->stock < 1) {
            return response()->json([
                'status' => 'out_of_stock'
            ]);
        }

        session()->put('buy_now', [
            'product_id' => $product->id,
            'quantity'   => 1
        ]);

        return response()->json([
            'status' => 'redirect'
        ]);
    }


    // ================= CART PAGE =================
    public function index()
    {
        session()->forget('buy_now');

        $products = [];
        $grandTotal = 0;

        // ================= GUEST =================
        if (!auth()->check()) {

            $sessionCart = session()->get('cart', []);

            foreach ($sessionCart as $productId => $qty) {

                $product = \App\Models\Product::find($productId);
                if (!$product) continue;

                $products[] = [
                    'id'    => $product->id,
                    'name'  => $product->name,
                    'price' => $product->price,
                    'qty'   => $qty,
                    'image' => $product->image,
                ];

                $grandTotal += $product->price * $qty;
            }

            return view('cart', compact('products', 'grandTotal'));
        }

        // ================= LOGGED USER =================
        $cartItems = \App\Models\Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        foreach ($cartItems as $item) {

            if (!$item->product) continue;

            $products[] = [
                'id'    => $item->product->id,
                'name'  => $item->product->name,
                'price' => $item->product->price,
                'qty'   => $item->quantity,
                'image' => $item->product->image,
            ];

            $grandTotal += $item->product->price * $item->quantity;
        }

        return view('cart', compact('products', 'grandTotal'));
    }


    // ================= ADD TO CART =================
    public function add($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Product is out of stock');
        }

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        $currentQty = $cartItem ? $cartItem->quantity : 0;

        if ($currentQty + 1 > $product->stock) {
            return back()->with('error', 'Not enough stock available');
        }

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $id,
                'quantity'   => 1,
            ]);
        }

        return back()->with('success', 'Added to cart');
    }


    // ================= REMOVE FROM CART =================
    public function remove($id)
    {
        Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();

        return back();
    }


    // ================= CHECKOUT =================
    public function checkout()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $products = [];
        $grandTotal = 0;

        // ================= BUY NOW =================
        if (session()->has('buy_now')) {

            $buyNow = session()->get('buy_now');
            $product = Product::find($buyNow['product_id']);

            if (!$product || $product->stock < 1) {
                session()->forget('buy_now');
                return redirect()->route('dashboard')
                    ->with('error', 'Product is out of stock');
            }

            $products[] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'qty'   => 1,
                'image' => $product->image,
            ];

            $grandTotal = $product->price;

            return view('checkout', compact('products', 'grandTotal'));
        }

        // ================= NORMAL CART =================
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')
                ->with('error', 'Cart is empty');
        }

        foreach ($cartItems as $item) {

            if (!$item->product) continue;

            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart')
                    ->with('error', 'Some items are out of stock');
            }

            $products[] = [
                'id'    => $item->product->id,
                'name'  => $item->product->name,
                'price' => $item->product->price,
                'qty'   => $item->quantity,
                'image' => $item->product->image,
            ];

            $grandTotal += $item->product->price * $item->quantity;
        }

        return view('checkout', compact('products', 'grandTotal'));
    }


}
