<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = ['clave', 'valor', 'grupo', 'tipo'];

    /**
     * Get a configuration value by key
     */
    public static function get($clave, $default = null)
    {
        $config = self::where('clave', $clave)->first();
        return $config ? $config->valor : $default;
    }

    /**
     * Set a configuration value
     */
    public static function set($clave, $valor, $grupo = 'general', $tipo = 'text')
    {
        return self::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor, 'grupo' => $grupo, 'tipo' => $tipo]
        );
    }
}
