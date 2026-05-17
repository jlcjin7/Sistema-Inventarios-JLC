<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Marca extends Model
{
    use SoftDeletes;

    protected $table = 'marcas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];

    public function modelos()
    {
        return $this->hasMany(Modelo::class);
    }

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}
