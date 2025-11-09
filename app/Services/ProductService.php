<?php

namespace App\Services;

use App\Repositories\ProductRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ProductService
{
    protected $productRepo;

    public function __construct(ProductRepositoryInterface $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function getAllProducts($filters = [])
    {
        $filters['min_stock'] = $filters['min_stock'] ?? 1;

        $products = $this->productRepo->all($filters);

        foreach ($products as $product) {
            if ($product->price > 1000) {
                $product->discounted_price = round($product->price * 0.9, 2);
            } else {
                $product->discounted_price = 0;
            }
        }

        return $products;
    }

    public function createProduct(array $data)
    {
        // Example: add custom logic
        if ($data['price'] <= 0) {
            throw new \Exception('Price must be greater than 0');
        }

        if ($data['stock'] < 1) {
            throw new \Exception('Cannot create a product with zero stock.');
        }

        // log::info('Creating new product', $data);

        return $this->productRepo->create($data);
    }

    public function updateProduct($id, array $data)
    {
        if (isset($data['price']) && $data['price'] <= 0) {
            throw new \Exception('Invalid price value.');
        }
        // Example: log updates
        Log::info("Updating product #$id", $data);

        return $this->productRepo->update($id, $data);
    }

    public function getProductById($id)
    {
        return $this->productRepo->find($id);



        // if ($product->price > 1000) {
        //     $product->discounted_price = round($product->discounted_price * 0.9, 2);
        // } else {
        //     $product->discounted_price = $product->price;
        // }


    }





    public function deleteProduct($id)
    {
        return $this->productRepo->delete($id);
    }
}
