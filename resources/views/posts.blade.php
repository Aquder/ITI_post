@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">

    <header class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Latest Posts</h1>
        <p class="text-gray-600">Read, comment and join the conversations — discover what the community is writing about.</p>
    </header>

    <div class="grid gap-8">
        @foreach($posts as $post)
            <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="md:flex">
                    <!-- Image -->
                    <div class="md:w-1/3 w-full">
                        @if($post->image)
                            <a href="{{ route('single_post', $post->id) }}" class="block h-56 md:h-full">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                     class="w-full h-full object-cover transform hover:scale-105 transition duration-500">
                            </a>
                        @else
                            <a href="{{ route('single_post', $post->id) }}" class="block h-56 md:h-full">
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-600 flex items-center justify-center">
                                    <span class="text-white font-bold">No Image</span>
                                </div>
                            </a>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="md:w-2/3 p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <a href="{{ route('single_post', $post->id) }}" class="text-2xl font-bold text-gray-900 hover:text-blue-600 transition">
                                    {{ $post->title }}
                                </a>
                                <p class="text-sm text-gray-500 mt-1">Published: {{ optional($post->date_publish)->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</p>
                                <p class="text-sm text-gray-500 mt-1">Category: <span class="font-medium text-gray-700">{{ $post->category->name ?? 'Uncategorized' }}</span></p>
                            </div>

                            <div class="text-sm text-gray-500">
                                <!-- small author display -->
                                <p>By <span class="font-medium text-gray-700">{{ optional($post->user)->name ?? 'Author' }}</span></p>
                            </div>
                        </div>

                        <p class="text-gray-700 mt-4 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($post->body, 260, '...') }}
                        </p>

                        <!-- comment input + user's comments -->
                        <div class="mt-5 border-t pt-4">
                            @auth
                                <!-- Comment input -->
                                <form action="{{ route('comments.store') }}" method="POST" class="flex items-start gap-3">
                                    @csrf
                                    <input type="text" name="body" placeholder="Write a comment..."
                                           class="flex-1 border border-gray-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                           required>
<input type="hidden" value="{{$post->id}}"  name="post_id">
                                    <button type="submit" class="ml-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-full shadow hover:scale-105 transition">
                                        Send
                                    </button>
                                </form>

<!-- user's comments (visible by default) -->
                                @php
                                    $userComments = $post->comments->where('user_id', auth()->id());
                                @endphp

                                @if($userComments->isNotEmpty())
                                    <div class="mt-4 space-y-2">
                                        @foreach($userComments as $uc)
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex justify-between items-start shadow-sm">
                                                <div>
                                                    <p class="text-gray-800"><span class="font-semibold">You:
                                                    
                                                    </span> {{ $uc->body }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">{{ $uc->created_at->diffForHumans() }}</p>
                                                </div>
                                                <!-- (optional) small edit link, redirect to full post show to edit there -->
                                                <div class="ml-4">
                                                    <a href="{{ route('single_post', $post->id) }}#comment-{{ $uc->id }}" class="text-sm text-blue-600 hover:underline">Manage</a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <div class="mt-4">
                                    <p class="text-gray-600">To comment, please <a href="{{ route('login') }}" class="text-blue-600 font-medium">Login</a> or <a href="{{ route('register') }}" class="text-blue-600 font-medium">Register</a>.</p>
                                </div>
                            @endauth

                            <!-- toggle show all comments -->
                            <div class="mt-4">
                                <button
                                    onclick="toggleComments({{ $post->id }})"
                                    class="text-sm text-gray-600 hover:text-blue-600 transition flex items-center gap-2">
                                    <svg id="chev-{{ $post->id }}" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                    Show all comments ({{ $post->comments->count() }})
                                </button>

                                <div id="all-comments-{{ $post->id }}" class="mt-3 hidden space-y-3">
                                    @if($post->comments->isEmpty())
                                        <p class="text-gray-500 italic">No comments yet.</p>
                                    @else
                                        @foreach($post->comments as $comment)
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 shadow-sm flex items-start gap-4">
                                                <div class="flex-shrink-0">
                                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                                        {{ strtoupper(substr(optional($comment->user)->name ?? 'G', 0, 1)) }}
                                                    </div>

</div>
                                                <div class="flex-1">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <p class="text-gray-800 font-medium">{{ optional($comment->user)->name ?? 'Guest' }}</p>
                                                            <p class="text-gray-700 mt-1">{{ $comment->body }}</p>
                                                        </div>

                                                        <div class="text-xs text-gray-400">
                                                            <p>{{ $comment->created_at->diffForHumans() }}</p>
                                                        </div>
                                                    </div>

                                                    {{-- If this comment belongs to auth user we can show small actions inline --}}
                                                    @if(auth()->check() && $comment->user_id === auth()->id())
                                                        <div class="mt-2 flex gap-2">
                                                            <a href="{{ route('comments.edit', $comment->id) }}" class="text-sm text-yellow-500 hover:underline">Edit</a>
                                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?')" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-sm text-red-600 hover:underline">Delete</button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div> <!-- end content -->
                </div> <!-- end md:flex -->
            </article>
        @endforeach
    </div>

    <!-- pagination -->
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
</div>

{{-- Toggle script --}}
<script>
    function toggleComments(postId) {
        const el = document.getElementById('all-comments-' + postId);
        const chevron = document.getElementById('chev-' + postId);
        if (!el) return;
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            chevron.classList.add('rotate-180');
            // scroll to comments smoothly
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            el.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    }
</script>
@endsection
