<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Shop | @yield('title')</title>
   
    @vite(['resources/css/app.css','resources/js/app.js'])


</head>
<body class="font-sans antialiased">
    

<nav class="bg-accent px-6 py-4 flex justify-between items-center sticky top-0 z-50 shadow-md">
    <div class="text-white font-bold text-xl tracking-wide">
        Luna's Cakery
    </div>

    <ul class="flex items-center gap-6 text-white font-medium relative">
        <li><a class="hover:text-lavender transition-colors" href="{{ route('account.homepage') }}">Home</a></li>
        <li><a class="hover:text-lavender transition-colors" href="{{ route('account.shoppage') }}">Shop</a></li>
        <li><a class="hover:text-lavender transition-colors" href="{{ route('account.aboutuspage') }}">About</a></li>
        <li><a class="hover:text-lavender transition-colors" href="{{ route('account.contactuspage') }}">Contact</a></li>

        @auth
        <li class="relative">
            <button 
                onclick="toggleUserMenu()" 
                class="hover:text-lavender focus:outline-none transition-colors"
            >
                {{ Auth::user()->name }}
            </button>

            <!-- Dropdown menu -->
            <ul 
                id="userMenu"
                class="hidden absolute right-0 mt-2 w-44 bg-white text-dark rounded-lg shadow-md border border-lavender overflow-hidden"
            >
                <li><a class="block px-4 py-2 hover:bg-lavender transition-colors" href="{{ route('account.profile') }}">Profile</a></li>
                <li><a class="block px-4 py-2 hover:bg-lavender transition-colors" href="{{ route('account.chatlist') }}">Chat</a></li>
                <li><a class="block px-4 py-2 hover:bg-lavender transition-colors" href="{{ route('account.cart') }}">Cart</a></li>
                <li><a class="block px-4 py-2 hover:bg-lavender transition-colors" href="{{ route('account.myOrders') }}">My Orders</a></li>
                <li><a class="block px-4 py-2 hover:bg-lavender transition-colors" href="{{ route('account.logout') }}">Logout</a></li>
            </ul>
        </li>
        @endauth

        @guest
        <li><a class="hover:text-lavender transition-colors" href="{{ route('account.loginpage') }}">Login</a></li>
        @endguest
    </ul>
</nav>


<div class="min-h-screen">
    @if (session('success'))
        <div id="success" 
            class="fixed m-10 top-5 left-5 z-[9999] mb-4 bg-green-100 text-green-700 p-3 rounded shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div id="error" 
            class="fixed m-10 top-5 left-5 z-[9999] mb-4 bg-red-100 text-red-700 p-3 rounded shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>
<footer class="bg-dark text-beige mt-16 pt-12 pb-6">

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6">

        <div>
            <h3 class="text-xl font-bold text-white mb-3">Luna's Cakery</h3>
            <p>Freshly baked cakes delivered with love. Made from the finest ingredients every day.</p>
        </div>

        <div>
            <h4 class="text-lg font-semibold text-white mb-3">Quick Links</h4>
            <ul class="space-y-2">
                <li><a class="hover:text-accent" href="{{ route('account.homepage') }}">Home</a></li>
                <li><a class="hover:text-accent" href="{{ route('account.shoppage')}}">Shop</a></li>
                <li><a class="hover:text-accent" href="{{ route('account.aboutuspage') }}">About Us</a></li>
                <li><a class="hover:text-accent" href="{{ route('account.contactuspage') }}">Contact</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-lg font-semibold text-white mb-3">Contact</h4>
            <p>Email: support@lunaCakery.com</p>
            <p>Phone: +123 456 7890</p>
            <p>Address: Itahari, Nepal</p>
        </div>

    </div>

    <div class="border-t border-gray-700 text-center text-gray-400 mt-10 pt-4">
        © {{ date('Y') }} Luna's Cakery — All rights reserved.
    </div>
</footer>
    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = event.target.closest('button');
            if (!event.target.closest('#userMenu') && !button) {
                menu.classList.add('hidden');
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const flashMessages = [];
            const success = document.getElementById('success');
            const error = document.getElementById('error');
            if (success) flashMessages.push(success);
            if (error) flashMessages.push(error);
            if (flashMessages.length > 0) {
                setTimeout(() => {
                    flashMessages.forEach(msg => {
                        msg.style.transition = 'opacity 0.5s';
                        msg.style.opacity = '0';
                        setTimeout(() => msg.remove(), 500); 
                    });
                }, 2000); 
            }
        });
    </script>
@yield('scripts')
</body>
</html>
