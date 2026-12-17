@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-gradient-to-r from-[#C7B8EA] to-[#AFA2D9] text-white py-20 px-6 md:px-20 rounded-b-3xl shadow-lg">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
    <p class="text-lg md:text-xl max-w-3xl">
        Have a question, a custom cake request, or need help?<br>  
        We're here to make your day sweeter!
    </p>
</section>

{{-- CONTACT SECTION --}}
<section class="py-16 px-6 md:px-20">

    <div class="grid md:grid-cols-2 gap-12">

        {{-- Contact Info --}}
        <div>
            <h2 class="text-3xl font-bold text-[#6B4FA3] mb-6">Get in Touch</h2>

            <p class="text-[#5A5550] mb-4"><strong>Email:</strong> support@lunaCakery.com</p>
            <p class="text-[#5A5550] mb-4"><strong>Phone:</strong> +123 456 7890</p>
            <p class="text-[#5A5550] mb-4"><strong>Address:</strong> Itahari, Nepal</p>

            <p class="text-[#5A5550] mt-6 leading-relaxed">
                Our team responds within 24 hours.  
                We truly appreciate your feedback and suggestions!
            </p>
        </div>

        {{-- Contact Form --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-[#E8DFFF]">
            <h3 class="text-2xl font-bold text-[#6B4FA3] mb-6">Send a Message</h3>

            <form method="POST" action="{{ route('account.contact') }}">
                @csrf

                {{-- Name --}}
                <div class="mb-4">
                    <label class="block mb-1 font-medium text-[#5A5550]">Name</label>
                    <input type="text" name="name"
                           class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-[#C7B8EA] outline-none text-[#5A5550]"
                           placeholder="Your Name"
                           required>
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block mb-1 font-medium text-[#5A5550]">Email</label>
                    <input type="email" name="email"
                           class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-[#C7B8EA] outline-none text-[#5A5550]"
                           placeholder="your@email.com"
                           required>
                </div>

                {{-- Message --}}
                <div class="mb-4">
                    <label class="block mb-1 font-medium text-[#5A5550]">Message</label>
                    <textarea rows="4" name="message"
                              class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-[#C7B8EA] outline-none text-[#5A5550]"
                              placeholder="Write your message..."
                              required></textarea>
                </div>

                {{-- Submit Button --}}
                <button class="bg-[#8B75CE] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#6B4FA3] transition w-full">
                    Send Message
                </button>

            </form>
        </div>

    </div>

</section>

@endsection
