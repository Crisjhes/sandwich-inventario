<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    /**
     * =========================================================
     * Modelo: Proveedor
     * Tabla : proveedores
     * =========================================================
     */
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'contacto',
        'telefono',
        'email',
        'direccion',
        'activo',
    ];
}
