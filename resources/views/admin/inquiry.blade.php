@extends('layouts.adminApp')
@section('title', 'Chat with Customer')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow border border-[#E8DFD3]">

    <h2 class="text-2xl font-bold text-[#A27CA8] mb-4">
        Chat with {{ $inquiry->user->name }}
    </h2>

    <p class="text-sm mb-3 text-[#6B5B6E]">
        Cake: <span class="font-semibold">{{ $inquiry->cake->name ?? 'N/A' }}</span>
    </p>

    <!-- Messages Box -->
    <div class="h-[500px] overflow-y-auto p-4 bg-[#F5EFE6] rounded-lg space-y-4">

        @foreach($messages as $msg)
            <div class="flex {{ $msg->is_admin ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%] p-3 rounded-xl shadow
                    {{ $msg->is_admin ? 'bg-[#A27CA8] text-white' : 'bg-white border border-[#E8DFD3]' }}">

                    <p>{{ $msg->message }}</p>

                    <p class="text-xs mt-1 opacity-70 text-right">
                        {{ $msg->created_at->format('h:i A') }}
                        @if(!$msg->is_admin)
                            • {{ $msg->user->name ?? 'Customer' }}
                        @endif
                    </p>
                </div>
            </div>
        @endforeach

    </div>

    <!-- Message Form -->
    <form action="{{ route('admin.sendMessage', $inquiry->id) }}" method="POST" class="mt-4 flex gap-3">
        @csrf
        <input type="text" name="message" class="flex-1 border p-3 rounded-lg"
               placeholder="Type your message..." required>
        <button class="px-5 py-2 bg-[#A27CA8] text-white rounded-lg hover:bg-[#8f6698]">
            Send
        </button>
    </form>

</div>

@endsection
