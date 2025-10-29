<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materia';
    protected $primaryKey = 'sigla';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'sigla',
        'nombre'
    ];

    /**
     * Obtener las carreras que tienen esta materia
     */
    public function carreras()
    {
        return $this->belongsToMany(
            Carrera::class,
            'carrera_materia',
            'sigla_materia',
            'id_carrera'
        );
    }

    /**
     * Obtener las asignaciones de esta materia
     */
    public function asignaciones()
    {
        return $this->hasMany(DocenteGrupoMateria::class, 'sigla_materia', 'sigla');
    }
}