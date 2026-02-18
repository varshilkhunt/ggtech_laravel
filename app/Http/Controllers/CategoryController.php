<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product; 


class CategoryController extends Controller
{
  


        

        public function index()
    {
        $categories = Category::with('products')->get();
        return view('category.index', compact('categories'));   
    }


    public function create() {
        return view('category.create');
    }

    public function store(Request $request) {
        Category::create(['name' => $request->name]);
        return redirect()->route('categories.index');
    }

    public function edit($id) {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, $id) {
        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);
        return redirect()->route('categories.index');
    }

    public function destroy($id) {
        Category::findOrFail($id)->delete();
        return back();
    }

    public function products($id)
        {
            $category = Category::with('products')->findOrFail($id);
            return view('category.product_cat', compact('category'));
        }
            
}

