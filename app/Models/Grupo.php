<?php


namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Alumnos;

class Grupo extends Model
{
    protected $table = 'grupos';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        'carrera',
        'grado',
        'grupo'
    ];

    public function alumnos()
    {
        return $this->hasMany(Alumnos::class, 'grupo_id', 'id_grupo');
    }
}

