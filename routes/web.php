

<?php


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

    
Route::middleware(['auth'])->group(function () {
   
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    //Docentes

Route::get('/admin/mostrar',[DocentesController::class,'index']);
Route::get('/admin/crear',[DocentesController::class,'create']);
Route::get('/admin/{id_docente}/editar',[DocentesController::class,'edit']);
Route::put('/admin/{id_docente}/actualizar',[DocentesController::class,'update']);
Route::post('/admin/store',[DocentesController::class,'store']);
Route::delete('/admin/{id_docente}/eliminar',[DocentesController::class,'destroy']);

//Otros
Route::get('/horario',[DiasController::class,'index']);

// Logout
Route::post('/logout', [LoginController::class, 'logout']);
Route::get('/materias',[MateriasController::class, 'index']);

//Alumnos
Route::get('/admin/alumnos', [AlumnosController::class,'index']);
Route::post('/admin/alumnos', [AlumnosController::class,'store']);
Route::get('/admin/alumno/{id_alumno}/editar', [AlumnosController::class,'edit']);
Route::put('/admin/alumno/{id_alumno}/actualizar', [AlumnosController::class,'update']);
Route::delete('/admin/alumno/{id_alumno}/eliminar',[AlumnosController::class,'destroy']);

//Tareas

Route::resource('/tareas', TareasController::class);
Route::middleware(['auth', 'docente'])->group(function () {

    Route::get('/tarea/{id_tarea}/editar', [TareasController::class, 'edit']);
    Route::put('/tarea/{id_tarea}/actualizar', [TareasController::class, 'update']);
    Route::delete('/tarea/{id_tarea}/eliminar', [TareasController::class, 'destroy']);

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
});




