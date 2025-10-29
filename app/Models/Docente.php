<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docente';
    protected $primaryKey = 'cod_docente';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'especialidad',
        'fecha_contrato'
    ];

    /**
     * Obtener el usuario asociado al docente
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    /**
     * Obtener las asignaciones del docente
     */
    public function asignaciones()
    {
        return $this->hasMany(DocenteGrupoMateria::class, 'cod_docente');
    }

    /**
     * Obtener los horarios del docente a través de sus asignaciones
     */
    public function horarios()
    {
        return $this->hasManyThrough(
            Horario::class,
            DocenteGrupoMateria::class,
            'cod_docente',
            'id_asignacion',
            'cod_docente',
            'id_asignacion'
        );
    }
}