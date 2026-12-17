@extends('layouts.adminApp')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    <!-- DASHBOARD HEADER -->
    <div>
        <h1 class="text-3xl font-bold text-[#A27CA8]">Admin Dashboard</h1>
        <p class="mt-1 text-[#6B5B6E]">Overview & insights for your cake shop</p>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="p-6 rounded-xl shadow-lg bg-[#F5EFE6] border-l-4 border-[#C8A2C8]">
            <h3 class="text-sm font-medium text-[#6B5B6E]">Total Cakes</h3>
            <p id="totalCakes" class="text-3xl font-bold text-[#4A3947]">{{ $totalCakes ?? 0 }}</p>
        </div>
        <div class="p-6 rounded-xl shadow-lg bg-[#F5EFE6] border-l-4 border-[#BFA5E2]">
            <h3 class="text-sm font-medium text-[#6B5B6E]">Categories</h3>
            <p id="totalCategories" class="text-3xl font-bold text-[#4A3947]">{{ $totalCategories ?? 0 }}</p>
        </div>
        <div class="p-6 rounded-xl shadow-lg bg-[#F5EFE6] border-l-4 border-[#D8C4E5]">
            <h3 class="text-sm font-medium text-[#6B5B6E]">Reviews</h3>
            <p id="totalReviews" class="text-3xl font-bold text-[#4A3947]">{{ $totalReviews ?? 0 }}</p>
        </div>
        <div class="p-6 rounded-xl shadow-lg bg-[#F5EFE6] border-l-4 border-[#E6D8CE]">
            <h3 class="text-sm font-medium text-[#6B5B6E]">Inquiries</h3>
            <p id="totalInquiries" class="text-3xl font-bold text-[#4A3947]">{{ $totalInquiries ?? 0 }}</p>
        </div>
    </div>
<div class="max-w-7xl mx-auto py-10 px-4">
<h1 class="text-3xl font-bold text-[#5C4B8A] mb-8">Admin Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">

    <!-- New Messages Section -->
    <div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3]">
        <h2 class="text-2xl font-semibold mb-4 text-[#3A2E4E]">New Messages</h2>

        @if($inquiries->isEmpty())
            <p class="text-[#6B5B6E]">No new messages.</p>
        @else
            <ul class="space-y-3">
                @foreach($inquiries as $inq)
                    <li>
                        <a href="{{ route('admin.showchat', $inq->id) }}"
                           class="flex justify-between items-center p-3 rounded-lg border border-[#E8DFD3] hover:bg-[#F5EFE6]">
                            <div>
                                <p class="font-semibold text-[#A27CA8]">{{ $inq->user->name }}</p>
                                <p class="text-sm text-[#6B5B6E]">
                                    {{ $inq->lastMessage->message ?? 'No messages yet' }}
                                </p>
                            </div>
                            <span class="text-xs text-[#6B5B6E]">
                                {{ $inq->updated_at->diffForHumans() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <!-- Orders Section -->
    <div class="bg-white rounded-xl shadow p-6 border border-[#E8DFD3]">
        <h2 class="text-2xl font-semibold mb-4 text-[#3A2E4E]">Recent Orders</h2>

        @if($orders->isEmpty())
            <p class="text-[#6B5B6E]">No recent orders.</p>
        @else
            <ul class="space-y-3">
                @foreach($orders as $order)
                    <li>
                        <a href="{{ route('admin.viewOrder', $order->id) }}"
                           class="flex justify-between items-center p-3 rounded-lg border border-[#E8DFD3] hover:bg-[#F5EFE6]">
                            <div>
                                <p class="font-semibold text-[#5C4B8A]">Order #{{ $order->id }}</p>
                                <p class="text-sm text-[#6B5B6E]">
                                    {{ $order->user->name ?? 'N/A' }} | Rs. {{ $order->total }}
                                </p>
                            </div>
                            <span class="text-xs text-[#6B5B6E]">
                                {{ ucfirst($order->status) }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

</div>

</div>


    <!-- CHARTS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold text-[#A27CA8] mb-4">Recent Cake Orders</h2>
            <canvas id="ordersChart" class="w-full h-64"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold text-[#7E6A94] mb-4">Reviews Trend</h2>
            <canvas id="reviewsChart" class="w-full h-64"></canvas>
        </div>
    </div>

    <!-- ACTIVITY FEED -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold text-[#8A7C94] mb-4">Recent Activity</h2>
    <ul id="activityFeed">
        @foreach($activities as $act)
            <li class="p-2 border border-[#E8DFD3] rounded">{{ $act }}</li>
        @endforeach
    </ul>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ordersLabels = {!! json_encode($recentOrders->pluck('created_at')->map(fn($d) => $d->format('M d'))) !!};
const ordersData = {!! json_encode($recentOrders->pluck('total')) !!};

const reviewsData = {!! json_encode(array_values($reviewsChartData->toArray())) !!};
const reviewsLabels = {!! json_encode(array_keys($reviewsChartData->toArray())) !!};

const ordersChart = new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: {
        labels: ordersLabels,
        datasets: [{
            label: 'Orders',
            data: ordersData,
            backgroundColor: '#C8A2C8'
        }]
    },
    options: { responsive:true, plugins:{legend:{display:false}} }
});

const reviewsChart = new Chart(document.getElementById('reviewsChart'), {
    type: 'doughnut',
    data: {
        labels: reviewsLabels,
        datasets: [{
            label: 'Reviews',
            data: reviewsData,
            backgroundColor: ['#E6D8CE','#BFA5E2','#C7B6D8','#8F79A3','#A27CA8']
        }]
    },
    options: { responsive:true }
});
</script>

@endsection
