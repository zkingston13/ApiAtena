<?php

namespace App\Http\Controllers;
use App\Models\tareas;
use Illuminate\Http\Request;
use App\Models\Grupo;
use App\Models\docentes;
use App\Models\Materia;
use App\Models\Asignacion;
use Illuminate\Support\Facades\Validator;

class TareasController extends Controller
{
    public function index(){
    
    $tareas = tareas::with([
        'asignacion.docente:id_docente,nombre,apellidoP',
        'asignacion.materia:id_materia,nombre',
        'asignacion.grupo:id_grupo,grado,grupo,carrera'
    ])->get();
    $asignaciones = Asignacion::with(['docente', 'materia', 'grupo'])->get();

     return response()->json(['resultado'=>true, 'datos' =>$tareas,$asignaciones], 200);
}

   public function show($id_tarea){

$validator = Validator::make(
 ['id_tarea' => $id_tarea],
 ['id_tarea' => 'required|integer|min:1|exists:tareas,id_tarea']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors'=>$validator->errors()
    ],422);
}
$tarea = tareas::find($id_tarea);

    if(!$tarea){
        return response()->json(['resultado'->false, 'datos'=>$tarea],404);
    }
    return response()->json(['resultado'=>true, 'datos'=>$tarea],200);
}


    public function store(Request $req){
  $validator = Validator::make($req->all(), [
        'titulo'     => 'required|string|max:255',
        'plataforma'  => 'required|string|max:255',
        'asignacion_id'  => 'required|max:11',
        'descripcion'     => 'required|string|max:255',
        'fecha_inicio'   => 'required|string|max:255',
        'fecha_fin'     => 'required|string|max:255'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors'  => $validator->errors()
        ], 422);
    }
            $tareas = new tareas();
            $tareas->titulo=$req->titulo;
            $tareas->plataforma=$req->plataforma;
            $tareas->asignacion_id=$req->asignacion_id;
            $tareas->descripcion=$req->descripcion;
            $tareas->fecha_inicio = $req->fecha_inicio; 
            $tareas->fecha_fin=$req->fecha_fin;
            
            $tareas->save();
    
            return response()->json([
            'success' => true,
            'message' => 'Tarea creada con exito',
            'data' => [
                'tareas' => $tareas
            ]
        ], 200);
          
    }

  

    public function update(Request $req, $id_tarea){
  $validator = Validator::make(
 ['id_tarea' => $id_tarea],
 ['id_tarea' => 'required|integer|min:1|exists:tareas,id_tarea']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors' => $validator->errors()
    ],422);
}
            $tareas = tareas::find($id_tarea);
 
            $tareas->asignacion_id=$req->asignacion_id;
            $tareas->titulo=$req->titulo;
            $tareas->plataforma=$req->plataforma;
            $tareas->descripcion=$req->descripcion;
            $tareas->fecha_inicio = $req->fecha_inicio; 
            $tareas->fecha_fin=$req->fecha_fin;
            
            $tareas->save();
    
            return response()->json(['resultado'=>true,'message' =>'Tarea modificado', 'datos' => '','errors'=> ''
    ],200);
}
    

    public function destroy($id_tarea){

        $validator = Validator::make(
 ['id_tarea' => $id_tarea],
 ['id_tarea' => 'required|integer|min:1|exists:tareas,id_tarea']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],422);
}

        $tarea = tareas::find($id_tarea);
        if(!$id_tarea){
              return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],400);
        }
        $tarea->delete();
       return response()->json(['resultado'=>true, 'message' => 'Tarea eliminada con exito','datos'=>$tarea],200);
    }
}
