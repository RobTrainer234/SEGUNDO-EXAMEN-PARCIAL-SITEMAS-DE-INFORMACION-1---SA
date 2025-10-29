<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestion extends Model
{
    protected $table = 'gestion';
    protected $primaryKey = 'id_gestion';
    public $timestamps = false;

    protected $fillable = [
        'anio',
        'periodo',
        'fecha_inicio',
        'fecha_fin'
    ];

    /**
     * Obtener las asignaciones de esta gestión
     */
    public function asignaciones()
    {
        return $this->hasMany(DocenteGrupoMateria::class, 'id_gestion');
    }
}