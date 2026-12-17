<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cake;
use App\Models\Review;
use Illuminate\Support\Facades\Validator; 
use App\Models\Category; 
use Illuminate\Support\Facades\Auth; 
use App\Models\Cart; 
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem; 
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http; 

class UserController extends Controller
{
    public function shoppage(){
        $cakes = Cake::orderBy('created_at','ASC')->get(); 
        $categories = Category::orderBy('created_at','ASC')->get(); 
        return view('customer.shop',['cakes'=>$cakes,'categories'=>$categories]);
    }
    public function homepage(){
        $items = Cake::orderBy('created_at','ASC')->take(4)->get();
        return view('customer.home',compact('items'));
    }
    public function aboutuspage(){
        return view('customer.aboutus');
    }
    public function contactuspage(){
        return view('customer.contactus');
    }
    public function showCake($id){
        $cake = Cake::findOrFail($id); 
        $relatedCakes = Cake::where('category_id',$cake->category_id)->where('id','!=',$cake->id)->where('status',1)->take(4)->get(); 
        
        return view('customer.Cakepage',['cake'=>$cake,'relatedCakes'=>$relatedCakes]); 
    }
    public function storeReview(Request $request,$id){
        $validator = Validator::make($request->all(),[
            'rating'=>'required|integer|min:1|max:5',
            'comment'=>'required|max:500|string'
        ]);
        if($validator->passes()){
            $review = new Review(); 
            $review->customer_id = Auth::user()->id ; 
            $review->cake_id = $id;
            $review->rating = $request->rating; 
            $review->comment = $request->comment; 
            $review->save();
            return back()->with('success','review added.'); 
        }

    }
    public function addToCart(Request $request, $cake_id){
        $cake = Cake::findOrFail($cake_id); 
        $cart = $this->getUserCart(); 
        $existing = CartItem::where('cart_id', $cart->id)->where('cake_id', $cake->id)->first();
        if ($existing) {
            $incrementBy = $request->input('quantity', 1); 
            $existing->increment('quantity', $incrementBy);
        } else {
            CartItem::create([
                'cart_id'=>$cart->id,
                'cake_id'=>$cake->id,
                'quantity'=>$request->input('quantity', 1),
                'unit_price'=>$cake->price,
            ]);
        }
        return back()->with('success', 'Added to cart!');
    }


    public function getUserCart(){
        return Cart::firstOrCreate(['user_id'=>Auth::id()]); 
    }
    public function cartPage(){
        $cart = $this->getUserCart(); 
        $items = $cart->items()->with('cake')->get(); 
        return view('customer.cart',compact('cart','items'));
    }
    public function clearCart(){
        $cart = $this->getUserCart();
        $cart->items()->delete();
        return back()->with('success', 'Cart cleared.');
    }
    public function removeItem($itemId){
        CartItem::where('id',$itemId)->delete();
        return back()->with('success','Item removed.');
    }
    public function updateItem(Request $request,$itemId){
        $request->validate([
            'quantity'=>'required|integer|min:1'
        ]);
        $item = CartItem::findOrFail($itemId);
        $item->update(['quantity'=>$request->quantity]);
        return back()->with('success','Cart updated.');
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'location' => 'required'
        ]);
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        $cartItems = $cart->items()->with('cake')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }
        $totalAmount = $cartItems->sum(fn($i) => $i->cake->price * $i->quantity);
        if ($request->payment_method === "eSewa") {
            $transactionUuid = uniqid();
            $product_code = "EPAYTEST";
            $signature = $this->esewaSignature($totalAmount, $transactionUuid, $product_code);
            session(['order_location' => $request->location]);
            $payloads = [
                'amount' => $totalAmount,
                'tax_amount' => 0,
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
                'product_code' => $product_code,
                'product_service_charge' => 0,
                'product_delivery_charge' => 0,
                'success_url' => route('esewa.success'),
                'failure_url' => route('esewa.failure'),
                'signed_field_names' => 'total_amount,transaction_uuid,product_code',
                'signature' => $signature,
            ];
            
            return view('esewa.redirect', compact('payloads'));
        }
        $order = Order::create([
            'customer_id' => Auth::id(),
            'total' => $totalAmount,
            'payment_method' => $request->payment_method,
            'location' => $request->location,
            'status' => 'pending',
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
        return redirect()->route('account.viewOrder', $order->id)->with('success', 'Order placed successfully!');
    }


    public function esewaSignature($totalAmount,$transactionUuid,$product_code){
        $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$product_code}";
        $secretKey = "8gBm/:&EnhH.1/q";
        $rawHash = hash_hmac('sha256', $message, $secretKey, true);
        return base64_encode($rawHash);
    }

    public function viewOrder($id)
    {
        $order = Order::with('items.cake')->findOrFail($id);
        return view('customer.orderpage', compact('order'));
    }
    public function myOrders()
    {   
        $orders = Order::where('customer_id', Auth::id())->orderBy('created_at','ASC')->latest()->get();
        return view('customer.orders', compact('orders'));
    }
    public function profile(){
        $user = Auth::user();
        $cart = Cart::where('user_id',$user->id)->first();
        $cartItems = $cart ? $cart->items()->with('cake')->get() : collect();
        $orders = Order::where('customer_id',$user->id)->latest()->get();
        return view('customer.profile',compact('user','orders','cartItems'));
    }
    public function updateInfo(Request $request){
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|max:255|unique:users,email,{$user->id}",
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $data = [
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ];
        if($request->hasFile('profile_image')){
            $image = $request->file('profile_image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/profile/'), $imageName);
            $data['uimage'] = $imageName;
        }
        $user->update($data);
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updatePass(Request $request){
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function contactus(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required|string',
            'email'=>'required|email', 
            'message'=>'required|string'
        ]);
        if($validator->fails()){
            return back()->withErorrs($validator)->withInput();
        }
        return back()->with('success','Your message has been sent.');
    }
}
