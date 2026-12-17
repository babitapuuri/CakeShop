@extends('layouts.adminApp')

@section('title','Order Detail')

@section('content')

<div class="max-w-5xl mx-auto py-12">
<h1 class="text-4xl font-bold text-[#5C4B8A] mb-8">Order #{{ $order->id }}</h1>
<div class="bg-white rounded-2xl shadow-lg p-8 border border-[#E6D7FF] space-y-8">
    <div class="space-y-2">
        <h2 class="text-2xl font-semibold text-[#3A2E4E]">Customer Info</h2>
        <p class="text-[#6F6A63]"><span class="font-medium">Name:</span> {{ $order->user->name ?? 'N/A' }}</p>
        <p class="text-[#6F6A63]"><span class="font-medium">Email:</span> {{ $order->user->email ?? 'N/A' }}</p>
        <p class="text-[#6F6A63]"><span class="font-medium">Delivery Address:</span> {{ $order->location }}</p>
        <p class="text-[#6F6A63]"><span class="font-medium">Payment Method:</span> {{ ucfirst($order->payment_method) }}</p>
        <p class="text-[#6F6A63]"><span class="font-medium">Status:</span> 
            <span class="font-semibold">{{ ucfirst($order->status) }}</span>
        </p>
    </div>
    <div class="space-y-4">
        <h2 class="text-2xl font-semibold text-[#3A2E4E]">Items</h2>
        @foreach($order->items as $item)
        <div class="flex items-center justify-between bg-[#F7F2FD] p-4 rounded-xl border border-[#E6D7FF] shadow-sm">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('uploads/cakeImages/'.$item->cake->image) }}" 
                     class="w-20 h-20 rounded-lg object-cover shadow">
                <div class="space-y-1">
                    <p class="font-semibold text-[#3A2E4E]">{{ $item->cake->name }}</p>
                    <p class="text-[#6F6A63]">Quantity: {{ $item->quantity }}</p>
                    <p class="text-[#6F6A63]">Unit Price: Rs. {{ $item->unit_price }}</p>
                </div>
            </div>
            <p class="font-bold text-[#5C4B8A] text-lg">Rs. {{ $item->quantity * $item->unit_price }}</p>
        </div>
        @endforeach
    </div>
    <div class="flex justify-between items-center mt-6 p-4 bg-[#EFE8FF] rounded-xl font-bold text-lg text-[#5C4B8A]">
        <span>Total</span>
        <span>Rs. {{ $order->items->sum(fn($i) => $i->quantity * $i->unit_price) }}</span>
    </div>
    <div class="mt-6 bg-[#F5F0FF] p-6 rounded-xl border border-[#D8B8FF] shadow-sm">
        <h3 class="text-lg font-semibold text-[#3A2E4E] mb-3">Update Order Status</h3>
        
        <form action="{{ route('admin.updateOrderStatus', $order->id) }}" method="POST" class="flex flex-col md:flex-row items-start md:items-center gap-4">
            @csrf
            <select name="status" 
                    class="w-full md:w-1/3 border border-gray-300 rounded-lg p-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#5C4B8A]">
                @foreach(['pending','confirmed','processing','delivered','cancelled'] as $status)
                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" 
                    class="mt-2 md:mt-0 bg-[#5C4B8A] hover:bg-[#4B3973] text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                Update Status
            </button>
        </form>
    </div>


</div>


</div>

@endsection
