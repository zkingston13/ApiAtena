<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materias';
    protected $prymary_key = 'id_materia';
    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

     public function asignaciones(){
        return $this->hasMany(Asignacion::class, 'materia_id', 'id_materia');
    }
    
    // Método para obtener docentes que imparten esta materia
    public function docentes()
    {
        return $this->hasManyThrough(
            Docente::class,
            Asignacion::class,
            'materia_id',    // Foreign key en asignaciones
            'id_docente',    // Foreign key en docentes
            'id_materia',    // Local key en materias
            'docente_id'     // Local key en asignaciones
        );
    }
    
    use HasFactory;
}
