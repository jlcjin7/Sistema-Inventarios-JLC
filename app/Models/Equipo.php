<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $table = 'equipos';

    protected $fillable = [
        'categoria_id',
        'marca_id',
        'modelo_id',
        'ubicacion_id',
        'estado_id',
        'usuario_responsable_id',
        'codigo_interno',
        'serial',
        'nombre',
        'descripcion',
        'fecha_compra',
        'fecha_garantia',
        'costo',
        'proveedor',
        'observaciones',
        'imagen',
        'activo',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function modelo()
    {
        return $this->belongsTo(Modelo::class);
    }

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'usuario_responsable_id');
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class);
    }
}
