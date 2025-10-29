<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';
    protected $primaryKey = 'id_horario';
    public $timestamps = false;

    protected $fillable = [
        'dia',
        'hora_inicio',
        'hora_final',
        'id_asignacion',
        'id_infraestructura'
    ];

    protected $casts = [
        'hora_inicio' => 'datetime:H:i',
        'hora_final' => 'datetime:H:i'
    ];

    /**
     * Obtener la asignación del horario
     */
    public function asignacion()
    {
        return $this->belongsTo(DocenteGrupoMateria::class, 'id_asignacion');
    }

    /**
     * Obtener la infraestructura asignada
     */
    public function infraestructura()
    {
        return $this->belongsTo(Infraestructura::class, 'id_infraestructura');
    }

    /**
     * Verificar si hay cruce de horario
     */
    public function tieneCruceHorario()
    {
        return static::where('id_horario', '!=', $this->id_horario)
            ->where('dia', $this->dia)
            ->where(function($query) {
                $query->whereBetween('hora_inicio', [$this->hora_inicio, $this->hora_final])
                    ->orWhereBetween('hora_final', [$this->hora_inicio, $this->hora_final]);
            })
            ->whereHas('asignacion', function($query) {
                $query->where('cod_docente', $this->asignacion->cod_docente)
                    ->orWhere('id_grupo', $this->asignacion->id_grupo);
            })
            ->orWhere('id_infraestructura', $this->id_infraestructura)
            ->exists();
    }
}