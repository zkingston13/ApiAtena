<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\docentes;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Validator;



class DocentesController extends Controller
{
    //
    public function index()//listado
    {
           $docentes = Docentes::with('usuario')->get();

    //return view('administracion.MostrarD', compact('docentes'));
    return response()->json(['resultado'=>true, 'datos' =>$docentes], 200);

    
     }

//    public function create(){
//      $usuarios = Usuario::whereDoesntHave('alumno')
//                 ->select('id_usuario', 'correo')
//                 ->get();

//         return view ('administracion.MostrarD',['docentes' => docentes::all()],'usuarios');
//    }
public function store(Request $req)
{
    $validator = Validator::make($req->all(), [
        'nombre'     => 'required|string|max:100',
        'apellidoP'  => 'required|string|max:100',
        'apellidoM'  => 'required|string|max:100',
        'correo'     => 'required|email|unique:usuarios,correo',
        'password'   => 'required|min:6',
        'imagen'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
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
            'rol'      => 'maestro',
            'imagen'   => '/storage/usuarios/docente_default.jpg'
        ]);

        $docente = new docentes();
        $docente->nombre     = $req->nombre;
        $docente->apellidoP  = $req->apellidoP;
        $docente->apellidoM  = $req->apellidoM;
        $docente->correo     = $req->correo;
        $docente->id_usuario = $usuario->id_usuario;
       
        $docente->save();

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
            'message' => 'Docente registrado correctamente',
            'data' => [
                'usuario' => $usuario,
                'docente' => $docente
            ]
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Error al registrar docente',
            'error'   => $e->getMessage()
        ], 500);
    }
}


public function show($id_docente){

$validator = Validator::make(
 ['id_docente' => $id_docente],
 ['id_docente' => 'required|integer|min:1|exists:docentes,id_docente']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],422);
}
$docente = Docentes::find($id_docente);

    if(!$docente){
        return response()->json(['resultado'->false, 'datos'=>$docente],404);
    }
    return response()->json(['resultado'=>true, 'datos'=>$docente],200);
}

public function update(Request $req, $id_docente)
{

  $validator = Validator::make(
 ['id_docente' => $id_docente],
 ['id_docente' => 'required|integer|min:1|exists:docentes,id_docente']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors' => $validator->errors()
    ],422);
}

    $docente = docentes::findOrFail($id_docente);
    $usuario = Usuario::findOrFail($docente->id_usuario);

   
    $docente->nombre     = $req->nombre;
    $docente->apellidoP  = $req->apellidoP;
    $docente->apellidoM  = $req->apellidoM;
    $docente->correo     = $req->correo;
    $docente->save();

    
    $usuario->correo = $req->correo;

    if (!empty($req->password)) {
        $usuario->password = Hash::make($req->password);
    }

   
    if ($req->hasFile('imagen')) {
        $archivo = $req->file('imagen');
        $nuevo_nombre = 'usuario_' . $usuario->id_usuario . '.jpg';
        $ruta = $archivo->storeAs('usuarios', $nuevo_nombre, 'public');

        $usuario->imagen = 'storage/' . $ruta;
    }

    $usuario->save();

    return response()->json(['resultado'=>true,'message' =>'Docente modificado', 'datos' => '','errors'=> ''
    ],200);
}

 public function destroy($id_docente)
{

      $validator = Validator::make(
 ['id_docente' => $id_docente],
 ['id_docente' => 'required|integer|min:1|exists:docentes,id_docente']
);

if($validator->fails()){
    return response()->json(['resultado'=>false, 'datos' => null,'errors' => $validator->errors()
    ],422);
}

    $docente = docentes::find($id_docente);

    if (!$docente) {
        return response()->json(['resultado'=>false, 'datos' => null,'errors'->$validator->errors()
    ],400);
    }

    $idUsuario = $docente->id_usuario;

    $docente->delete();

    Usuario::where('id_usuario', $idUsuario)->delete();

    return response()->json(['resultado'=>true, 'datos'=>$docente],200);
}

}