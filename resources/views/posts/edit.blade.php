@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Title</label>
            <input type="text" name="title" value="{{ $post->title }}" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300" required>
          @error('title')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Body</label>
            <textarea name="body" rows="5" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300" required>{{ $post->body }}</textarea>
         @error('body')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Image</label>
            @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}" class="w-20 h-20 object-cover rounded mb-2">
            @endif
            <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Category</label>
            <select name="category_id" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $post->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Publish Date</label>

            <input type="date" name="date_publish" value="{{ $post->date_publish }}" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
               @error('date_publish')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="bg-gradient-to-r from-yellow-500 to-orange-600 text-white px-6 py-2 rounded-lg shadow hover:scale-105 transition">
            Update Post
        </button>
    </form>
</div>
@endsection
