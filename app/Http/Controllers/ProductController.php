<?php

namespace App\Http\Controllers;


use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['category', 'max_price', 'min_price', 'sort']);
        $products = $this->service->getAllProducts($filters);

        return response()->json($products);
    }

    public function show($id)
    {

        $showProduct = $this->service->getProductById($id);

        return response()->json($showProduct);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string'



        ]);

        $product = $this->service->createProduct($data);
        return response()->json(
            [

                "status" => 1,
                "message" => "Product created successfully",
                'data' => $product


            ],
            201
        );
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'  => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'stock' => 'sometimes|integer|min:0',
            'category' => 'required|string'
        ]);

        $product = $this->service->updateProduct($id, $data);
        return response()->json(
            [
                "status" => 1,
                "message" => "Product updated successfully",
                "product" => $product

            ],
            201
        );
    }

    public function destroy($id)
    {
        $this->service->deleteProduct($id);
        return response()->json([
            'status' => 1,
            'message' => 'Product is deleted successfully'
        ]);
    }
}
