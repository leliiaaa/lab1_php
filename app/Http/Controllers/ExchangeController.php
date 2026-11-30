<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ExchangeController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'service' => 'BookSwap',
            'timestamp' => now(),
        ], 200);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'platform' => 'BookSwap',
            'data' => [
                'total_books' => 3,
                'available_for_swap' => 2,
                'completed_exchanges' => 14,
            ],
        ], 200);
    }
}
