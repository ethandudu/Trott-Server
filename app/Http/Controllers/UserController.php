<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class UserController
{
    public function apiAuthenticate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'api_token' => 'required|string|length:60'
        ]);

        $user = User::where('api_token', $validated['api_token'])->first();
        if (!$user) {
            return response()->json(['message' => 'Invalid API token'], 401);
        }
        return response()->json(['message' => 'Authenticated', 'refresh_token' => $user->refresh_token], 200);
    }
}
