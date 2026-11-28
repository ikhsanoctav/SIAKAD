<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySiakadApiKey
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = env('SIAKAD_API_KEY', 'siakad_ukri_secret_token_2026');

        $providedKey = $request->header('X-API-KEY');

        if (! $providedKey) {
            $bearer = $request->bearerToken();
            if ($bearer) {
                $providedKey = $bearer;
            }
        }

        if (! $providedKey || ! hash_equals($expectedKey, $providedKey)) {
            return new JsonResponse([
                'status' => 'error',
                'code' => 401,
                'message' => 'Unauthorized. Kunci autentikasi API Gateway SIAKAD UKRI tidak valid atau tidak disertakan.',
            ], 401);
        }

        return $next($request);
    }
}
