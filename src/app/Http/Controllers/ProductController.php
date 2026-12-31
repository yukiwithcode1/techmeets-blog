<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 倉庫番と段取り係をください(DI)
    public function __construct(
        private ProductRepository $productRepository,
        private ProductService $productService
    ) {
    }

    public function index()
    {
        $products = $this->productRepository->getAll();
        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $this->productService->createProduct($validated);
        return redirect('/products');
    }

    public function show($id)
    {
        $product = $this->productRepository->findById($id);
        return view('products.show', ['product' => $product]);
    }

    public function edit($id)
    {
        $product = $this->productRepository->findById($id);
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validateProduct($request);
        $product = $this->productRepository->findById($id);
        $this->productService->updateProduct($product, $validated);
        return redirect('/products/' . $product->id);
    }

    public function destroy($id)
    {
        $product = $this->productRepository->findById($id);
        $this->productService->deleteProduct($product);
        return redirect('/products');
    }

    // 入力チェック(store と update で共通)
    private function validateProduct(Request $request)
    {
        return $request->validate([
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
    }
}
