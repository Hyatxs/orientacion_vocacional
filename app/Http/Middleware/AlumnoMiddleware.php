<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AlumnoMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->rango == 2) { // Ajusta este valor según la lógica de roles para alumnos
            return $next($request);
        }
        return redirect('/'); // Redirigir a una página adecuada si no es un alumno
    }
}
