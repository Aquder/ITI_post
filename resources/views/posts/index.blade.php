@extends('layouts.dashboard')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Posts Management</h1>
        <a href="{{ route('posts.create') }}"
           class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-2 rounded-lg shadow hover:scale-105 transition">
            + Add New Post
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 text-sm uppercase tracking-wider">
                    <th class="px-6 py-4 text-left">Title</th>
                    <th class="px-6 py-4 text-left">Body</th>
                    <th class="px-6 py-4 text-left">Image</th>
                    <th class="px-6 py-4 text-left">Category</th>
                    <th class="px-6 py-4 text-left">Date</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <!-- Title -->
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $post->title }}
                        </td>

                        <!-- Body (truncate long text) -->
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Illuminate\Support\Str::limit($post->body, 50, '...') }}
                        </td>

                        <!-- Image -->
                        <td class="px-6 py-4">
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}"
                                     class="w-16 h-16 rounded-lg object-cover border"
                                     alt="Post Image">
                            @else
                                <span class="text-gray-400 italic">No Image</span>
                            @endif
                        </td>

                        <!-- Category -->
                        <td class="px-6 py-4 text-gray-700">
                            {{ $post->category->name ?? 'Uncategorized' }}
                        </td>

                        <!-- Date -->
                        <td class="px-6 py-4 text-gray-600">
                            {{ $post->date_publish }}
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-center space-x-3">
                            <a href="{{ route('posts.show', $post) }}"
                               class="bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded-md text-sm shadow">
                                Show
                            </a>
                            <a href="{{ route('posts.edit', $post) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-sm shadow">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure you want to delete this post?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm shadow">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">
                            No posts available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $posts->links('pagination::tailwind') }}
    </div>
@endsection
