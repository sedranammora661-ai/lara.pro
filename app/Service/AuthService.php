<?php

namespace App\Service;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $user->portfolio()->create([
            'title' => $user->name . ' Portfolio',
            'slug' => Str::slug($user->name . '-' . Str::random(6)),
            'job_title' => null,
            'bio' => null,
            'phone' => null,
            'linkedin' => null,
            'website' => null,
            'github' => null,
            'location' => null,
            'is_published' => false,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'success' => true,
            'message' => 'Registered successfully.',
            'errors' => null,
            'data' => [
                'user' => $user->load('portfolio'),
                'token' => $token,
                'token_type' => 'Bearer',
            ],
            'status' => 201,
        ];
    }

    public function login(array $data): array
    {
        $user = User::query()->where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'errors' => [
                    'email' => ['The provided credentials are incorrect.'],
                ],
                'data' => null,
                'status' => 401,
            ];
        }

        if (!$user->portfolio) {
            $user->portfolio()->create([
                'title' => $user->name . ' Portfolio',
                'slug' => Str::slug($user->name . '-' . $user->id),
                'job_title' => null,
                'bio' => null,
                'phone' => null,
                'linkedin' => null,
                'website' => null,
                'github' => null,
                'location' => null,
                'is_published' => false,
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'success' => true,
            'message' => 'Logged in successfully.',
            'errors' => null,
            'data' => [
                'user' => $user->load('portfolio'),
                'token' => $token,
                'token_type' => 'Bearer',
            ],
            'status' => 200,
        ];
    }

    public function me(User $user): array
    {
        return [
            'success' => true,
            'message' => 'User fetched successfully.',
            'errors' => null,
            'data' => $user->load('portfolio'),
            'status' => 200,
        ];
    }

    public function logout(User $user): array
    {
        $user->currentAccessToken()?->delete();

        return [
            'success' => false,
            'message' => 'Logged out successfully.',
            'errors' => null,
            'data' => null,
            'status' => 404,
        ];
    }
}
