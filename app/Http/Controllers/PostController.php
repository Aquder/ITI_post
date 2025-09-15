<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller {
    public function index() {

        $posts = Post::with( 'category' )->latest()->paginate( 10 );
        return view( 'posts.index', compact( 'posts' ) );
    }


    public function create() {
        $categories = Category::all();
        return view( 'posts.create', compact( 'categories' ) );
    }


    public function edit( Post $post ) {
        $categories = Category::all();
        return view( 'posts.edit', compact( 'categories', 'post' ) );
    }


    public function show( Post $post ) {
        return view( 'posts.show', compact('post' ));
    }


    public function store( Request $request ) {

        $validated = $request->validate( [
            'title'=>'required|string|max:255',
            'body'=>'required|string',
            'image'=>'nullable|image|mimes:png,jpg,jpeg|max:2045',
            'date_publish'=>'required|date',
            'category_id'=>'required|exists:categories,id'
        ] );
        if ( $request->hasFile( 'image' ) ) {
            $validated[ 'image' ] = $request->file( 'image' )->store( 'posts', 'public' );
        }
        Post::create( $validated );
        return redirect()->route('posts.index')->with('success', 'Post added successfully.');
    }


    public function update( Request $request, Post $post ) {

        $validated = $request->validate( [
            'title'=>'required|string|max:255',
            'body'=>'required|string',
            'image'=>'nullable|image|mimes:png,jpg,jpeg|max:2045',
            'date_publish'=>'required|date',
            'category_id'=>'required|exists:categories,id'
        ] );

        if ($request->hasFile('image')) {
            $validated['image']=$request->file('image')->store('posts','public');
        }
        $post->update( $validated );
        return redirect()->route('posts.index')->with('success','updated post successfully');
    }
    public function destroy( Request $request, Post $post ) {

        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }



}

