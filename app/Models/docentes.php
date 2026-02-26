<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class docentes extends Model
{
    use HasFactory;
    protected $table = 'docentes';
    protected $primaryKey = 'id_docente';
    public $timestamps = false;

    protected $fillable= [
        'nombre',
        'correo',
        'tutor',
        'id_usuario',
        'apellidoP',
        'apellidoM',
    ];
    
    public function usuario(){
    return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
