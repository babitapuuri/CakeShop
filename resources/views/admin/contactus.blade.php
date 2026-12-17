@extends('layouts.adminApp')
@section('title', 'Contact Messages')

@section('content')

<h1 class="text-2xl font-bold mb-6" style="color:#A27CA8;">Contact Messages</h1>

<div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3]">

    @if ($messages->isEmpty())
        <p class="text-center py-10 text-[#6B5B6E]">No contact messages received yet.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-[#F5EFE6] border-b border-[#E8DFD3]">
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Subject</th>
                    <th class="p-3 text-left">Message</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($messages as $msg)
                <tr class="border-b border-[#E8DFD3] hover:bg-[#E8D9EC]/40">
                    <td class="p-3">{{ $msg->name }}</td>
                    <td class="p-3">{{ $msg->email }}</td>
                    <td class="p-3">{{ $msg->subject }}</td>
                    <td class="p-3">{{ $msg->message }}</td>

                    <td class="p-3 text-center">
                        <form method="POST" action="{{  }}">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    @endif

</div>

@endsection
