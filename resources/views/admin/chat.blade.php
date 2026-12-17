@extends('layouts.adminApp')
@section('title','Customer Chats')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-[#A27CA8]">All Chats</h1>

<div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3] max-h-[500px] overflow-y-auto">

    <h2 class="text-xl font-semibold mb-4 text-[#3A2E4E]">Start Chat with User</h2>

    @foreach($users as $user)
        <div class="flex justify-between items-center p-3 mb-2 rounded-lg border border-[#E8DFD3] hover:bg-[#F5EFE6]">
            <div>
                <p class="font-semibold text-[#A27CA8] text-sm">{{ $user->name }}</p>
                <p class="text-xs text-[#6B5B6E]">{{ $user->email }}</p>
            </div>
            <form action="{{ route('admin.StartChat', $user->id) }}" method="POST">
                @csrf
                <button type="submit" 
                        class="bg-[#A27CA8] hover:bg-[#8F6698] text-white px-3 py-1 rounded-lg text-sm">
                    Chat
                </button>
            </form>
        </div>
    @endforeach

    @if($users->isEmpty())
        <p class="text-[#6B5B6E] text-sm text-center mt-4">No users available.</p>
    @endif

</div>


<h1 class="text-2xl font-bold mt-10 mb-6 text-[#A27CA8]">Existing Chats</h1>

<div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3]">

    @foreach($inquiries as $inq)
        <a href="{{ route('admin.showchat', $inq->id) }}"
           class="block p-4 mb-3 rounded-lg border border-[#E8DFD3] hover:bg-[#F5EFE6]">
            <div class="flex justify-between">
                <div>
                    <p class="font-semibold text-[#A27CA8]">{{ $inq->user->name }}</p>
                    <p class="text-sm text-[#6B5B6E]">{{ $inq->lastMessage->message ?? 'No messages yet' }}</p>
                </div>
                <span class="text-xs text-[#6B5B6E]">
                    {{ $inq->updated_at->diffForHumans() }}
                </span>
            </div>
        </a>
    @endforeach

</div>

@endsection
