<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class isLoginMiddleware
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

            return $next($request);
        }

        return redirect('/login');
    }
}
