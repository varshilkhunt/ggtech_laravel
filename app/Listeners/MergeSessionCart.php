<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\Cart;
use App\Models\Product;

class MergeSessionCart
{
    public function handle(Login $event)
    {
        // Get session cart
        $sessionCart = session()->get('cart', []);

        if (empty($sessionCart)) {
            return;
        }

        foreach ($sessionCart as $productId => $qty) {

            $product = Product::find($productId);

            if (!$product || $product->stock < 1) {
                continue;
            }

            $cartItem = Cart::where('user_id', $event->user->id)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {

                $newQty = $cartItem->quantity + $qty;

                // stock safety
                if ($newQty > $product->stock) {
                    $newQty = $product->stock;
                }

                $cartItem->update([
                    'quantity' => $newQty
                ]);

            } else {

                Cart::create([
                    'user_id' => $event->user->id,
                    'product_id' => $productId,
                    'quantity' => min($qty, $product->stock)
                ]);
            }
        }

        // Clear session cart after merging
        session()->forget('cart');
    }
}
