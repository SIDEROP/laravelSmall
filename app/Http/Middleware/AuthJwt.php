<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthJwt
{

    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (!$user = JWTAuth::parseToken()->authenticate()) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Unauthorized: User not authenticated',
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized: Invalid or missing token',
                'error' => $e->getMessage(),
            ], 401);
        }

        $request->merge(['user' => $user]);

        return $next($request);
    }
}
