<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;


class LoginController extends Controller
{

        public function iniciarSesion(Request $request)
        {
            // Validar los datos del formulario
            $this->validate($request, [
                'correo' => 'required|email',
                'matricula' => 'required',
            ]);
    
            // Obtener los datos del formulario
            $correo = $request->input('correo');
            $matricula = $request->input('matricula');
    
            // Buscar al usuario por su correo electrónico y matrícula
            $usuario = Usuario::where('correo', $correo)->where('matricula', $matricula)->first();
    
            if ($usuario) {
                // Autenticar al usuario utilizando su instancia
                Auth::login($usuario);
    
                // Guardar el nombre del usuario en la sesión de autenticación
                $request->session()->put('nombre', $usuario->nombre);
    
                // Redirigir según el rol del usuario
                if ($usuario->rango === 1) {
                    return redirect()->route('admin');
                } elseif ($usuario->rango === 2) {
                    return redirect()->route('alumno');
                }
            }
    
            // La autenticación falló, redirigir de vuelta al formulario de inicio de sesión
            return redirect()->route('login')->with('error', 'Credenciales incorrectas');
        } 
        public function logout(Request $request)
        {
            Auth::logout(); // Cerrar sesión del usuario
            $request->session()->invalidate(); // Invalidar la sesión actual
            $request->session()->regenerateToken(); // Generar un nuevo token de sesión
    
            return redirect()->route('login'); // Redirigir al formulario de inicio de sesión
        }
}
    
    
