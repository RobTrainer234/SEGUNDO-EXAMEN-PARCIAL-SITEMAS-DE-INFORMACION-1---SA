<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'sexo',
        'correo',
        'ci',
        'direccion',
        'user_name',
        'password',
        'activo'
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'rol_usuario', 'id_usuario', 'id_rol');
    }
}