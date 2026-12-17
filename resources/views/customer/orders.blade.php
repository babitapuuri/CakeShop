@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-[#5C4B8A] mb-6">My Orders</h1>

    @if($orders->isEmpty())
        <p class="text-[#6F6A63] text-center py-10">You have not placed any orders yet.</p>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow p-6 border border-[#E6D7FF] flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-[#3A2E4E]">Order ID: #{{ $order->id }}</p>
                        <p class="text-[#6F6A63]">Placed On: {{ $order->created_at->format('d M Y, h:i A') }}</p>
                        <p class="text-[#6F6A63]">Total: Rs. {{ $order->items->sum(fn($i) => $i->unit_price * $i->quantity) }}</p>
                        <p class="text-[#6F6A63]">
                            Status: 
                            <span class="@if($order->status == 'pending') text-yellow-500 
                                         @elseif($order->status == 'completed') text-green-500 
                                         @elseif($order->status == 'cancelled') text-red-500 
                                         @endif font-bold">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>

                    <a href="{{ route('account.viewOrder', $order->id) }}" 
                       class="px-5 py-2 bg-[#B497D6] hover:bg-[#A282C5] text-white rounded-lg">
                        View Details
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
