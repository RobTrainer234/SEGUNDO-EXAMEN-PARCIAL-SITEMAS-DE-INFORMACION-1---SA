<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
     protected $table = 'roles'; // Nombre real de la tabla
    protected $primaryKey = 'id_rol'; // Tu clave primaria

    public $timestamps = false;

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'rolusuario', 'id_rol', 'id_usuario');
    }
}
