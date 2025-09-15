<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::cursorPaginate(20);
        return response()->json($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'photo' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'price' => 'required',
            'content' => 'required',
            'description' => 'required',
            'rating' => 'nullable',
        ]);

        if ($request->hasFile('photo')) {
            $name = time() . '_' . $request->file('photo')->getClientOriginalName();
            $path = $request->file('photo')->storeAs('productPhotos', $name, 'public');
        } else {
            // Agar fayl yuborilmagan bo'lsa, URL saqlash
            $path = $request->photo;
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'photo' => $path,
            'price' => $request->price,
            'content' => $request->content,
            'description' => $request->description,
            'rating' => $request->rating,
        ]);

        return response()->json($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
