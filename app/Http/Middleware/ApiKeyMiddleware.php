<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     * Проверяет наличие статического API ключа в заголовках запроса.
     * Поддерживаемые заголовки: X-API-KEY, Authorization ("ApiKey <key>" или "Bearer <key>").
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('X-API-KEY');

        if (empty($header)) {
            $authHeader = $request->header('Authorization');
            if (!empty($authHeader)) {
                // поддерживаем форматы "ApiKey <key>" и "Bearer <key>"
                if (str_starts_with($authHeader, 'ApiKey ') || str_starts_with($authHeader, 'Bearer ')) {
                    $header = preg_replace('/^\w+\s+/', '', $authHeader);
                } else {
                    $header = $authHeader;
                }
            }
        }

        $expected = env('API_KEY');

        if (empty($expected)) {
            return response()->json(['message' => 'Server API key not configured.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        if (empty($header) || !hash_equals($expected, $header)) {
            return response()->json(['message' => 'Unauthorized. Invalid API key.'], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}

