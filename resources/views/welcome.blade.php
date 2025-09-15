<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - ITI Interships</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600">ITI Interships</a>
            <div class="space-x-6">
                <a href="{{ route('posts-page') }}" class="text-gray-700 hover:text-blue-600 font-medium">All Posts</a>
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>

                @auth
                    <span class="text-gray-900 font-semibold">Hello, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="text-red-600 hover:text-red-800 font-medium ml-2">Logout</button>
                    </form>
                    @if (auht()->role == 'admin')
                        <a href="{{ route('dashboard') }}"
                            class="text-gray-700 hover:text-blue-600 font-medium">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Login</a>
                    <a href="{{ route('register') }}"
                        class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>


    <section class="relative bg-gray-900 text-white">
        <div class="relative max-w-4xl mx-auto text-center py-32">
            <h1 class="text-5xl font-bold mb-6">Share Your Thoughts with the World</h1>
            <p class="text-lg mb-8">A simple platform where you can post, comment, and connect with others.</p>
            <a href="{{ route('posts.index') }}"
                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg text-white shadow-lg text-lg font-medium">Explore
                Posts</a>
        </div>
    </section>

    <section class="max-w-7xl mx-auto py-20 px-6 grid md:grid-cols-3 gap-10 text-center">
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
            <h3 class="text-xl font-semibold mb-2">see all Posts</h3>
            <p class="text-gray-600">Write and share your own posts with the community in just seconds.</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
            <h3 class="text-xl font-semibold mb-2">Add Comments</h3>
            <p class="text-gray-600">Engage with posts by leaving comments and starting conversations.</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
            <h3 class="text-xl font-semibold mb-2">Join Community</h3>
            <p class="text-gray-600">Be part of an open community and discover new ideas from others.</p>
        </div>
    </section>



    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 text-center py-6 ">
        <p>© 2025 <span class="font-bold text-white">ITI Interships</span>. All rights reserved.</p>
    </footer>

</body>

</html>
