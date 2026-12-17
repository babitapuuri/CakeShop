<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Models\InquiryMessage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class InquiryController extends Controller
{
    public function chatList()
    {
        $inquiries = Inquiry::with(['user', 'lastMessage'])->latest()->get();
        $users = User::select('id','name','email')->where('role','!=','admin')->get();
        return view('admin.chat', compact('inquiries','users'));
    }
    public function showChat($id)
    {
        $inquiry = Inquiry::with(['user', 'cake'])->findOrFail($id);
        $messages = $inquiry->messages()->with('user')->orderBy('created_at', 'asc')->get();
        return view('admin.inquiry', compact('inquiry', 'messages'));
    }
    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);
        InquiryMessage::create([
            'inquiry_id'=>$id,
            'user_id'=>Auth::guard('admin')->id(),               
            'is_admin'=>1,
            'message'=>$request->message,
        ]);

        return back()->with('success', 'Message sent!');
    }
    public function startChat($id){
        $adminId = Auth::guard('admin')->id();
        $existing = Inquiry::where('user_id', $id)->first();
        if ($existing) {
            return redirect()->route('admin.showchat', $existing->id);
        }
        $inquiry = Inquiry::create([
            'user_id' => $id,
            'subject' => 'Admin initiated chat',
            'status' => 1
        ]);
        return redirect()->route('admin.showchat', $inquiry->id)->with('success', 'Chat started successfully!');
    }
}
