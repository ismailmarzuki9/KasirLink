<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class mid_showuser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // dd($request->user()->role_user);
         // Pastikan $roles berupa array
        $roles = is_array($roles) ? $roles : explode(',', $roles);
        // dd($roles);

        if ( !in_array($request->user()->role_user, $roles)) {

            return redirect('/home');
        }
        return $next($request);

    }
}
