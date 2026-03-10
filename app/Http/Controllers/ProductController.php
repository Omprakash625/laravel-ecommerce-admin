<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{

    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }


    public function create()
    {
        return view('admin.products.create');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($image = $request->file('image')) {

            
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $image->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success','Product updated successfully');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($image = $request->file('image')) {
            $data['image'] = $image->store('products','public');
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success','Product created successfully');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success','Product deleted successfully');
    }
}