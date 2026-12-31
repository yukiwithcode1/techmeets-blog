<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    // 商品を全部出す
    public function getAll()
    {
        return Product::all();
    }

    // 番号で1件出す(なければ404)
    public function findById(int $id)
    {
        return Product::findOrFail($id);
    }

    // 新しい商品をしまう
    public function create(array $data)
    {
        $product = new Product();
        $this->fill($product, $data);
        $product->save();
        return $product;
    }

    // 商品を書き換える
    public function update(Product $product, array $data)
    {
        $this->fill($product, $data);
        $product->save();
        return $product;
    }

    // 商品を消す
    public function delete(Product $product)
    {
        return $product->delete();
    }

    // 入力を商品の欄に詰める(create と update で共通)
    private function fill(Product $product, array $data)
    {
        $product->name = $data['name'];
        $product->price = $data['price'];
        $product->description = $data['description'];
        $product->stock = $data['stock'];
        $product->category = $data['category'];
    }
}
