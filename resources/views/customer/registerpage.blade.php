<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Luna's Cakery</title>
    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-indigo-50">

{{-- FULL SCREEN SPLIT LAYOUT --}}
<div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

    {{-- LEFT SIDE (BRANDING / IMAGE) --}}
    <div class="hidden md:flex items-center justify-center bg-gradient-to-br from-indigo-400 to-purple-500">
        <h1 class="text-white text-5xl font-extrabold drop-shadow-lg">
            Luna’s Cakery
        </h1>
    </div>

    {{-- RIGHT SIDE (REGISTER FORM) --}}
    <div class="flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md bg-white/70 backdrop-blur-xl p-8 rounded-2xl shadow-xl border border-indigo-200">

            <h2 class="text-3xl font-bold text-center text-indigo-600 mb-8">Create Account</h2>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('account.register') }}">
                @csrf

                {{-- NAME --}}
                <label class="block mb-2 text-gray-700">Full Name</label>
                <input type="text" name="name" required
                    class="w-full p-3 mb-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Enter your full name">

                {{-- EMAIL --}}
                <label class="block mb-2 text-gray-700">Email</label>
                <input type="email" name="email" required
                    class="w-full p-3 mb-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Enter email address">

                {{-- PASSWORD --}}
                <label class="block mb-2 text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="w-full p-3 mb-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Enter password">

                {{-- CONFIRM PASSWORD --}}
                <label class="block mb-2 text-gray-700">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full p-3 mb-6 rounded-lg border focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Confirm password">

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                    Register
                </button>

                {{-- LOGIN LINK --}}
                <p class="text-center mt-5 text-gray-700">
                    Already have an account?
                    <a href="{{ route('account.loginpage') }}" class="text-indigo-600 font-semibold hover:underline">
                        Login
                    </a>
                </p>

            </form>

        </div>
    </div>

</div>

</body>
</html>
