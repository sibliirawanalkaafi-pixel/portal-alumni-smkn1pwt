<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePersonalEmailBound
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->needsPersonalEmailBinding()) {
            if (! $request->routeIs('portal.bind-email.*') && ! $request->routeIs('logout')) {
                return redirect()->route('portal.bind-email.show');
            }
        }

        return $next($request);
    }
}
