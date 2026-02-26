<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Asignacion;
use App\Models\docentes;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\tareas;
use App\Models\Horario;

class AsignacionesController extends Controller
{
    public function index(){
    $asignaciones = Asignacion::with(['docente', 'materia', 'grupo'])->get();

     $docentes = docentes::all();
     $grupos = Grupo::all();
     $materias = Materia::all();

    return view('administracion.Asignacion', compact('asignaciones','docentes','grupos','materias'));
    }

    public function store(Request $req){
        Asignacion::create([
            'docente_id' => $req->id_docente,
            'materia_id' => $req->id_materia,
            'grupo_id' => $req->id_grupo
        ]);

        DB::commit();

         return redirect()->back()->with('success', 'Alumno registrado correctamente');
    }
    public function edit($id_asignacion){
        $asignacion = Asignacion::with(['docente', 'materia', 'grupo'])->find($id_asignacion);

        $docentes = docentes::all();
        $grupos = Grupo::all();
        $materias = Materia::all();

        return view('administracion.EditarAsignacion', compact('asignacion','docentes','grupos','materias'));
    }

    public function update(Request $req, $id_asignacion){

        $asignacion = Asignacion::with(['docente', 'materia', 'grupo'])->find($id_asignacion);

        $docentes = docentes::all();
        $grupos = Grupo::all();
        $materias = Materia::all();

        $asignacion->docente_id = $req->id_docente;
        $asignacion->materia_id = $req->id_materia;
        $asignacion->grupo_id = $req->id_grupo;

        $asignacion->save();

       return redirect('/admin/asignacion')->with('success', 'Docente actualizado');
    }

    public function destroy($id_asignacion){
        // Cargar la asignación con sus relaciones
        $asignacion = Asignacion::with(['horarios.dias', 'tareas'])->find($id_asignacion);

        if(!$asignacion){
            return redirect()->back()->with('error', 'Asignación no encontrada');
        }

        DB::transaction(function () use ($asignacion) {
            // Primero: Eliminar los días relacionados con los horarios
            if ($asignacion->horarios->isNotEmpty()) {
            foreach ($asignacion->horarios as $horario) {
                // Verificar si el horario tiene días antes de eliminarlos
                if ($horario->dias && $horario->dias->isNotEmpty()) {
                    $horario->dias()->delete();
                }
            }
            
            // Eliminar horarios solo si existen
            $asignacion->horarios()->delete();
        }
            // Verificar si hay tareas antes de eliminarlas
        if ($asignacion->tareas->isNotEmpty()) {
            $asignacion->tareas()->delete();
        }
            
            // Cuarto: Eliminar la asignación
            $asignacion->delete();
        });
        return redirect()->back()->with('success','Asignacion eliminada');
    }
}