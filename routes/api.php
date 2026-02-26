<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DocentesController;
use App\Http\Controllers\DiasController;
use App\Http\Controllers\AlumnosController;
use App\Http\Controllers\TareasController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MateriasController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\AsignacionesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PerfilController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});






Route::view('/login','login');
Route::view('/','login');


Route::view('/registro', 'registro');
//RUTAS API
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');
// Ruta para mostrar el formulario
Route::get('/registro/alumno', [UsuarioController::class, 'createAlumno'])
    ->name('registro.alumno');

// Ruta para procesar el registro
Route::post('/registro/alumno', [UsuarioController::class, 'storeAlumno'])
    ->name('store.alumno');

// Ruta para mostrar el formulario de docente
Route::get('/registro/docente', [UsuarioController::class, 'createDocente'])
    ->name('registro.docente');

// Ruta para procesar el registro de docente
Route::post('/registro/docente', [UsuarioController::class, 'storeDocente'])
    ->name('store.docente');


   Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

 
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/dashboard');
    })->middleware(['signed'])->name('verification.verify');

    // Reenviar correo
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Correo reenviado');
    })->middleware(['throttle:6,1'])->name('verification.send');

    

    
   
    Route::get('/dashboard', function () {
        return view('dashboard');
    });




//Otros
Route::get('/horario',[DiasController::class,'index']);

// Logout
Route::post('/logout', [LoginController::class, 'logout']);
Route::get('/materias',[MateriasController::class, 'index']);

    //Docentes
Route::prefix('admins')->group(function(){
Route::get('/',[DocentesController::class,'index']);
Route::get('/{id_docente}',[DocentesController::class,'show']);
Route::put('/{id_docente}',[DocentesController::class,'update']);
Route::post('/',[DocentesController::class,'store']);
Route::delete('/{id_docente}',[DocentesController::class,'destroy']);

});
//Alumnos
Route::prefix('admin/alumnos')->group(function(){
Route::get('/', [AlumnosController::class,'index']);
Route::post('/', [AlumnosController::class,'store']);
Route::get('/{matricula}',[AlumnosController::class,'show']);
Route::put('/{matricula}', [AlumnosController::class,'update']);
Route::delete('/{matricula}',[AlumnosController::class,'destroy']);
});
//Tareas

Route::prefix('admin/tareas')->group(function(){
Route::get('/', [TareasController::class,'index']);
Route::post('/', [TareasController::class,'store']);
    Route::get('/{id_tarea}', [TareasController::class, 'show']);
    Route::put('/{id_tarea}', [TareasController::class, 'update']);
    Route::delete('/{id_tarea}', [TareasController::class, 'destroy']);


});

Route::resource('/admin/asignacion',AsignacionesController::class);
Route::get('admin/asignacion/{id_asignacion}/editar',[AsignacionesController::class,'edit']);
Route::put('/admin/asignacion/{id_asignacion}/actualizar',[AsignacionesController::class,'update']);
Route::delete('/admin/asignacion/{id_asignacion}/eliminar',[AsignacionesController::class,'destroy'])->name('asignacion.eliminar');

Route::get('/perfil',[PerfilController::class,'index']);

Route::get('/inicio', function () {
    return view('layout.app');
})->middleware('auth');


Route::view('/mensajes', 'mensajes');




