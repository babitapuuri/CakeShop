<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\InquiryMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\InquiryMessageSent;
use App\Models\Cake;

class InquiryController extends Controller
{
    public function showChat($id)
     {
        $inquiry = Inquiry::where('user_id', Auth::id())->findOrFail($id);
        $messages = $inquiry->messages()->with('user')->get();
        return view('customer.chat', compact('inquiry', 'messages'));
    }
 
    public function sendMessage(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:2000']);
        $inquiry = Inquiry::where('user_id', Auth::id())->findOrFail($id);
        $msg = InquiryMessage::create([
            'inquiry_id'=>$id,
            'user_id'=>Auth::id(),
            'is_admin'=>0,
            'message'=>$request->message,
        ]);
        broadcast(new InquiryMessageSent($msg))->toOthers();
        return back()->with('success', 'Message sent!');
    }

    public function chatlist(){
        $inquiries = Inquiry::where('user_id',Auth::id())->with('messages',function($q){
            $q->latest();
        })->latest()->get();
        return view('customer.chatlist',compact('inquiries'));
    }
    public function startInquiry($cakeId)
    {
        $user = Auth::id();
        $existing = Inquiry::where('user_id', $user)->where('cake_id', $cakeId)->first();
        $cake = Cake::findOrFail($cakeId);
        if ($existing) {
            return redirect()->route('account.showchat', $existing->id);
        }
        $inquiry = Inquiry::create([
            'user_id'=>$user,
            'cake_id'=>$cakeId,
            'subject'=>'Inquiry about ' . $cake->name,
            'status'=>1,
        ]);
        return redirect()->route('account.showchat', $inquiry->id);
    }

}
