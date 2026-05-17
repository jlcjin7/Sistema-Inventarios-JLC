<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Verificar si el usuario tiene al menos un rol asignado en el sistema
        $hasAccess = Auth::user()->roles()->exists();

        if (!$hasAccess) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'username' => 'No tienes permisos para acceder a esta área.',
            ]);
        }

        return $next($request);
    }
}
