<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // dd($roles);
        // Pastikan $roles berupa array
        $roles = is_array($roles) ? $roles : explode(',', $roles);

        if (!in_array(auth()->user()->role_user, $roles)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }

}
