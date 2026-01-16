<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    /**
     * =========================================================
     * Modelo: Devolucion
     * Tabla: devoluciones
     *
     * Cabecera de devolución: un vendedor devuelve productos
     * a la sucursal al cierre (o durante) la jornada.
     *
     * El movimiento de stock lo realizan los triggers
     * cuando se insertan los detalles (devolucion_detalles).
     * =========================================================
     */
    protected $table = 'devoluciones';

    protected $fillable = [
        'id_sucursal',
        'id_encargado',
        'id_vendedor',
        'fecha_devolucion',
        'observacion',
    ];

    public function detalles()
    {
        return $this->hasMany(DevolucionDetalle::class, 'id_devolucion');
    }

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'id_vendedor');
    }

    public function encargado()
    {
        return $this->belongsTo(User::class, 'id_encargado');
    }
}
