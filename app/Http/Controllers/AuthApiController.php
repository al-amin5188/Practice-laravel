<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Info(
 * title="User Management API",
 * version="v1.0.0",
 * description="This is a professional User CRUD API documentation"
 * )
 * * @OA\Server(
 * url="http://localhost:8000",
 * description="Primary API Server"
 * )
 */
class AuthApiController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * @OA\Get(
     * path="/api/users",
     * summary="Get all users list",
     * tags={"Users"},
     * @OA\Response(response=200, description="Successful operation"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function index(): JsonResponse
    {
        $users = $this->authService->getAllUsers();

        return response()->json([
            'success'   => true,
            'data'      => $users
        ], 200);
    }

    /**
     * @OA\Post(
     * path="/api/users",
     * summary="Create a new user",
     * tags={"Users"},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name", "email", "password", "password_confirmation"},
     * @OA\Property(property="name", type="string", example="John Doe"),
     * @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     * @OA\Property(property="password", type="string", format="password", example="secret123"),
     * @OA\Property(property="password_confirmation", type="string", format="password", example="secret123")
     * )
     * ),
     * @OA\Response(response=201, description="User created successfully"),
     * @OA\Response(response=422, description="Validation Error"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function store(StoreAuthRequest $request): JsonResponse
    {
        $user = $this->authService->createUser($request->validated());

        return response()->json([
            'success'   => true,
            'data'      => $user
        ], 201);
    }

    /**
     * @OA\Get(
     * path="/api/users/{id}",
     * summary="Get a single user details",
     * tags={"Users"},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID of the user",
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="User found"),
     * @OA\Response(response=404, description="User not found"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->authService->getUserById($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        return response()->json([
            'success'   => true,
            'data'      => $user
        ], 200);
    }

    /**
     * @OA\Put(
     * path="/api/users/{id}",
     * summary="Update an existing user",
     * tags={"Users"},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string", example="Jane Doe"),
     * @OA\Property(property="email", type="string", format="email", example="jane@example.com")
     * )
     * ),
     * @OA\Response(response=200, description="User updated successfully"),
     * @OA\Response(response=404, description="User not found"),
     * @OA\Response(response=422, description="Validation Error")
     * )
     */
    public function update(int $id, StoreAuthRequest $request): JsonResponse
    {
        // $request->validated() e sudhu matro rules e thaka data gulo asbe
        $user = $this->authService->updateUser($id, $request->validated());

        return response()->json([
            'success'   => true,
            'data'      => $user
        ], 200);
    }

    /**
     * @OA\Delete(
     * path="/api/users/{id}",
     * summary="Delete a user",
     * tags={"Users"},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="User deleted successfully"),
     * @OA\Response(response=404, description="User not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->authService->deleteUser($id);

        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Successfully Deleted User'
        ], 200);
    }
}