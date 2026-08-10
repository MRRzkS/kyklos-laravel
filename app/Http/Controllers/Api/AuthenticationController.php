<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Support\RecordStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Issues the bearer tokens the JSON endpoints expect. Sessions are for the web
 * pages; an API client carries a token instead.
 */
class AuthenticationController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        // One message for every failure: a distinct one would reveal which
        // half of the credentials was wrong.
        if (! $user
            || ! Hash::check($request->validated('password'), $user->password)
            || $user->status !== RecordStatus::ACTIVE) {
            return response()->json([
                'message' => 'Email atau kata sandi tidak cocok dengan data kami.',
            ], 401);
        }

        return response()->json([
            'token' => $user->createToken('api')->plainTextToken,
            'user' => [
                'full_name' => $user->full_name,
                'role' => $user->role?->role_name,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}
