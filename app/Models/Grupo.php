<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupo';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

    /**
     * Obtener las asignaciones de este grupo
     */
    public function asignaciones()
    {
        return $this->hasMany(DocenteGrupoMateria::class, 'id_grupo');
    }

    /**
     * Obtener los horarios del grupo a través de sus asignaciones
     */
    public function horarios()
    {
        return $this->hasManyThrough(
            Horario::class,
            DocenteGrupoMateria::class,
            'id_grupo',
            'id_asignacion',
            'id_grupo',
            'id_asignacion'
        );
    }
}