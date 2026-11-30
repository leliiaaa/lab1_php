<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckReaderToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && ! $request->hasHeader('X-Reader-Token')) {
            return response()->json([
                'status' => 'access_denied',
                'message' => 'Відхилено: відсутній обов\'язковий заголовок X-Reader-Token.',
            ], 403);
        }

        $response = $next($request);

        $response->headers->set('X-BookSwap-Policy', 'Verified');

        return $response;
    }
}
