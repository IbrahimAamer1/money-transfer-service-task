<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Resources\UserResource;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    /**
     * POST /api/users
     *
     * Create a new user. Returns 201 with the user resource.
     */
    public function store(CreateUserRequest $request): JsonResponse
    {
        $user = $this->userRepository->create($request->validated());

        return response()->json(new UserResource($user), 201);
    }

    /**
     * GET /api/users/{id}
     *
     * Retrieve a user with their accounts.
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return response()->json(new UserResource($user));
    }
}
