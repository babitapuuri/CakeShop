@extends('layouts.adminApp')
@section('title', 'Customer Reviews')

@section('content')

<h1 class="text-2xl font-bold mb-6" style="color:#A27CA8;">Customer Reviews</h1>

<div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3]">

    @if ($reviews->isEmpty())
        <p class="text-center py-10 text-[#6B5B6E]">No reviews yet.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-[#F5EFE6] text-left border-b border-[#E8DFD3]">
                    <th class="p-3">User</th>
                    <th class="p-3">Cake</th>
                    <th class="p-3">Rating</th>
                    <th class="p-3">Review</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reviews as $review)
                <tr class="border-b border-[#E8DFD3] hover:bg-[#E8D9EC]/40">
                    <td class="p-3">{{ $review->customer->name }}</td>
                    <td class="p-3">{{ $review->cake->name }}</td>
                    <td class="p-3 font-semibold text-yellow-600">{{ $review->rating }} ★</td>
                    <td class="p-3">{{ $review->comment }}</td>

                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('admin.deleteReview',$review->id) }}">
                            @csrf
                            @method('DELETE')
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
