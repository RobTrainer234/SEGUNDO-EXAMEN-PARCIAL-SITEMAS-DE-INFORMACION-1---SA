<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $table = 'permisos';
    protected $primaryKey = 'id_permiso';
    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

    /**
     * Los roles que pertenecen al permiso
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'rol_permisos', 'id_permiso', 'id_rol');
    }
}