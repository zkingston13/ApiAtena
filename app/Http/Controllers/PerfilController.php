<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\docentes;
use App\Models\Alumnos;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function index(){
        $usuario = Auth::user();

        return view('perfil', compact('usuario'));
    }
}
