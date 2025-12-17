<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    
    
    /*public function handle($request, Closure $next, $level)
{
    if (!auth()->check() || !auth()->user()->hasSubscription($level)) {
        abort(403, 'Upgrade your subscription to access this feature.');
    }

    return $next($request);
}*/

}
