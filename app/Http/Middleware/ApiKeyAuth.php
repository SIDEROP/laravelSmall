<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = env('API_KEY');

        $requestKey = $request->header('X-API-KEY') ?? $request->query('api_key');

        if (!$requestKey || $requestKey !== $apiKey) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized: Invalid API Key',
            ], 401);
        }

        return $next($request);
    }
}
