<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $table = 'carrera';
    protected $primaryKey = 'id_carrera';
    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

    /**
     * Obtener las materias de esta carrera
     */
    public function materias()
    {
        return $this->belongsToMany(
            Materia::class,
            'carrera_materia',
            'id_carrera',
            'sigla_materia'
        );
    }
}