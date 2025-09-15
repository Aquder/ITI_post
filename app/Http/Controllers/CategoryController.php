<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller {
    public function index() {

        $Categories = Category::paginate( 10 );
        return view( 'Categories.index', compact( 'Categories' ) );
    }


    public function create() {
        return view( 'Categories.create');
    }


    public function edit( Category $Category ) {
        return view( 'Categories.edit', compact('Category' ) );
    }

    public function store( Request $request ) {

        $validated = $request->validate( [
            'name'=>'required|string|max:255',

        ] );

        Category::create( $validated );
        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }


    public function update( Request $request, Category $Category ) {

        $validated = $request->validate( [
            'name'=>'required|string|max:255',

        ] );


        $Category->update( $validated );
        return redirect()->route('categories.index')->with('success','updated Category successfully');
    }
    public function destroy( Request $request, Category $Category ) {

        $Category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }



}

