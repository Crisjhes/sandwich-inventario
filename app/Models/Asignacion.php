<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    /**
     * =========================================================
     * Modelo: Asignacion
     * Tabla: asignaciones
     *
     * Representa la cabecera de una asignación de productos
     * desde la sucursal (almacén) hacia un vendedor.
     *
     * Importante:
     * - El movimiento de stock lo realizan triggers cuando se
     *   insertan los detalles (asignacion_detalles).
     * =========================================================
     */

    protected $table = 'asignaciones';

    protected $fillable = [
        'id_sucursal',
        'id_encargado',
        'id_vendedor',
        'fecha_asignacion',
        'observacion',
    ];

    public function detalles()
    {
        return $this->hasMany(AsignacionDetalle::class, 'id_asignacion');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function encargado()
    {
        return $this->belongsTo(User::class, 'id_encargado');
    }

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'id_vendedor');
    }
}
