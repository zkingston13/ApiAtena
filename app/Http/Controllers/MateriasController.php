<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Materia;
use App\Models\docentes;
use App\Models\Asignacion;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class MateriasController extends Controller
{




public function index(){
   

  
       $usuario = Auth::user();

    
    if (!$usuario->alumno) {
        abort(403, 'Este usuario no es alumno');
    }

    $grupoId = $usuario->alumno->grupo_id;

    $asignaciones = Asignacion::with(['docente', 'materia', 'grupo'])
        ->where('grupo_id', $grupoId)
        ->get();
 
    return view('materias', compact('asignaciones'));

}
}


