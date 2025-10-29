<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocenteGrupoMateria extends Model
{
    protected $table = 'docente_grupo_materia';
    protected $primaryKey = 'id_asignacion';
    public $timestamps = false;

    protected $fillable = [
        'cod_docente',
        'id_grupo',
        'sigla_materia',
        'id_gestion'
    ];

    /**
     * Obtener el docente asignado
     */
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'cod_docente');
    }

    /**
     * Obtener el grupo asignado
     */
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'id_grupo');
    }

    /**
     * Obtener la materia asignada
     */
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'sigla_materia', 'sigla');
    }

    /**
     * Obtener la gestión
     */
    public function gestion()
    {
        return $this->belongsTo(Gestion::class, 'id_gestion');
    }

    /**
     * Obtener los horarios de esta asignación
     */
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'id_asignacion');
    }
}