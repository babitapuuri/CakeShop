<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function loginpage(){
        return view('customer.loginpage');
    }
    public function registerpage(){
        return view('customer.registerpage');
    }
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]); 
        if ($validator->passes()){
            if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
                return redirect()->route('account.homepage');
            }else{
                return redirect()->route('account.loginpage')->with('error','Either email or password is incorrect.');
            }
        }else{
            return redirect()->route('account.loginpage')->withInput()->withErrors($validator); 
        }
    }
    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed',
            'password_confirmation'=>'required'
        ]); 
        if($validator->passes()){
            $user = new User(); 
            $user->name = $request->name; 
            $user->email = $request->email; 
            $user->password = Hash::make($request->password); 
            $user->role = 'customer';
            $user->address = '';
            $user->uimage = '';
            $user->phone = '';
            $user->save(); 
            return redirect()->route('account.loginpage')->with('success','You have registered successfully');
        }else{
            return redirect()->route('account.registerpage')->withInput()->withErrors($validator); 
        }
    }
    public function logout(){
        Auth::logout(); 
        return redirect()->route('account.loginpage'); 
    }
}
