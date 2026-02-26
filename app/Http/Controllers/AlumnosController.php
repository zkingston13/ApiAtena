<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Alumnos;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Support\Facades\Validator;

class AlumnosController extends Controller
{
        public function index()
        {
            $alumnos = Alumnos::with([
                'grupo:id_grupo,carrera,grado,grupo',
                'usuario:id_usuario,correo,imagen'
            ])->get();
        
            $grupos = Grupo::selectRaw("
                id_grupo,
                CONCAT(grado, grupo, ' - ', carrera) as nombre_completo,
                carrera, grado, grupo
            ")->get();
        
            $usuarios = Usuario::whereDoesntHave('alumno')
                ->select('id_usuario', 'correo')
                ->get();
        
              return response()->json(['resultado'=>true, 'datos' =>$alumnos,$grupos,$usuarios], 200);
        }

        public function show($matricula){

$validator = Validator::make(
 ['matricula' => $matricula],
 ['matricula' => 'required|integer|min:1|exists:alumnos,matricula']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],422);
}
$alumno = Alumnos::find($matricula);

    if(!$alumno){
        return response()->json(['resultado'->false, 'datos'=>$alumno],404);
    }
    return response()->json(['resultado'=>true, 'datos'=>$alumno],200);
}

public function store(Request $req)
{
    $validator = Validator::make($req->all(),[
     'matricula'=> 'required|string|max:255',
     'nombre' => 'required|string|max:255',
    'apellidoP' => 'required|string|max:255',
    'apellidoM' => 'required|string|max:255',
    'grupo_id'  => 'required|max:11',
    
    ]);    

     if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors'  => $validator->errors()
        ], 422);
    }

    DB::beginTransaction();

    try {
      

        $usuario = Usuario::create([
            'correo'   => $req->correo,
            'password' => Hash::make($req->password),
            'rol'      => 'alumno',
            'imagen'   => '/storage/usuarios/docente_default.jpg'
        ]);

      
         $alumno = new Alumnos();
    $alumno->matricula  = $req->matricula;
    $alumno->nombre     = $req->nombre;
    $alumno->apellidoP  = $req->apellidoP;
    $alumno->apellidoM  = $req->apellidoM;
    $alumno->grupo_id   = $req->grupo_id;
    $alumno->id_usuario = $usuario->id_usuario;
    $alumno->save();
       
        

        if ($req->hasFile('imagen')) {
            $archivo = $req->file('imagen');
            $nuevo_nombre = 'usuario_' . $usuario->id_usuario . '.jpg';
            $ruta = $archivo->storeAs('usuarios', $nuevo_nombre, 'public');

            $usuario->imagen = 'storage/' . $ruta;
            $usuario->save();
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Alumno registrado correctamente',
            'data' => [
                'usuario' => $usuario,
                'alumno' => $alumno
            ]
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Error al registrar alumno',
            'error'   => $e->getMessage()
        ], 500);
    }
   
    
}



   

public function update(Request $req, $matricula)
{
     $validator = Validator::make(
 ['matricula' => $matricula],
 ['matricula' => 'required|integer|min:1|exists:alumnos,matricula']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors' => $validator->errors()
    ],422);
}

    DB::beginTransaction();

    try {
       
        $alumno = Alumnos::findOrFail($matricula);
        $alumno->matricula  = $req->matricula;
        $alumno->nombre     = $req->nombre;
        $alumno->apellidoP  = $req->apellidoP;
        $alumno->apellidoM  = $req->apellidoM;
        $alumno->grupo_id   = $req->grupo_id;
        $alumno->save();

     
        $usuario = Usuario::findOrFail($alumno->id_usuario);
        $usuario->correo = $req->correo;
        $usuario->save();

       
        if ($req->hasFile('imagen')) {

            $archivo = $req->file('imagen');
            $extension = $archivo->getClientOriginalExtension();
            $nuevo_nombre = 'usuario_' . $usuario->id_usuario . '.' . $extension;

            $ruta = $archivo->storeAs('usuarios', $nuevo_nombre, 'public');

            $rutaFinal = 'storage/' . $ruta;

          
            $usuario->imagen = $rutaFinal;
            $usuario->save();

            $alumno->imagen = $rutaFinal;
            $alumno->save();
        }

        DB::commit();
        return response()->json(['resultado'=>true, 'datos'=>$alumno],200);

    } catch (\Exception $e) {
        DB::rollBack();
         return response()->json(['resultado'=>false, 'datos' => '','errors'=> ''
    ],201);
    }
}


public function destroy($matricula)
{

     $validator = Validator::make(
 ['matricula' => $matricula],
 ['matricula' => 'required|integer|min:1|exists:alumnos,matricula']
);
   

     if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],422);
} 
    $alumno = Alumnos::find($matricula);
    if (!$alumno) {
         return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],400);
    }

    $idUsuario = $alumno->id_usuario;

    $alumno->delete();


    Usuario::where('id_usuario', $idUsuario)->delete();

   return response()->json(['resultado'=>true, 'datos'=>$alumno],200);
}
}