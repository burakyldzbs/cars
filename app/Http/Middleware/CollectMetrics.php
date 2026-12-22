<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CollectMetrics
{
    public function handle(Request $request, Closure $next): Response
    {
        // İsteğin başlangıç zamanını al.
        $startTime = microtime(true);

        // İsteği uygulamanın geri kalanına ilet.
        $response = $next($request);

        // Yanıt süresini hesapla.
        $duration = microtime(true) - $startTime;

        // Toplam istek sayısını artır.
        Cache::add('metrics:requests', 0, now()->addYears(10));
        Cache::increment('metrics:requests');

        // HTTP durum koduna göre sayacı artır.
        $statusKey = 'metrics:status:' . $response->getStatusCode();

        Cache::add($statusKey, 0, now()->addYears(10));
        Cache::increment($statusKey);

        // Toplam yanıt süresini biriktir.
        $totalDuration = Cache::get('metrics:duration:total', 0);

        Cache::put(
            'metrics:duration:total',
            $totalDuration + $duration,
            now()->addYears(10)
        );

        // Son isteğin yanıt süresini kaydet.
        Cache::put(
            'metrics:duration:last',
            $duration,
            now()->addYears(10)
        );

        return $response;
    }
}