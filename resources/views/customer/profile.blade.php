
@extends('layouts.app')
@section ('title','Profile')
@section('content')
<div class="max-w-5xl mx-auto py-10">

    {{-- PAGE TITLE --}}
    <h1 class="text-3xl font-bold text-[#5A4A6A] mb-8">My Profile</h1>


    {{-- ========================= USER PROFILE CARD ========================= --}}
    <div class="bg-[#F6F0FA] border border-[#E4D7F7] rounded-2xl shadow-lg p-8 mb-10">

        {{-- Avatar Row --}}
        <div class="flex items-center gap-5 mb-6">
            <div class="relative w-20 h-20 rounded-full bg-[#C8B6E8] flex items-center justify-center shadow-inner overflow-hidden">
                @if($user->uimage)
                    <img src="{{ asset('uploads/profile/'.$user->uimage) }}" 
                        alt="Profile Image" class="w-full h-full object-cover">
                @else
                    <span class="text-3xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                @endif

            </div>

            <div>
                <h2 class="text-2xl font-bold text-[#4A415A]">{{ $user->name }}</h2>
                <p class="text-[#7A7286]">{{ $user->email }}</p>
            </div>
        </div>
 
        {{-- UPDATE USER INFO --}}
        <form action="{{ route('account.update-info') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="text-[#4A415A] font-medium">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] bg-white focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                <div>
                    <label class="text-[#4A415A] font-medium">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] bg-white focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                <div>
                    <label class="text-[#4A415A] font-medium">Phone</label>
                    <input type="text" name="phone" value="{{ $user->phone ?? '' }}"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] bg-white focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                <div>
                    <label class="text-[#4A415A] font-medium">Address</label>
                    <input type="text" name="address" value="{{ $user->address ?? '' }}"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] bg-white focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                {{-- Profile Image Upload --}}
                <div class="md:col-span-2">
                    <label class="text-[#4A415A] font-medium">Profile Image</label>
                    <input type="file" name="profile_image" id="profileImageInput" 
                        class="w-full mt-1 p-2 border border-[#D7C8EC] rounded-xl bg-white focus:ring-2 focus:ring-[#BBA4E6]"
                        accept="image/*" >
                    <img id="profileImagePreview" class="mt-3 w-32 h-32 rounded-full object-cover hidden">
                </div>

            </div>

            <div class="mt-7 text-right">
                <button class="px-6 py-3 bg-[#8B6BBE] text-white rounded-xl hover:bg-[#7B5AAD] shadow">
                    Save Changes
                </button>
            </div>
        </form>



    {{-- ========================= CHANGE PASSWORD ========================= --}}
    <div class="bg-white border border-[#E4D7F7] rounded-2xl shadow-md p-8 mb-10">
        <h2 class="text-xl font-bold text-[#5A4A6A] mb-5">Change Password</h2>

        <form action="{{ route('account.update-pass') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="text-[#4A415A] font-medium">Current Password</label>
                    <input type="password" name="current_password"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                <div>
                    <label class="text-[#4A415A] font-medium">New Password</label>
                    <input type="password" name="new_password"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

                <div>
                    <label class="text-[#4A415A] font-medium">Confirm Password</label>
                    <input type="password" name="new_password_confirmation"
                        class="w-full mt-1 p-3 rounded-xl border border-[#D7C8EC] focus:ring-2 focus:ring-[#BBA4E6]">
                </div>

            </div>

            <div class="text-right mt-7">
                <button class="px-6 py-3 bg-[#C8B6E8] text-[#4A415A] rounded-xl hover:bg-[#B9A7DB] shadow">
                    Update Password
                </button>
            </div>
        </form>
    </div>




    {{-- ========================= USER CART SUMMARY ========================= --}}
    <div class="bg-[#F8F6FF] border border-[#E1D8F7] rounded-2xl shadow-md p-8 mb-10">
        <h2 class="text-2xl font-bold text-[#5A4A6A] mb-6">My Cart</h2>

        @if($cartItems->count())
            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl border border-[#E4D7F7]">
                        <div>
                            <p class="font-semibold text-[#4A415A]">{{ $item->cake->name }}</p>
                            <p class="text-sm text-[#7A7286]">Qty: {{ $item->quantity }}</p>
                        </div>

                        <span class="font-bold text-[#8B6BBE]">${{ $item->cake->price * $item->quantity }}</span>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('account.cart') }}"
               class="block mt-5 bg-[#8B6BBE] text-white text-center py-3 rounded-xl hover:bg-[#7B5AAD]">
               Go to Cart
            </a>
        @else
            <p class="text-[#7A7286]">Your cart is empty.</p>
        @endif
    </div>




    {{-- ========================= USER ORDERS ========================= --}}
    <div class="bg-white border border-[#E4D7F7] rounded-2xl shadow-md p-8 mb-10">
        <h2 class="text-2xl font-bold text-[#5A4A6A] mb-6">My Orders</h2>

        @if($orders->count())
            <div class="space-y-5">
                @foreach($orders as $order)
                    <div class="bg-[#F6F0FA] p-5 rounded-xl border border-[#E4D7F7]">
                        <div class="flex justify-between">
                            <p class="font-semibold text-[#4A415A]">Order #{{ $order->id }}</p>
                            <span class="text-sm text-[#7A7286]">{{ $order->created_at->format('d M Y') }}</span>
                        </div>

                        <p class="text-[#6F6680] mt-2">
                            Total: <span class="font-bold">Rs.{{ $order->total }}</span> 
                        </p>
                        <p class="text-[#6F6680] mt-2">
                         <span class="font-bold">{{ $order->payment_method }}</span> 
                        </p>
                        <a href="{{ route('account.myOrders') }}"
                           class="inline-block mt-3 px-4 py-2 bg-[#C8B6E8] rounded-xl text-[#4A415A] hover:bg-[#B9A7DB]">
                           View Details
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-[#7A7286]">You haven't placed any orders yet.</p>
        @endif
    </div>

</div>
@endsection

