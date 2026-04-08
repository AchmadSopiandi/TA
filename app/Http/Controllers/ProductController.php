<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\product;
use App\Models\brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $category = category::all();
        $brand = brand::all();
        $products = product::with(['category', 'brand'])->get();

        return view('product', compact('products', 'category', 'brand'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric',
            'product_stock' => 'required|integer'
        ]);

        product::create($validateData);

        return redirect()->route('products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function create()
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}