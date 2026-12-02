<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('admin.login');
        }

        if ($request->user()->status !== null && $request->user()->status !== 'active') {
            abort(403, 'This account is not active.');
        }

        if (!$request->user()->can('access admin panel')) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
