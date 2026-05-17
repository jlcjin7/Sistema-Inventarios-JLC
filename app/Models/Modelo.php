<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modelo extends Model
{
    use SoftDeletes;

    protected $table = 'modelos';

    protected $fillable = [
        'marca_id',
        'nombre',
        'descripcion',
        'estado',
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}
