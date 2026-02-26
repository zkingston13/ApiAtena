<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dia;
use App\Models\Salon;

class Horario extends Model
{
    protected $table = 'horarios';
    public $timestamps = false;
    protected $primaryKey = 'id_horario';

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class, 'asignacion_id', 'id_asignacion');
    }
    
    public function dias()
    {
        return $this->hasMany(Dia::class, 'id_horario', 'id_horario');
    }
    public function salon(){
        return $this->belongsTo(Salon::class, 'salon_id', 'id_salon');
    }
}
