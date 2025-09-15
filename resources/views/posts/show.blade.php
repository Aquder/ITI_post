@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Post Card -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden mb-10">
        <!-- Image -->
        @if($post->image)
            <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}"
                 class="w-full h-96 object-cover">
        @else
            <div class="w-full h-96 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                <span class="text-4xl text-white font-bold">No Image</span>
            </div>
        @endif

        <!-- Post Content -->
        <div class="p-8">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $post->title }}</h1>
            <p class="text-gray-600 text-sm mb-6">
                Published on <span class="font-medium">{{ $post->date_publish }}</span>
                in <span class="text-blue-600 font-medium">{{ $post->category->name ?? 'Uncategorized' }}</span>
            </p>

            <p class="text-lg leading-relaxed text-gray-800">{{ $post->body }}</p>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="bg-white shadow-xl rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-6 border-b pb-3">Comments ({{ $post->comments->count() }})</h2>

        @forelse($post->comments as $comment)
            <div class="flex items-start space-x-4 mb-6">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($comment->user->name ?? 'G', 0, 1)) }}
                    </div>
                </div>

                <!-- Comment Card -->
                <div class="flex-1 bg-gray-50 border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-gray-700 mb-2">{{ $comment->body }}</p>
                    <p class="text-sm text-gray-500">
                        By <span class="font-semibold text-blue-600">{{ $comment->user->name ?? 'Guest' }}</span>
                        • {{ $comment->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-gray-500 italic">No comments yet. Be the first to comment!</p>
        @endforelse
    </div>


</div>
@endsection
