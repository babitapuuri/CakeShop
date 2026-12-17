<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-[#F5EFE6] text-[#4A3947]">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-xl hidden md:block border-r border-[#E8DFD3]">
        <div class="p-6 border-b border-[#E8DFD3]">
            <h1 class="text-2xl font-bold" style="color:#A27CA8;">Admin Panel</h1>
            <p class="text-sm mt-1" style="color:#7A6C7F;">Sweet Delight Cake Shop</p>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.dashboard') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Dashboard
            </a>

            <a href="{{ route('admin.cakes') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.cakes') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Manage Cakes
            </a>

            <a href="{{ route('admin.Categories') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.addCategories') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Categories
            </a>

            <a href="{{ route('admin.orderspage') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.orderspage') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Orders
            </a>
            <a href="{{ route('admin.reviewspage') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.reviewspage') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Reviews
            </a>

            <a href="{{ route('admin.inquiriespage') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.inquiries') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Cake Inquiries
            </a>

            <a href="{{ route('admin.contactus') }}"
               class="block px-4 py-2 rounded transition 
               hover:bg-[#E8D9EC]
               {{ request()->routeIs('admin.contactus') ? 'bg-[#D9C2E9] font-semibold' : '' }}">
               Contact Messages
            </a>

            <form action="{{ route('admin.logout') }}" method="GET">
                <button class="w-full text-left px-4 py-2 rounded transition 
                        text-red-600 hover:bg-red-100">
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOP BAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center border-b border-[#E8DFD3]">
            <div class="text-xl font-semibold" style="color:#6B5B6E;">
                @yield('title')
            </div>

            <div class="flex items-center gap-4">
                <span style="color:#6B5B6E;">
                    Admin: <strong>{{ Auth::guard('admin')->user()->name }}</strong>
                </span>

                <img src="https://ui-avatars.com/api/?name={{ Auth::guard('admin')->user()->name }}&background=C8A2C8&color=fff"
                     class="w-10 h-10 rounded-full shadow" alt="Admin Avatar">
            </div>
        </header>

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
                        <!-- PAGE CONTENT AREA -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>


    </div>
</div>

@yield('scripts')
<script>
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
</body>
</html>
