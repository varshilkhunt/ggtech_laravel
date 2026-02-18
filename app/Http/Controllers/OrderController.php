<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Jobs\SendOrderPlacedMailJob;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{

    public function placeOrder(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required'
        ]);

        $products = [];
        $grandTotal = 0;

        if (session()->has('buy_now')) {

            $buyNow = session()->get('buy_now');
            $product = Product::find($buyNow['product_id']);

            if (!$product || $product->stock < 1) {
                session()->forget('buy_now');
                return redirect()->route('dashboard')
                    ->with('error', 'Product is out of stock');
            }

            $products[] = [
                'id' => $product->id,
                'price' => $product->price,
                'qty' => 1
            ];

            $grandTotal = $product->price;

        } else {

            $cartItems = Cart::with('product')
                ->where('user_id', auth()->id())
                ->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart')
                    ->with('error', 'Cart is empty');
            }

            foreach ($cartItems as $item) {

                if (!$item->product) continue;

                $products[] = [
                    'id' => $item->product->id,
                    'price' => $item->product->price,
                    'qty' => $item->quantity
                ];

                $grandTotal += $item->product->price * $item->quantity;
            }
        }

        foreach ($products as $item) {

            $product = Product::find($item['id']);

            if (!$product || $product->stock < $item['qty']) {
                return redirect()->route('cart')
                    ->with('error', 'Some items are out of stock');
            }
        }

        DB::beginTransaction();

        try {

            $order = Order::create([
                'user_id' => auth()->id(),
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'total_amount' => $grandTotal,
                'status' => 'placed'
            ]);

            foreach ($products as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty']
                ]);

                Product::where('id', $item['id'])
                    ->decrement('stock', $item['qty']);
            }

            Cart::where('user_id', auth()->id())->delete();


            session()->forget('buy_now');

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            \Log::error('Order Error: ' . $e->getMessage());

            return redirect()->route('cart')
                ->with('error', 'Order failed. Try again.');
        }

        // ✅ LOAD RELATIONSHIPS CORRECTLY
        $order->load(['user', 'items.product']);  // <-- FIXED HERE

        // ✅ SEND MAIL SAFELY QUEUE
       SendOrderPlacedMailJob::dispatch($order->id);


        return redirect()->route('my.orders')
        ->with('success', 'Order placed successfully!') 
        ->with('invoice_id', $order->id);


    }





    // ================= USER ORDERS =================
    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders.my_orders', compact('orders'));
    }



    // ================= ADMIN ORDERS =================
    public function adminOrders()
    {
        $orders = Order::with('items.product', 'user')
            ->latest()
            ->get();

        return view('admin.orders', compact('orders'));
    }

    public function downloadInvoice($id)
    {
        $order = Order::with(['items.product'])
            ->findOrFail($id);
        if ($order->user_id != auth()->id()) {
            abort(403);
        }
        $pdf = Pdf::loadView('invoice', compact('order'));

        return $pdf->download('Invoice-Order-'.$order->id.'.pdf');
    }


    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|string'
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }


}
