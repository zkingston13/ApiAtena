<?php

namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Usuario;
use App\Models\Alumnos;

class Usuario extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    public $incrementing = true;
    
    protected $fillable = [
        'correo',
        'password',
        'rol',
        'imagen',
        'estado'
    ];

    protected $hidden = [
        'password',
    ];

    
    public function alumno()
    {
        return $this->hasOne(Alumnos::class, 'id_usuario', 'id_usuario');
    
    }
    

 
    public function docente()
    {
        return $this->hasOne(Docentes::class, 'id_usuario', 'id_usuario');
    
    }

    public function esAlumno()
{
    return $this->rol === 'alumno';
}

public function esDocente()
{
    return $this->rol === 'maestro'; 
}

}
