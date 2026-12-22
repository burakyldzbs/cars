<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class MetricsController extends Controller
{
    public function index(): Response
    {
        $requests = Cache::get('metrics:requests', 0);

        $totalDuration = Cache::get('metrics:duration:total', 0);

        $lastDuration = Cache::get('metrics:duration:last', 0);

        $metrics = "# HELP cars_auction_app_up Application status\n";
        $metrics .= "# TYPE cars_auction_app_up gauge\n";
        $metrics .= "cars_auction_app_up 1\n\n";

        $metrics .= "# HELP cars_auction_http_requests_total Total HTTP requests\n";
        $metrics .= "# TYPE cars_auction_http_requests_total counter\n";
        $metrics .= "cars_auction_http_requests_total {$requests}\n\n";

        $metrics .= "# HELP cars_auction_http_requests_by_status_total HTTP requests by status code\n";
        $metrics .= "# TYPE cars_auction_http_requests_by_status_total counter\n";

        $statusCodes = [
            200, 201, 204, 301, 302,
            400, 401, 403, 404, 422, 429,
            500, 502, 503,
        ];

        foreach ($statusCodes as $status) {
            $count = Cache::get('metrics:status:' . $status, 0);

            $metrics .= "cars_auction_http_requests_by_status_total{status=\"{$status}\"} {$count}\n";
        }

        $metrics .= "\n# HELP cars_auction_http_request_duration_seconds_sum Total response time in seconds\n";
        $metrics .= "# TYPE cars_auction_http_request_duration_seconds_sum counter\n";
        $metrics .= "cars_auction_http_request_duration_seconds_sum {$totalDuration}\n";

        $metrics .= "\n# HELP cars_auction_http_request_duration_seconds_last Last response time in seconds\n";
        $metrics .= "# TYPE cars_auction_http_request_duration_seconds_last gauge\n";
        $metrics .= "cars_auction_http_request_duration_seconds_last {$lastDuration}\n";

        return response($metrics, 200)
            ->header('Content-Type', 'text/plain; version=0.0.4; charset=utf-8');
    }
}
