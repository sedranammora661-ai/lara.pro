<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resource\UserResource;
use App\Service\AuthService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;


    public function __construct(private AuthService $AuthService)
    {
        $this->AuthService = $AuthService;
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $result = $this->AuthService->register($data);

        if (!$result['success']) {
            return $this->errorResponse($result['message'], $result['errors'], $result['status']);
        }

        $result['data']['user'] = new UserResource($result['data']['user']);

        return $this->successResponse($result['data'], $result['message'], $result['status']
        );
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $result = $this->AuthService->login($data);

        if (!$result['success']) {
            return $this->errorResponse($result['message'], $result['errors'], $result['status']);
        }

        $result['data']['user'] = new UserResource($result['data']['user']);

        return $this->successResponse($result['data'], $result['message'], $result['status']);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $result = $this->AuthService->me($user);

        $result['data'] = new UserResource($result['data']);

        return $this->successResponse($result['data'], $result['message'], $result['status']);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $result = $this->AuthService->logout($user);

        return $this->successResponse($result['data'], $result['message'], $result['status']);
    }
}
