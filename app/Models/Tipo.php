<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo extends Model
{
    protected $table = 'tipo';
    protected $primaryKey = 'id_tipo';
    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

    /**
     * Obtener las infraestructuras de este tipo
     */
    public function infraestructuras()
    {
        return $this->hasMany(Infraestructura::class, 'id_tipo');
    }
}