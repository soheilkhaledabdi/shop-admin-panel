<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Traits\BaseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    use BaseApiResponse;

    public function Logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->success(null, 'Logout', 'Logged out successfully');
    }

    public function Login(LoginRequest $request): JsonResponse
    {
        try {
            $user = User::query()
                ->select('id', 'email', 'password')
                ->where('email', $request->input('email'))
                ->first();

            if (! $user || ! Hash::check($request->input('password'), $user->password)) {
                return $this->failed(null, 'Invalid', 'Invalid credentials', 401);
            }

            $token = $user->createToken('token_base_name')->plainTextToken;

            return $this->success($token, 'Login', 'Login successful');
        } catch (Throwable $exception) {
            return $this->failed($exception->getMessage(), 'Error', 'Error form server');
        }
    }

    public function Register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = User::query()->create($request->validated());
            $token = $user->createToken('token_base_name')->plainTextToken;

            return $this->success($token, 'Registration', 'Registration successful', 201);
        } catch (Throwable $exception) {
            return $this->failed($exception->getMessage(), 'Error', 'Error form server');
        }
    }
}
