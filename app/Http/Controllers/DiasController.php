<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class DiasController extends Controller
{
public function index()
{
    $horarios = DB::table('dia')
        ->join('horarios', 'dia.id_horario', '=', 'horarios.id_horario')
        ->join('asignaciones', 'horarios.asignacion_id', '=', 'asignaciones.id_asignacion')
        ->join('docentes', 'asignaciones.docente_id', '=', 'docentes.id_docente')
        ->join('materias', 'asignaciones.materia_id', '=', 'materias.id_materia')
        ->join('grupos', 'asignaciones.grupo_id', '=', 'grupos.id_grupo')
        ->join('salones', 'horarios.salon_id', '=', 'salones.id_salon')
        ->select(
            'dia.dia',
            'materias.nombre as materia',
            'horarios.hora_inicio',
            'horarios.hora_fin',
            'salones.nombre_salon',
            'docentes.nombre',
            'docentes.apellidoP',
            'docentes.apellidoM'
        )
        ->get();

    return view('horario', compact('horarios'));
}

}