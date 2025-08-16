<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        file_put_contents('x-api-key.txt', $request->header('x-api-key'));
        if ($request->hasHeader('x-api-key')) {
            if ($request->header('x-api-key') == "i9u99tt4-f0w6-71w7-8394-y968t02516r11") {//env('MIX_API_KEY')
                return $next($request);
            }
        }
        return response()->json(trans('all.message.invalid_api_key'), 400);
    }
}
