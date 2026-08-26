<?php

namespace App\Http\Controllers;

use App\Models\Prueba;
use App\Models\RespuestaAlumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        $numeroPruebas = Prueba::whereNotIn('id_prueba', function ($query) {
            $query->select('id_prueba')
                ->from((new RespuestaAlumno())->getTable())
                ->where('matricula_alumno', auth()->user()->matricula);
        })->count();

        return view('alumno.alumno', compact('numeroPruebas'));
    }
}
