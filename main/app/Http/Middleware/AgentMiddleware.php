<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class AgentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            if (Auth::user()->type === 'agent') {
                return $next($request);
            }
        }

        return redirect('/');
    }
}
