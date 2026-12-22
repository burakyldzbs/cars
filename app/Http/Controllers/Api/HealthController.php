<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function check(): JsonResponse
    {
        try {
            DB::connection()->getPdo();

            return response()->json([
                'success' => true,
                'status' => 'healthy',
                'database' => 'connected',
                'message' => 'Application is running.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'status' => 'unhealthy',
                'database' => 'disconnected',
                'message' => 'Database connection failed.',
            ], 503);
        }
    }
}
