<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Rol;


class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario'; // Tu tabla real

    protected $primaryKey = 'id'; // Clave primaria

    public $timestamps = false; // Porque no usas created_at / updated_at

    protected $fillable = [
        'user_name',
        'password',
        'correo',
        'nombre',
        'apellido',
        'ci',
        'telefono',
        'direccion',
        'sexo',
        'activo',
    ];

    protected $hidden = [
        'password',
    ];   

    // Para el login con "user_name" en vez de "email"
    public function getAuthIdentifierName()
    {
        return 'user_name';
    }

    // Relación con roles (usando tu tabla intermedia)
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_usuario', 'id_usuario', 'id_rol');
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('nombre', $roleName)->exists();
    }

    public function isAdmin()
    {
        return $this->hasRole('Admin');
    }
}
