<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class EsewaController extends Controller
{
    public function success(Request $request)
    {
        if (!$request->has('data')) {
            return redirect()->route('account.cart')->with('error', 'Invalid payment response from eSewa');
        }
        $decoded = json_decode(base64_decode($request->data), true);
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        $cartItems = $cart->items()->with('cake')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('account.cart')->with('error', 'Your cart is empty');
        }
        $totalAmount = $cartItems->sum(fn($i) => $i->cake->price * $i->quantity);
        $location = session('order_location', 'Not Provided');
        $order = Order::create([
            'customer_id' => Auth::id(),
            'total' => $totalAmount,
            'payment_method' => 'eSewa',
            'location' => $location,
            'status' => $decoded['status'] === 'COMPLETE' ? 'pending' : 'error',
        ]);
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'cake_id' => $item->cake_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->cake->price
            ]);
        }
        $cart->items()->delete();
        if ($decoded['status'] === 'COMPLETE') {
            return redirect()->route('account.viewOrder', $order->id)->with('success', 'Payment successful and order placed!');
        }
        return redirect()->route('account.cart')->with('error', 'Payment failed');
    }
    public function failure()
    {
        return redirect()->route('account.cart')->with('error', 'Payment was cancelled or failed');
    }

}
