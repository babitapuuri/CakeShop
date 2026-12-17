@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F7F2EA] py-12">

    <!-- === Cake Main Container === -->
    <div class="max-w-6xl mx-auto bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg p-10 
                grid grid-cols-1 md:grid-cols-2 gap-10 border border-[#ECE3FF]">

        {{-- Cake Image --}}
        <div class="relative group">
            <img src="{{ asset('uploads/cakeImages/'.$cake->image) }}"
                class="rounded-2xl shadow-lg w-full h-[420px] object-cover transform group-hover:scale-105 transition duration-500">

            <div class="absolute bottom-4 left-4 bg-black/40 text-white text-sm px-3 py-1 rounded-full backdrop-blur">
                {{ $cake->category->category_name ?? 'Cake' }}
            </div>
        </div>

        {{-- Cake Details --}}
        <div class="flex flex-col justify-between">

            <div>
                <h1 class="text-4xl font-extrabold text-[#2E2B26] leading-tight drop-shadow-sm">
                    {{ $cake->name }}
                </h1>

                {{-- Stars --}}
                @php
                    $avgRating = $cake->reviews->avg('rating') ?? 0;
                @endphp

                <div class="flex items-center mt-3">
                    @for($i=1; $i<=5; $i++)
                        <span class="{{ $i <= $avgRating ? 'text-yellow-400' : 'text-gray-300' }} text-xl">★</span>
                    @endfor
                    <span class="ml-2 text-sm text-[#6F6A63]">({{ number_format($avgRating,1) }}/5)</span>
                </div>

                <p class="mt-4 text-lg text-[#6F6A63] leading-relaxed">
                    {{ $cake->description }}
                </p>
            </div>

            <div>
                <p class="text-4xl font-bold text-[#C5A3FF] mt-6">Rs. {{ $cake->price }}</p>

                {{-- Add to Cart + Inquiry --}}
                <div class="mt-6 flex gap-4">

                    <form action="{{ route('account.addToCart', $cake->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-7 py-3 bg-gradient-to-r from-[#C5A3FF] to-[#B38AFF] 
                                   hover:opacity-90 text-white font-semibold rounded-xl shadow-lg transition">
                            Add to Cart
                        </button>
                    </form>

                    <a href="{{ route('account.startChat', $cake->id) }}"
                        class="px-7 py-3 bg-white border border-[#E5D1FF] hover:bg-[#F4EBFF] 
                               text-[#2E2B26] font-semibold rounded-xl shadow transition">
                        Inquiry
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- DIVIDER --}}
    <div class="my-16 flex justify-center">
        <div class="h-1 w-40 bg-[#E5D1FF] rounded-full"></div>
    </div>

    <!-- === Reviews Section === -->
    <div class="max-w-5xl mx-auto">

        <h2 class="text-3xl font-bold mb-6 text-[#2E2B26]">Reviews</h2>

        @if($cake->reviews?->count())
            @foreach($cake->reviews as $review)
                <div class="bg-white rounded-2xl shadow p-6 mb-4 border border-[#E8DFFF]">

                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-[#2E2B26]">
                            {{ $review->customer->name }}
                        </p>

                        {{-- Stars --}}
                        <div class="flex">
                            @for($i=1; $i<=5; $i++)
                                <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                            @endfor
                        </div>
                    </div>

                    <p class="mt-3 text-[#6F6A63] leading-relaxed">{{ $review->comment }}</p>
                    <p class="text-xs text-[#6F6A63] mt-2">{{ $review->created_at->diffForHumans() }}</p>

                </div>
            @endforeach
        @else
            <p class="text-[#6F6A63]">No reviews yet. Be the first!</p>
        @endif

        {{-- Add Review --}}
        @auth
        <div class="bg-white p-6 rounded-2xl shadow border border-[#E8DFFF] mt-8">
            <h3 class="text-xl font-semibold mb-3 text-[#2E2B26]">Leave a Review</h3>

            <form action="{{ route('account.storeReview',$cake->id) }}" method="POST">
                @csrf

                <label class="block mb-2 font-medium text-[#2E2B26]">Rating</label>
                <select name="rating" class="w-full p-3 mb-4 border rounded-lg focus:ring-[#C5A3FF]">
                    <option value="">Choose rating</option>
                    @for($i=1; $i<=5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>

                <textarea name="comment" rows="4"
                    class="w-full p-3 border rounded-lg mb-4 focus:ring-[#C5A3FF]"
                    placeholder="Write your review..."></textarea>

                <button type="submit"
                    class="px-7 py-3 bg-gradient-to-r from-[#C5A3FF] to-[#B38AFF] 
                           hover:opacity-90 text-white font-semibold rounded-xl shadow">
                    Submit Review
                </button>
            </form>
        </div>
        @endauth

    </div>

    {{-- DIVIDER --}}
    <div class="my-16 flex justify-center">
        <div class="h-1 w-40 bg-[#E5D1FF] rounded-full"></div>
    </div>

    <!-- === Related Cakes Section === -->
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold mb-6 text-[#2E2B26]">Similar Cakes</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-7">

            @foreach($relatedCakes as $item)
            <a href="{{ route('account.showcake',$item->id) }}"
                class="bg-white rounded-2xl shadow hover:shadow-xl transform hover:-translate-y-1 
                       transition p-4 border border-[#EEE4FF]">

                <img src="{{ asset('uploads/cakeImages/'.$item->image) }}"
                     class="rounded-xl h-44 w-full object-cover">

                <p class="mt-4 font-semibold text-[#2E2B26]">{{ $item->name }}</p>

                <p class="text-[#C5A3FF] font-bold">Rs. {{ $item->price }}</p>

            </a>
            @endforeach

        </div>
    </div>

</div>
@endsection
