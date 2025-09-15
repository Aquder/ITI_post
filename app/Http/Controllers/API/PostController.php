<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = PostResource::collection(Post::with('category', 'comments')->latest()->paginate(5));

        return response()->json([
            'success' => true,
            'message' => 'Posts retrieved successfully',
            'data'    => $posts
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'body'         => 'required|string',
            'image'        => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'date_publish' => 'required|date',
            'category_id'  => 'required|exists:categories,id',
        ]);

        $imageName = null;
        if ($request->hasFile("image")) {
            $image = $request->file("image");
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path("posts/img/"), $imageName);
        }

        $post = Post::create([
            'title'        => $request->title,
            'body'         => $request->body,
            'image'        => $imageName,
            'date_publish' => $request->date_publish,
            'category_id'  => $request->category_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data'    => new PostResource($post)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $post = Post::with('category', 'comments')->find($id);

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'Post not found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post retrieved successfully',
            'data'    => new PostResource($post)
        ], 200);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'Post not found'], 404);
        }

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'body'         => 'required|string',
            'image'        => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'date_publish' => 'required|date',
            'category_id'  => 'required|exists:categories,id',
        ]);

        $imageName = $post->image;
        if ($request->hasFile("image")) {
            if (!empty($post->image) && File::exists(public_path("posts/img/" . $post->image))) {
                File::delete(public_path("posts/img/" . $post->image));
            }
            $image = $request->file("image");
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path("posts/img/"), $imageName);
        }

        $post->update([
            'title'        => $request->title,
            'body'         => $request->body,
            'image'        => $imageName,
            'date_publish' => $request->date_publish,
            'category_id'  => $request->category_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data'    => new PostResource($post)
        ], 200);
    }

    public function destroy($id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'Post not found'], 404);
        }

        if (!empty($post->image) && File::exists(public_path("posts/img/" . $post->image))) {
            File::delete(public_path("posts/img/" . $post->image));
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ], 200);
    }
}
