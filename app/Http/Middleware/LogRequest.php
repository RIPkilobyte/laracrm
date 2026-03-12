<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('REQUEST', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'headers' => $request->headers->all(),
            'input' => $request->except(['password', 'password_confirmation']),
        ]);

        $response = $next($request);

        Log::info('RESPONSE', [
            'status' => $response->status(),
            'content' => substr($response->getContent(), 0, 500),
        ]);

        return $response;
    }
}
