<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Auth; 
use App\Models\Cake;
use App\Models\Category; 
use App\Models\Review;
use App\Models\Inquiry; 
use App\Models\Contactus;
use App\Models\Order;
use Illuminate\Support\Facades\File; 

class AdminController extends Controller
{
    public function loginpage(){
        return view('admin.loginpage');
    }
    public function dashboard()
    {
        $totalCakes = Cake::count();
        $totalCategories = Category::count();
        $totalReviews = Review::count();
        $totalInquiries = Inquiry::count();
        $recentOrders = Order::latest()->take(7)->get();
        $reviewsChartData = Review::selectRaw('rating, COUNT(*) as count')->groupBy('rating')->pluck('count','rating');
        $activities = collect();
        $activities = $activities->merge(Cake::latest()->take(5)->get()->map(fn($c) => "New cake added: {$c->name}"));
        $activities = $activities->merge(Inquiry::latest()->take(5)->get()->map(fn($i) => "New inquiry from {$i->name}"));
        $activities = $activities->merge(Review::latest()->take(5)->get()->map(fn($r) => "New {$r->rating}-star review on {$r->cake->name}"));
        $inquiries = Inquiry::with(['user', 'lastMessage'])->whereHas('user', function($q) {
                $q->where('role', '!=', 'admin'); 
            })->latest()->take(5) ->get();
        $orders = Order::with('user')->latest()->take(5) ->get();
        $activities = $activities->take(10); 
        return view('admin.dashboard', compact(
            'totalCakes','totalCategories','totalReviews','totalInquiries',
            'recentOrders','reviewsChartData','activities','inquiries','orders'
        ));
    }

    public function cakespage(){ 
        $cakes = Cake::orderBy('created_at','ASC')->get();
        $categories = Category::orderBy('created_at','ASC')->get();
        return view('admin.cake',compact('cakes','categories'));
    }

    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]); 
        if($validator->passes()){
            if(Auth::guard('admin')->attempt(['email'=>$request->email,'password'=>$request->password])){
                if(Auth::guard('admin')->user()->role !="admin"){
                    Auth::guard('admin')->logout();
                    return redirect()->route('admin.loginpage')->with('error','You are not allowed to access this page');
                }
                return redirect()->route('admin.dashboard');
            }else{
                return redirect()->route('admin.loginpage')->with('error','Either email or password is incorrect');
            }
        }else{
            return redirect()->route('admin.loginpage')->withInput()->withErrors($validator);
        }
    }
    public function logout(){
        Auth::guard('admin')->logout(); 
        return redirect()->route('admin.loginpage'); 
    }
    public function storecake(Request $request){
        $rules=[
            'name'=>'required',
            'category_id'=>'required',
            'description'=>'required',
            'price'=>'required',
            'status'=>'required',
        ];
        if($request->image!=""){
            $rules['image']='image';
        }
        $validator = Validator::make($request->all(),$rules); 
        if($validator->fails()){
            return redirect()->route('admin.addcakepage')->withInput()->withErrors($validator);
        }
        $cake = new Cake(); 
        $cake->name = $request->name; 
        $cake->category_id = $request->category_id; 
        $cake->description = $request->description; 
        $cake->price = $request->price; 
        $cake->status = $request->status ; 
        $cake->image = $request->image; 
        $cake->save(); 
        if($request->image!=""){
            $image = $request->image; 
            $ext = $image->getClientOriginalExtension(); 
            $imageName = time().'.'.$ext; 
            $image->move(public_path('uploads/cakeImages/'),$imageName);
            $cake->image = $imageName ;
            $cake->save();
        }
        return redirect()->route('admin.addcakepage')->with('success','Cake has been added successfully.');
    }
    public function categoriespage(){
        $categories = Category::orderBy('created_at','ASC')->get(); 
        return view('admin.categories',['categories'=>$categories]);
    }

    public function storeCategory(Request $request){
        $rules = [
            'category_name'=>'required',
            'description'=>'required'
        ];
        $validator = Validator::make($request->all(),$rules); 
        if ($validator->fails()){
            return redirect()->route('admin.addCategorypage')->withInput()->withErrors($validator); 
        }
        $category = new Category(); 
        $category->category_name = $request->category_name; 
        $category->description = $request->description; 
        $category->save(); 
        return redirect()->route('admin.addCategorypage')->with('success','Category has been successfully added.');
    }
    public function reviewspage(){
        $reviews = Review::orderBy('created_at','ASC')->get();
        return view('admin.reviews',compact('reviews'));
    }
    public function contactusMessagePage(){
        $messages = Contactus::orderBy('created_at','ASC')->get();
        return view('admin.contactus',compact('messages')); 
    }
    public function editcake(Request $request, $id){
        $rules = [
            'name'=>'required',
            'category_id'=>'required|numeric',
            'description'=>'required',
            'price'=>'required|numeric',
            'status'=>'required|numeric'
        ];
        if($request->hasFile('image')){
            $rules['image']='image';
        }
        $validator = Validator::make($request->all(),$rules); 
        if($validator->fails()){
            return redirect()->route('admin.cakes')->withErrors($validator);
        }
        $cake = Cake::findOrFail($id);
        $cake->name = $request->name;
        $cake->category_id = $request->category_id;
        $cake->description = $request->description;
        $cake->price = $request->price;
        $cake->status = $request->status;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/cakeImages/'), $filename);
            $cake->image = $filename;
        }
        $cake->save();
        return back()->with('success', 'Cake updated successfully');
    }
    public function editcategory(Request $request, $id){
        $validator = Validator::make($request->all(),[
            'category_name'=>'required|max:255',
            'description'=>'required'
        ]);
        if($validator->passes()){
            $category = Category::findOrFail($id); 
            $category->category_name = $request->category_name; 
            $category->description = $request->description; 
            $category->save();
            return redirect()->route('admin.Categories')->with('success','Category has been succesfully updated') ;
        }else{
            return redirect()->route('admin.Categories')->withErrors($validator);
        }
    }
    public function deleteCake($id){
        Cake::where('id', $id)->delete();
        // File::delete(public_path('uploads/cakeImages/'.$cake))
        // $cake->delete();
        return back()->with('success', 'Cake deleted');
    }
    public function deleteCategory($id){
        Category::where('id',$id)->delete(); 
        return back()->with('success','Category deleted');
    }
    public function deleteReview($id){
        Review::where('id',$id)->delete(); 
        return back()->with('success','Review deleted');
    }
    public function orderspage(){
        $orders = Order::with('user','items.cake')->latest()->get();
        return view('admin.orders',compact('orders')); 
    }
    public function viewOrder($id){
        $order = Order::with('items.cake','user')->findOrFail($id);
        return view('admin.viewOrder',compact('order')); 
    }
    public function orderStatus(Request $request,$id){
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,delivered,cancelled'
        ]);
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return back()->with('success', 'Order status updated successfully!');
    }

}
 