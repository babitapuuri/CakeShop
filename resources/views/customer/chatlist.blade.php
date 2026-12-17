@extends('layouts.app')

@section('title', 'My Chats')

@section('content')
<div class="max-w-3xl mx-auto mt-10">

    <h2 class="text-3xl font-bold text-[#5A4A66] mb-6">My Chats</h2>

    @forelse($inquiries as $inq)
        <a href="{{ route('account.showchat', $inq->id) }}"
           class="block bg-[#F8F3FF] border border-[#E3D8F5] hover:bg-[#F0E8FF]
                  rounded-xl p-4 mb-3 shadow transition">

            <div class="flex justify-between">
                <p class="font-semibold text-[#4D3F5A]">{{ $inq->subject }}</p>
                <p class="text-sm text-[#857A96]">{{ $inq->created_at->diffForHumans() }}</p>
            </div>

            <p class="text-sm text-[#6F657A] mt-1">
                {{ optional($inq->messages->first())->message ?? 'No messages yet' }}
            </p>
        </a>

    @empty
        <p class="text-[#6F657A]">No chats found.</p>
    @endforelse
</div>
@endsection
