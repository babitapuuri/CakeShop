@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">

    {{-- SUCCESS --}}
    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR --}}
    @if (session('error'))
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="text-3xl font-bold text-[#5C4B8A] mb-6">Your Cart</h1>

    <!-- Cart Items -->
    <div class="space-y-4">
        @forelse($cart->items as $item)
        <div class="flex items-center justify-between bg-[#F7F2FD] p-5 rounded-xl border border-[#E6D7FF]">

            <div class="flex items-center space-x-4">
                <img src="{{ asset('/uploads/cakeImages/'.$item->cake->image) }}"
                     class="w-20 h-20 rounded-lg shadow">

                <div>
                    <h2 class="text-xl font-semibold text-[#3A2E4E]">
                        {{ $item->cake->name }}
                    </h2>
                    <p class="text-[#6F6A63]">Qty: {{ $item->quantity }}</p>
                </div>
            </div>

            <p class="text-lg font-semibold text-[#3A2E4E]">
                Rs. {{ $item->cake->price * $item->quantity }}
            </p>
        </div>
        @empty
        <p class="text-[#6F6A63]">Your cart is empty.</p>
        @endforelse
    </div>

    <!-- Total -->
    <div class="flex justify-between mt-8 p-5 bg-[#EFE8FF] rounded-xl">
        <p class="text-lg font-semibold text-[#3A2E4E]">Total</p>
        <p class="text-lg font-bold text-[#5C4B8A]">Rs. {{ $cart->totalAmount() }}</p>
    </div>

    <!-- Place Order -->
    <button onclick="openOrderPopup()"
        class="mt-6 w-full bg-[#B497D6] hover:bg-[#A282C5] text-white py-3 rounded-xl text-lg">
        Place Order
    </button>

</div>

<!-- ORDER POPUP -->
<div id="orderPopup"
    class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg p-7 rounded-2xl shadow-2xl border border-[#E6D7FF] relative">

        <button onclick="closeOrderPopup()"
            class="absolute top-3 right-3 text-xl text-gray-500 hover:text-gray-800">
            &times;
        </button>

        <h2 class="text-3xl font-bold text-[#5C4B8A] mb-5">
            Complete Your Order
        </h2>

        <form action="{{ route('account.placeOrder') }}" method="POST">
            @csrf

            <!-- Payment -->    
            <label class="block font-semibold text-[#3A2E4E]">
                Payment Method
            </label>

            <select name="payment_method" required
                class="w-full mt-2 p-3 rounded-lg border">
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="eSewa">eSewa</option>
            </select>

            <!-- Location -->
            <label class="block font-semibold text-[#3A2E4E] mt-4">
                Delivery Location
            </label>

            <select name="location" required
                class="w-full mt-2 p-3 rounded-lg border">
                <option value="">Select Location</option>
                <option value="Itahari Bazaar">Itahari Bazaar</option>
                <option value="Itahari Chowk">Itahari Chowk</option>
                <option value="Tarahara">Tarahara</option>
                <option value="Dharan Clock Tower">Dharan Clock Tower</option>
                <option value="Biratnagar Main Road">Biratnagar Main Road</option>
            </select>

            <button
                class="mt-6 w-full bg-[#B497D6] hover:bg-[#A282C5] text-white py-3 rounded-xl">
                Confirm Order
            </button>
        </form>

        <button onclick="closeOrderPopup()"
            class="mt-4 w-full text-[#5C4B8A] underline">
            Cancel
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openOrderPopup() {
    document.getElementById('orderPopup').classList.remove('hidden');
}
function closeOrderPopup() {
    document.getElementById('orderPopup').classList.add('hidden');
}
</script>
@endsection
