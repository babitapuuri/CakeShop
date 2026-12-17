@extends('layouts.adminApp')
@section('title','All Orders')

@section('content')

<div class="max-w-7xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-[#A27CA8] mb-6">Customer Orders</h1>

    @if($orders->isEmpty())
        <p class="text-center py-10 text-[#6B5B6E]">No orders have been placed yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-xl shadow-md border border-[#E8DFD3]">
                <thead>
                    <tr class="bg-[#F5EFE6] text-left">
                        <th class="p-3">Order ID</th>
                        <th class="p-3">Customer</th>
                        <th class="p-3">Cake</th>
                        <th class="p-3">Total (Rs.)</th>
                        <th class="p-3">Payment Method</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Placed On</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr class="border-b hover:bg-[#E8D9EC]/40">
                        <td class="p-3">{{ $order->id }}</td>
                        <td class="p-3">{{ $order->user->name ?? 'Deleted User' }}</td>
                        <td class="p-3">
                            <ul class="list-disc pl-5">
                                @foreach($order->items as $item)
                                    <li>{{ $item->cake?->name ?? 'Deleted Cake' }} (x{{ $item->quantity }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-3">{{ $order->total_price ?? $order->total }}</td>
                        <td class="p-3">{{ ucfirst($order->payment_method) }}</td>
                        <td class="p-3">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-200 text-yellow-800',
                                    'completed' => 'bg-green-200 text-green-800',
                                    'cancelled' => 'bg-red-200 text-red-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-200 text-gray-800' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-3">{{ $order->created_at->format('d M, Y h:i A') }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.viewOrder', $order->id) }}" 
                               class="px-3 py-1 bg-[#A27CA8] text-white rounded-lg hover:bg-[#8f6698]">
                               View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>

@endsection
