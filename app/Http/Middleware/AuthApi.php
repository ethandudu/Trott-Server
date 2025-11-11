<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthApi
{
    public function handle($request, Closure $next)
    {
        $token = $request->header('Authorization') ?? $request->input('api_token');

        // Vérifie le format Bearer ou token brut
        if ($token && str_starts_with($token, 'Bearer ')) {
            $token = substr($token, 7);
        }

        if (!$token) {
            return response()->json(['error' => 'Aucun token fourni'], 401);
        }

        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json(['error' => 'Token invalide'], 401);
        }

        $request->setUserResolver(fn() => $user);
        return $next($request);
    }
}
