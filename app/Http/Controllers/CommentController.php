<?php

namespace App\Http\Controllers;

use App\Models\comment;
use App\Models\post;
use Illuminate\Http\Request;

class CommentController extends Controller {

    public function store( Request $request ) {
        $validated = $request->validate( [
            'body'=>'required|string',
            'post_id'=>'required|exists:posts,id'
        ] );
        $post = post::findOrFail( $request->post_id );
        $post->comments()->create( [
            'body'=>$request->body,
            'post_id'=>$request->post_id,
                    'user_id' => auth()->id(),


        ] );
        return redirect()->route( 'posts-page' )->with( 'success', 'comment added successfully.' );
    }

    public function update( Request $request, Post $post ) {
        $validated = $request->validate( [
            'body'=>'required|string',
            'post_id'=>'required|exists:posts,id'
        ] );
        $post->comments()->update( $validated );
        return redirect()->route(  'posts-page' )->with( 'success', 'updated comment successfully' );
    }

    public function destroy( Request $request, Post $post ) {
        $post->comments()->delete();
        return redirect()->route(  'posts-page'  )->with( 'success', 'comment deleted successfully.' );
    }

}
