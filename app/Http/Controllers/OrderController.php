<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $service;

    public function __construct(OrderService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAllOrders());
    }

    public function show($id)
    {
        return response()->json($this->service->getOrderById($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|unique:users,id',
            'order_number' => 'required|integer',
            'total_amount' => 'required|integer',
            'discount_amount' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive',
            'payment_method' => 'required|integer'

        ]);

        $user_id = $request->user_id;



        $order = $this->service->createOrder($data, $user_id);

        return response()->json([
            'message' => 'Order is created successfully',
            'data' => $order
        ]);
    }
}
