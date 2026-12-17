@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-[#5C4B8A] mb-6">Order Details</h1>

    <!-- Order Info -->
    <div class="bg-white rounded-xl shadow p-6 mb-8 border border-[#E6D7FF]">
        <div class="flex justify-between items-center mb-4">
            <p class="font-semibold text-[#3A2E4E]">Order ID: #{{ $order->id }}</p>
            <p class="font-semibold text-[#3A2E4E]">Status: 
                <span class="@if($order->status == 'pending') text-yellow-500 
                             @elseif($order->status == 'completed') text-green-500 
                             @elseif($order->status == 'cancelled') text-red-500 
                             @endif font-bold">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
        </div>
        <p class="text-[#6F6A63]">Payment Method: {{ ucfirst($order->payment_method) }}</p>
        <p id="address" class="text-[#6F6A63]">Delivery Location: {{ $order->location }}</p>
        <p class="text-[#6F6A63]">Placed On: {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow p-6 border border-[#E6D7FF]">
        <h2 class="text-2xl font-bold text-[#5C4B8A] mb-4">Items</h2>

        @foreach($order->items as $item)
        <div class="flex justify-between items-center py-4 border-b border-[#E6D7FF]">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('uploads/cakeImages/'.$item->cake->image) }}" 
                     class="w-20 h-20 rounded-lg shadow object-cover">
                <div>
                    <p class="font-semibold text-[#3A2E4E]">{{ $item->cake->name }}</p>
                    <p class="text-[#6F6A63]">Quantity: {{ $item->quantity }}</p>
                </div>
            </div>
            <p class="font-semibold text-[#3A2E4E]">Rs. {{ $item->unit_price * $item->quantity }}</p>
        </div>
        @endforeach

        <!-- Total Amount -->
        <div class="flex justify-between mt-6 pt-4 border-t border-[#E6D7FF]">
            <p class="font-bold text-[#3A2E4E] text-lg">Total</p>
            <p class="font-bold text-[#5C4B8A] text-lg">Rs. {{ $order->items->sum(fn($i) => $i->unit_price * $i->quantity) }}</p>
        </div>
    </div>

    <!-- Back Button -->
    {{-- <div class="mt-6">
        <a href="{{ route('account.orders') }}" 
           class="inline-block px-6 py-3 bg-[#B497D6] hover:bg-[#A282C5] text-white rounded-xl">
            Back to Orders
        </a>
    </div> --}}

</div>
@endsection
@section('scripts')
<script>
        
</script>
@endsection
