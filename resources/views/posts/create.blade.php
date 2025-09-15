@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Title</label>
            <input type="text" name="title" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300" required>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Body</label>
            <textarea name="body" rows="5" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300" required></textarea>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Image</label>
            <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Category</label>
            <select name="category_id" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Publish Date</label>
            <input type="date" name="date_publish" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
        </div>

        <button type="submit"
            class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-2 rounded-lg shadow hover:scale-105 transition">
            Save Post
        </button>
    </form>
</div>
@endsection
