@extends('layouts.app')

@section('title','Home')

@section('content')
{{-- ================= HERO SECTION WITH BACKGROUND VIDEO ================= --}}


<section class="relative rounded-b-3xl overflow-hidden">

    <div class="relative w-full h-[380px] md:h-[450px] overflow-hidden">
        <video autoplay loop muted playsinline
               class="absolute inset-0 w-full h-full object-cover brightness-90">
            <source src="{{ asset('uploads/bgVid/bgvid.mp4') }}" type="video/mp4">
        </video>

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-r from-purple-900/50 to-purple-500/40"></div>

        {{-- Text Content --}}
        <div class="absolute top-1/2 left-10 transform -translate-y-1/2 text-white max-w-xl z-10">
            <h1 class="text-4xl md:text-6xl font-bold drop-shadow-lg">
                Welcome to Luna's Cakery
            </h1>

            <p class="mt-4 text-lg md:text-2xl drop-shadow-lg">
                Where every slice is made with love & magic ✨
            </p>
        </div>

    </div>

</section>




{{-- ================= FEATURED PRODUCTS ================= --}}
<section class="py-16 px-6 md:px-16 bg-[#FFF9F3]">
    <h2 class="text-3xl font-bold text-purple-700 mb-10 text-center">Our Best Sellers</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">


        @foreach ($items as $cake)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl hover:scale-[1.03] transition">
            <img src="{{ asset('uploads/cakeImages/'.$cake->image)}}" class="w-full h-48 object-cover">

            <div class="p-4 text-center">
                <h3 class="font-semibold text-lg">{{ $cake->name }}</h3>
                <p class="text-gray-500 text-sm my-2">{{ $cake->category->category_name }}</p>

                <span class="text-purple-600 font-bold text-lg">Rs. {{ $cake->price }}</span>

                <a href="{{ route('account.showcake',$cake->id) }}"
                    class="block mt-4 bg-purple-500 hover:bg-purple-600 text-white py-2 rounded-lg transition">
                    View
                </a>
            </div>
        </div>
        @endforeach

    </div>
</section>




{{-- ================= TESTIMONIALS ================= --}}
<section class="py-16 px-6 md:px-16 bg-[#FFF3F6] mt-10">
    <h2 class="text-3xl font-bold text-pink-600 mb-10 text-center">
        What Our Customers Say
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="bg-white shadow p-6 rounded-xl">
            <p class="text-gray-600 italic mb-4">
                “The best cakes in the city! So soft, fresh and beautifully decorated.”
            </p>
            <h4 class="font-bold text-purple-700">— Emily</h4>
        </div>

        <div class="bg-white shadow p-6 rounded-xl">
            <p class="text-gray-600 italic mb-4">
                “Delivered on time for my birthday party. Everyone loved it!”
            </p>
            <h4 class="font-bold text-purple-700">— Roshni</h4>
        </div>

        <div class="bg-white shadow p-6 rounded-xl">
            <p class="text-gray-600 italic mb-4">
                “Amazing flavors and beautiful presentation. Highly recommended!”
            </p>
            <h4 class="font-bold text-purple-700">— Aayush</h4>
        </div>

    </div>
</section>
{{-- ================= WHY CHOOSE US ================= --}}
<section class="py-16 px-6 md:px-16">

    <h2 class="text-3xl font-bold text-purple-700 mb-10 text-center">
        Why Choose Luna's Bakery?
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="bg-white p-8 shadow rounded-xl text-center">
            <div class="text-5xl mb-4">🎂</div>
            <h3 class="font-bold text-lg mb-2 text-purple-600">Freshly Baked Daily</h3>
            <p class="text-gray-600">We bake everything fresh each morning using premium ingredients.</p>
        </div>

        <div class="bg-white p-8 shadow rounded-xl text-center">
            <div class="text-5xl mb-4">🚚</div>
            <h3 class="font-bold text-lg mb-2 text-purple-600">Fast Delivery</h3>
            <p class="text-gray-600">Your cake will be at your door quickly and safely.</p>
        </div>

        <div class="bg-white p-8 shadow rounded-xl text-center">
            <div class="text-5xl mb-4">💖</div>
            <h3 class="font-bold text-lg mb-2 text-purple-600">Made with Love</h3>
            <p class="text-gray-600">Every cake is crafted with care by expert bakers.</p>
        </div>

    </div>

</section>




@endsection
