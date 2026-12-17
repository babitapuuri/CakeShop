@extends('layouts.app')

@section('title', 'About Us')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-gradient-to-r from-[#C7B8EA] to-[#AFA2D9] text-white py-20 px-6 md:px-20 rounded-b-3xl shadow-lg">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">About Luna's shop</h1>
    <p class="text-lg md:text-xl max-w-3xl">
        At Luna's Cakery, every cake tells a story—  
        a story of celebration, love, and unforgettable moments.
    </p>
</section>

{{-- STORY SECTION --}}
<section class="py-16 px-6 md:px-20">
    <div class="grid md:grid-cols-2 gap-12 items-center">

        <div>
            <h2 class="text-3xl font-bold text-[#6B4FA3] mb-4">Our Story</h2>
            <p class="text-[#5A5550] leading-relaxed mb-4">
                Started as a small home bakery, Luna's Cakery has grown into a beloved cake shop
                known for premium quality, fresh ingredients, and delightful flavors.
            </p>
            <p class="text-[#5A5550] leading-relaxed">
                Every cake is handcrafted daily, ensuring softness, richness, and a taste that keeps
                customers coming back for more.
            </p>
        </div>

        <div>
            <img src="{{ asset('uploads/cakeImages/cakeimage2.jpeg') }}"
                 class="rounded-xl shadow-lg"
                 alt="Cake Image">
        </div>

    </div>
</section>

{{-- WHY CHOOSE US --}}
<section class="py-16 px-6 md:px-20 bg-[#F6EDE4] rounded-xl mt-10 shadow-inner">
    <h2 class="text-3xl font-bold text-[#6B4FA3] text-center mb-10">Why Choose Us?</h2>

    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8 text-center">

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold text-lg mb-2 text-[#6B4FA3]">Fresh Everyday</h4>
            <p class="text-[#7A746D] text-sm">We bake every cake daily using premium ingredients.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold text-lg mb-2 text-[#6B4FA3]">Custom Designs</h4>
            <p class="text-[#7A746D] text-sm">Your imagination, our creation. Custom cakes for any event.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold text-lg mb-2 text-[#6B4FA3]">Fast Delivery</h4>
            <p class="text-[#7A746D] text-sm">Delivered fresh to your doorstep with care.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold text-lg mb-2 text-[#6B4FA3]">Affordable Pricing</h4>
            <p class="text-[#7A746D] text-sm">Premium quality cakes at the best prices.</p>
        </div>

    </div>
</section>

@endsection
