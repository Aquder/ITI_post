@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-10">

    <!-- Welcome Message -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg rounded-2xl p-8">
        <h1 class="text-3xl font-bold">Welcome Back, {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-lg opacity-90">Here’s an overview of your platform activity.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:shadow-xl transition">
            <h2 class="text-4xl font-bold text-blue-600">{{ $postsCount ?? 0 }}</h2>
            <p class="text-gray-500 mt-2">Total Posts</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:shadow-xl transition">
            <h2 class="text-4xl font-bold text-green-600">{{ $categoriesCount ?? 0 }}</h2>
            <p class="text-gray-500 mt-2">Categories</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:shadow-xl transition">
            <h2 class="text-4xl font-bold text-purple-600">{{ $commentsCount ?? 0 }}</h2>
            <p class="text-gray-500 mt-2">Comments</p>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="bg-white shadow-lg rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📊 Activity Overview</h2>
        <canvas id="activityChart" class="w-full h-64"></canvas>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels ?? ['Jan','Feb','Mar','Apr','May','Jun']) !!},
            datasets: [{
                label: 'Posts',
                data: {!! json_encode($chartPosts ?? [5,10,3,8,15,7]) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            },
            {
                label: 'Comments',
                data: {!! json_encode($chartComments ?? [2,7,4,9,12,6]) !!},
                borderColor: '#9333ea',
                backgroundColor: 'rgba(147,51,234,0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#374151' }
                }
            },
            scales: {
                x: { ticks: { color: '#374151' } },
                y: { ticks: { color: '#374151' } }
            }
        }
    });
</script>
@endsection
