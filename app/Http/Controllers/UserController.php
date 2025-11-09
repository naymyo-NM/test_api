<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAllUsers());
    }

    public function show($id)
    {
        return response()->json($this->service->getUserById($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'phone' => 'required|string',
            'role' => 'nullable|string|in:customer,admin',
            'status' => 'nullable|string|in:active,inactive'

        ]);

        $user = $this->service->createUser($data);

        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $data = $request->only(['name', 'email', 'password', 'phone', 'role']);
        $user = $this->service->updateUser($id, $data);

        return response()->json($user);
    }

    public function destroy($id)
    {
        $this->service->deleteUser($id);
        return response()->json([
            'status' => 1,
            'message' => 'User is deleted successfully'
        ]);
    }
}
