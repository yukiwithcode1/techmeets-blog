<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Log;

class ProductService
{
    // 「商品の倉庫番をください」(DI)
    public function __construct(
        private ProductRepository $productRepository
    ) {
    }

    // 商品を登録する段取り
    public function createProduct(array $data)
    {
        $product = $this->productRepository->create($data);
        Log::info('商品を登録しました', ['product_id' => $product->id]);
        return $product;
    }

    // 商品を書き換える段取り
    public function updateProduct(Product $product, array $data)
    {
        $product = $this->productRepository->update($product, $data);
        Log::info('商品を更新しました', ['product_id' => $product->id]);
        return $product;
    }

    // 商品を消す段取り
    public function deleteProduct(Product $product)
    {
        $productId = $product->id;
        $this->productRepository->delete($product);
        Log::info('商品を削除しました', ['product_id' => $productId]);
    }
}
