<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required',
            'description' => 'required',
            'stock' => 'required',
            'category' => 'required|max:255',
        ], [
            'name.required' => '商品名を入れてください',
            'price.required' => '値段を入れてください',
            'description.required' => '説明を入れてください',
            'stock.required' => '在庫数を入れてください',
            'category.required' => 'カテゴリを入れてください',
        ]);
        $product = new Product();
        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->description = $request->input('description');
        $product->stock = $request->input('stock');
        $product->category = $request->input('category');
        $product->save();
        return redirect('/products');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', ['product' => $product]);
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required',
            'description' => 'required',
            'stock' => 'required',
            'category' => 'required|max:255',
        ], [
            'name.required' => '商品名を入れてください',
            'price.required' => '値段を入れてください',
            'description.required' => '説明を入れてください',
            'stock.required' => '在庫数を入れてください',
            'category.required' => 'カテゴリを入れてください',
        ]);
        $product = Product::findOrFail($id);
        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->description = $request->input('description');
        $product->stock = $request->input('stock');
        $product->category = $request->input('category');
        $product->save();
        return redirect('/products/' . $product->id);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect('/products');
    }
}