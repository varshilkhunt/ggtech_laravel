<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cart;


class UserAuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // ✅ Move session cart to DB AFTER login
            $sessionCart = session()->get('cart', []);

            foreach ($sessionCart as $productId => $qty) {

                $cartItem = Cart::firstOrCreate(
                    [
                        'user_id' => Auth::id(),
                        'product_id' => $productId
                    ],
                    [
                        'quantity' => 0
                    ]
                );

                $cartItem->increment('quantity', $qty);
            }

            // ✅ VERY IMPORTANT: Clear session cart
            session()->forget('cart');

            return redirect()->intended(route('dashboard'));
        }

        return back()->with('error', 'Invalid email or password');
    }



    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $data['password'] = bcrypt($data['password']);

        $user = User::create($data);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout(); // logout ONLY user guard

        $request->session()->regenerate(); // refresh session safely

        return redirect('/login');
    }


}
