<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Infraestructura extends Model
{
    protected $table = 'infraestructura';
    protected $primaryKey = 'id_infraestructura';
    public $timestamps = false;

    protected $fillable = [
        'nro',
        'piso',
        'capacidad',
        'id_tipo'
    ];

    /**
     * Obtener el tipo de infraestructura
     */
    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'id_tipo');
    }

    /**
     * Obtener los horarios asignados a esta infraestructura
     */
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'id_infraestructura');
    }
}