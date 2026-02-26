<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Horario;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\tareas;
use App\Models\docentes;

class Asignacion extends Model
{
    protected $table = 'asignaciones';
    protected $primaryKey = 'id_asignacion';
    public $timestamps = false;
    

    protected $fillable = [
        'docente_id',
        'materia_id',
        'grupo_id'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id', 'id_grupo');
    }
    public function docente()
    {
        return $this->belongsTo(docentes::class, 'docente_id', 'id_docente');
    }
    public function materia(){
        return $this->belongsTo(Materia::class, 'materia_id', 'id_materia');
    }
     public function tareas()
    {
        return $this->hasMany(Tareas::class, 'asignacion_id', 'id_asignacion');
    }
    
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'asignacion_id', 'id_asignacion');
    }
}
