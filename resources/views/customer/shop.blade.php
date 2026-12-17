@extends('layouts.app')

@section('title','Shop')
@section('content')

<section class="bg-gradient-to-r from-purple-300 to-purple-400 text-white py-16 px-6 md:px-16 rounded-b-3xl relative overflow-hidden">
    <h1 class="text-4xl md:text-5xl font-bold mb-3">Our Cakes Collection</h1>
    <p class="text-lg md:text-xl mb-6">Taste happiness in every bite — fresh, soft, and made with love.</p>
    <div class="absolute -top-10 -right-10 w-60 h-60 bg-white/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-white/20 rounded-full blur-3xl"></div>
</section>
<section class="py-12 px-6 md:px-16">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
        <div class="col-span-1 bg-beige-100 bg-[#F3EDE4] p-6 rounded-2xl shadow-md h-fit sticky top-24">
            <h3 class="text-xl font-bold text-purple-700 mb-4">Search</h3>
            <input 
                type="text" 
                id="searchInput" 
                placeholder="Search cakes..." 
                class="w-full p-3 rounded-lg border border-purple-200 focus:ring focus:ring-purple-300"
                onkeyup="applyFilters()"
            >
            <h3 class="text-xl font-bold text-purple-700 mt-8 mb-4">Categories</h3>

            <div class="space-y-2">
                <button onclick="filterCategory('All')" class="filter-btn bg-purple-100 text-purple-700 px-3 py-2 rounded-lg w-full text-left hover:bg-purple-200">All</button>
                @foreach($categories as $category)
                <button onclick="filterCategory('{{ $category->category_name }}')" class="filter-btn bg-purple-100 text-purple-700 px-3 py-2 rounded-lg w-full text-left hover:bg-purple-200">
                    {{ $category->category_name }}
                </button>
                @endforeach
            </div>
            <h3 class="text-xl font-bold text-purple-700 mt-8 mb-4">Price</h3>

            <input type="range" id="priceRange" min="0" max="5000" value="5000" class="w-full"
                oninput="updatePriceLabel(); applyFilters();">

            <p class="text-purple-700 font-medium mt-2">Max: Rs <span id="priceLabel">5000</span></p>

        </div>

        {{-- RIGHT SIDE PRODUCT GRID --}}
        <div class="col-span-1 md:col-span-3">

            <div id="products" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

                @foreach($cakes as $cake)
                <div 
                    class="cake-card bg-white rounded-2xl shadow-lg overflow-hidden p-4 text-center transition hover:scale-105 hover:shadow-xl"
                    data-category="{{ $cake->category->category_name }}"
                    data-price="{{ $cake->price }}"
                    data-name="{{ strtolower($cake->name) }}"
                >
                    <img 
                        src="{{ asset('uploads/cakeImages/'.$cake->image )}}"
                        class="w-full h-48 object-cover rounded-xl"
                    >

                    {{-- Cake Title --}}
                    <h3 class="font-semibold text-lg text-purple-800 mt-3">{{ $cake->name }}</h3>

                    {{-- Description --}}
                    <p class="text-gray-500 text-sm my-2">{{ $cake->description }}</p>

                    {{-- Price --}}
                    <span class="text-purple-600 font-bold text-lg">Rs {{ $cake->price }}</span>

                    {{-- Button --}}
                    <a href="{{ route('account.showcake',$cake->id) }}" 
                       class="block mt-3 bg-purple-500 hover:bg-purple-600 text-white py-2 rounded-lg font-medium transition">
                       View Cake
                    </a>
                </div>
                @endforeach

            </div>

        </div>
    </div>
</section>

@endsection

@section('scripts')
{{-- FILTERING SCRIPT --}}
<script>
let selectedCategory = "All";

function filterCategory(category) {
    selectedCategory = category;
    applyFilters();
}

function updatePriceLabel() {
    document.getElementById("priceLabel").innerText = document.getElementById("priceRange").value;
}

function applyFilters() {
    const searchValue = document.getElementById("searchInput").value.toLowerCase();
    const maxPrice = parseInt(document.getElementById("priceRange").value);

    document.querySelectorAll('.cake-card').forEach(card => {

        const name = card.dataset.name;
        const category = card.dataset.category;
        const price = parseInt(card.dataset.price);
        console.log(name); 
        const matchSearch = name.includes(searchValue);
        const matchCategory = (selectedCategory === 'All' || selectedCategory.toLowerCase() === category.toLowerCase(   ));
        console.log(matchCategory);
        const matchPrice = (price <= maxPrice);

        if (matchSearch && matchCategory && matchPrice) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
</script>

@endsection