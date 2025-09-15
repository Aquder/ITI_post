@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <!-- Post Card -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}"
                 alt="Post Image"
                 class="w-full h-96 object-cover">
        @endif
        <div class="p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>
            <p class="text-gray-700 leading-relaxed">{{ $post->body }}</p>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Comments</h2>

        <!-- Add Comment -->
        @auth
            <form action="{{ route('comments.store') }}" method="POST" class="mb-6">
                @csrf
                <div class="flex items-center space-x-3">
                    <input type="text" name="content"
                           placeholder="Write your comment..."
                           class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                        Post
                    </button>
                </div>
                @error('content')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </form>
        @else
            <p class="text-gray-600 mb-4">Please <a href="{{ route('login') }}" class="text-blue-600 hover:underline">login</a> to add a comment.</p>
        @endauth

        <!-- All Comments -->
        <div class="space-y-4">
            @forelse($post->comments as $comment)
                <div class="border-b border-gray-200 pb-4">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-800">{{ $comment->user->name }}</span>
                        <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700 mt-2">{{ $comment->content }}</p>

                    <!-- Edit/Delete for Owner -->
                    @auth
                        @if(auth()->id() === $comment->user_id)
                            <div class="flex space-x-3 mt-2">
                                <a href="{{ route('comments.edit', $comment->id) }}"
                                   class="text-sm px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>

                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure?')"
                                            class="text-sm px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-gray-500">No comments yet. Be the first one 🎉</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
