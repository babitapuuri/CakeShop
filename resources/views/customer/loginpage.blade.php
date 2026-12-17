<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Luna's Cakery</title>
    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-[#F6EDE4]">

{{-- FULL SCREEN SPLIT LAYOUT --}}
<div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

    {{-- LEFT SIDE (IMAGE / BRANDING) --}}
    <div class="hidden md:flex items-center justify-center bg-gradient-to-br from-[#C7B8EA] to-[#AFA2D9]">
        <h1 class="text-white text-5xl font-extrabold drop-shadow-lg">
            Luna’s Cakery
        </h1>
    </div>

    {{-- RIGHT SIDE (FORM) --}}
    <div class="flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md bg-white/70 backdrop-blur-xl p-8 rounded-2xl shadow-xl border border-[#E8DFFF]">

            <h2 class="text-3xl font-bold text-center text-[#6B4FA3] mb-8">Login</h2>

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

            <form method="POST" action="{{ route('account.login') }}">
                @csrf

                {{-- EMAIL --}}
                <label class="block mb-2 text-[#5A5550]">Email</label>
                <input type="email" name="email" required
                    class="w-full p-3 mb-4 rounded-lg border focus:ring-2 focus:ring-[#C7B8EA] focus:outline-none text-[#5A5550]" 
                    placeholder="Enter your email">

                {{-- PASSWORD --}}
                <label class="block mb-2 text-[#5A5550]">Password</label>
                <input type="password" name="password" required
                    class="w-full p-3 mb-6 rounded-lg border focus:ring-2 focus:ring-[#C7B8EA] focus:outline-none text-[#5A5550]" 
                    placeholder="Enter password">

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full bg-[#8B75CE] hover:bg-[#6B4FA3] text-white font-semibold py-3 rounded-lg transition">
                    Login
                </button>

                <p class="text-center mt-5 text-[#5A5550]">
                    Don't have an account?
                    <a href="{{ route('account.registerpage') }}" class="text-[#6B4FA3] font-semibold hover:underline">
                        Register
                    </a>
                </p>

            </form>
        </div>

    </div>
</div>

</body>
</html>
