<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Grupo;
use App\Models\docentes;
use App\Models\Alumnos;

class UsuarioController extends Controller
{
public function index(){

        $grupos = Grupo::selectRaw("
                id_grupo,
                CONCAT(grado, grupo, ' - ', carrera) as nombre_completo,
                carrera, grado, grupo
            ")->get();

        $usuarios = Usuario::all();

         return view('registro', compact('usuarios','grupos'));
}

public function storeDocente(Request $req)
{
   
    $idUsuario = Usuario::insertGetId([
        'correo' => $req->correo,
        'password' => Hash::make($req->password),
        'rol' => 'maestro',
         'estado' => '0',
        'imagen' => '/storage/imagenes/admin/docente_default.jpg'
    ]);
   
    $usuario = Usuario::find($idUsuario);


$usuario->sendEmailVerificationNotification();

    $usuario = Usuario::find($idUsuario);

    $docente = new docentes();
    $docente->nombre     = $req->nombre;
    $docente->apellidoP  = $req->apellidoP;
    $docente->apellidoM  = $req->apellidoM;
    $docente->correo     = $req->correo;
    $docente->id_usuario = $idUsuario;
    $docente->save();

      if($req->hasFile('imagen')){
            $archivo = $req->file('imagen');
            $nuevo_nombre = 'usuario_' . $usuario->id_usuario . '.jpg';
            $ruta = $archivo->storeAs('usuarios', $nuevo_nombre, 'public');
            $usuario->imagen = 'storage/' . $ruta;
            $usuario->save();
    }

    return redirect('/dashboard')
                ->with('success', 'Docente creado exitosamente');
} 

public function createDocente()
    {
        return view('registro');
    }

public function createAlumno()
{
    // Obtener grupos para el select
    $grupos = Grupo::all();
    
    return view('registroA', compact('grupos'));
}

public function storeAlumno(Request $request)
{
    
    // 1. Validación
    $validator = \Validator::make($request->all(), [
        'nombre' => 'required|string|max:100',
        'apellidoP' => 'required|string|max:100',
        'apellidoM' => 'required|string|max:100',
        'correo' => 'required|email|unique:usuarios,correo',
        'password' => 'required|min:6|confirmed', // 'confirmed' busca password_confirmation
        'matricula' => 'required|unique:alumnos,matricula',
        'grupo_id' => 'required|exists:grupos,id_grupo',
    ], [
        'correo.required' => 'El correo electrónico es obligatorio.',
        'password.confirmed' => 'Las contraseñas no coinciden.',
        'grupo_id.required' => 'Debes seleccionar un grupo.',
    ]);

    // 2. Si hay errores, redirigir con errores
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    \DB::beginTransaction();

    try {
        // 3. DEBUG: Ver qué datos llegan
        \Log::info('Datos recibidos para registro de alumno:', [
            'correo' => $request->correo,
            'tiene_correo' => !empty($request->correo),
            'grupo_id' => $request->grupo_id,
        ]);

        // 4. Crear usuario
        $idUsuario = \DB::table('usuarios')->insertGetId([
            'correo' => $request->correo,
            'password' => \Hash::make($request->password),
            'rol' => 'alumno',
            'estado' => '0',
            'imagen' => '/storage/imagenes/usuarios/usuario_default.jpg'
        ]);
           $usuario = Usuario::find($idUsuario);


    


        // 5. Crear alumno
        \App\Models\Alumnos::create([
            'matricula' => $request->matricula,
            'nombre' => $request->nombre,
            'apellidoP' => $request->apellidoP,
            'apellidoM' => $request->apellidoM,
            'grupo_id' => $request->grupo_id,
            'id_usuario' => $idUsuario,
        ]);

        \DB::commit();

        // 6. Loguear al usuario automáticamente
        $usuario = Usuario::find($idUsuario);

        if ($usuario) {
           Auth::login($usuario);
        }

       $usuario->sendEmailVerificationNotification();
        return redirect('verification.notice')
            ->with('success', 'Alumno registrado exitosamente');

    } catch (\Exception $e) {
        \DB::rollBack();
        
        \Log::error('Error al registrar alumno: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'data' => $request->all()
        ]);

        return redirect()->back()
            ->withErrors(['error' => 'Error al registrar: ' . $e->getMessage()])
            ->withInput();
    }
}

} 