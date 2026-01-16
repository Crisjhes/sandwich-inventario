<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    /**
     * =========================================================
     * Modelo: Compra
     * Tabla : compras
     * =========================================================
     */
    protected $table = 'compras';

    protected $fillable = [
        'id_sucursal',
        'id_proveedor',
        'id_encargado',
        'fecha_compra',
        'observacion',
        'total',
    ];

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class, 'id_compra');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }
}
