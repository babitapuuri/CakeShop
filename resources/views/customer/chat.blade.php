@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto my-10 bg-[#F7EFE5] p-6 rounded-xl shadow-lg">

    <h2 class="text-2xl font-bold text-[#6E4B8B] mb-4">
        Inquiry: {{ $inquiry->subject }}
    </h2>

    <!-- Chat Messages -->
    <div id="chat-box"
         class="h-96 overflow-y-auto p-4 bg-white rounded-lg border border-[#E3DFFD] mb-4 space-y-4">

        @foreach($messages as $msg)
            @if($msg->is_admin)
                <!-- Admin Message -->
                <div class="flex justify-start">
                    <div class="max-w-xs bg-[#E3DFFD] text-[#6E4B8B] p-3 rounded-lg shadow">
                        <strong>Admin:</strong><br>
                        {{ $msg->message }}
                        <div class="text-xs text-gray-500 mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @else
                <!-- Customer Message -->
                <div class="flex justify-end">
                    <div class="max-w-xs bg-[#C2A5F6] text-white p-3 rounded-lg shadow">
                        {{ $msg->message }}
                        <div class="text-xs text-purple-200 mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Send Message -->
    <form id="sendMessage" method="POST" action="{{ route('account.sendMessage', $inquiry->id) }}">
        @csrf
        <div class="flex gap-3">
            <input type="text" name="message"
                   placeholder="Type your message..."
                   class="flex-1 p-3 border border-[#C2A5F6] rounded-lg focus:ring-[#9F82F3] focus:border-[#9F82F3]">

            <button class="bg-[#9F82F3] text-white px-5 py-3 rounded-lg hover:bg-[#7A5EA7] transition">
                Send
            </button>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
    window.inquiryId = {{ $inquiry->id }};
</script>


@endsection