<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;
class GrupoController extends Controller
{
    //
    public function index()//listado
    {
            $grupos = Grupo::all();
    return view('administracion.AgregarA', compact('grupos'));
        }
}
