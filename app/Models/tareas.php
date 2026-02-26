<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Asignacion;

class tareas extends Model
{
    protected $table = 'tareas';
    // Especificar la clave primaria personalizada
    protected $primaryKey = 'id_tarea';
    public $timestamps = false; 

    protected $fillable = [
        'titulo',
        'plataforma',
        'asignacion_id',
        'descripcion',
        'fecha_inicio',
        'fecha_fin'
    ];

    public function asignacion(){
        return $this->belongsTo(Asignacion::class, 'asignacion_id','id_asignacion');
    }
}
