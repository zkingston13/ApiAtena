<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Grupo;
use App\Models\Usuario;

class Alumnos extends Model
{
    protected $table = 'alumnos';
    protected $primaryKey = 'matricula';
    public $timestamps = false;

    protected $fillable = [
        'matricula',
        'nombre',
        'apellidoP',
        'apellidoM',
        'grupo_id',
        'id_usuario'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id', 'id_grupo');
    }
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
