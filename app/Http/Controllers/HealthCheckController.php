<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HealthCheckController extends Controller
{
    /**
     * Respond with a simple 'ok' status for health checks.
     */
    public function ping(): JsonResponse
    {
        return response()->json(['status' => 'ok']);
    }
}
