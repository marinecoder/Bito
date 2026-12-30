<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProcessAutoRoi
{
    /**
     * Handle an incoming request.
     * Throttled to run at most once per 60 seconds across web requests.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Use Cache lock to throttle execution to once every 60 seconds site-wide
        if (Cache::add('auto_roi_running', true, 60)) {
            app()->terminating(function () {
                try {
                    app(\App\Http\Controllers\AutoTaskController::class)->autotopup();
                } catch (\Throwable $e) {
                    Log::error('Auto ROI Middleware Execution Error: ' . $e->getMessage());
                }
            });
        }

        return $next($request);
    }
}
