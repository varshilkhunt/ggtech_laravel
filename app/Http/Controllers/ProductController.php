<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;


class ProductController extends Controller
{
    public function index() {
        $products = Product::with('category')->get();
        return view('product.index', compact('products'));
    }

    public function create() {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock'=>'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imageName,
            'category_id' => $request->category_id,
            'stock' => $request->stock,
        ]);


        return redirect()->route('products.index')
            ->with('success', 'Product added successfully');
    }


    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('product.edit', compact('product','categories'));
    }

    public function update(Request $request, $id) {

            $product = Product::findOrFail($id);

           $request->validate([
            'image' => 'nullable|image',
        ]);

        $imageName = $product->image;

         if ($request->hasFile('image')) {

            // Delete old image
            $oldPath = public_path('uploads/' . $product->image);

            if (!empty($product->image) && file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads'), $imageName);
        }
        
        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imageName,
            'category_id' => $request->category_id,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy($id) {
    

         $product = Product::findOrFail($id);

        $imagePath = public_path('uploads/' . $product->image);

        if (!empty($product->image) && file_exists($imagePath)) {
            unlink($imagePath);
        }

            $product->delete();

            return redirect()->back()->with('success', 'Product deleted successfully!');
            }
}

