<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::with('images', 'reviews')->paginate(12);
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'reviews'])->findOrFail($id);
        return view('products.show', compact('product'));
    }
    public function create()
    {
        return view('products.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::create($request->all());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }   

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product status updated successfully.');
    }

    public function getActiveProducts()
    {
        return Product::isActive()->get();
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::with('images', 'reviews')
            ->where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->paginate(10);

        return view('products.search', compact('products', 'query'));
    }   

    public function filterByCategory($categoryId)
    {
        $products = Product::with('images', 'reviews')
            ->where('category_id', $categoryId)
            ->paginate(10);

        return view('products.category', compact('products'));
    }

    public function filterByPrice(Request $request)
    {
        $minPrice = $request->input('min_price', 0);
        $maxPrice = $request->input('max_price', 10000);

        $products = Product::with('images', 'reviews')
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->paginate(10);

        return view('products.price_filter', compact('products', 'minPrice', 'maxPrice'));
    }

    public function sortByPrice(Request $request)
    {
        $direction = $request->input('direction', 'asc');

        $products = Product::with('images', 'reviews')
            ->orderBy('price', $direction)
            ->paginate(10);

        return view('products.sort_price', compact('products', 'direction'));
    }





    
}
