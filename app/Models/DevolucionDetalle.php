<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevolucionDetalle extends Model
{
    /**
     * =========================================================
     * Modelo: DevolucionDetalle
     * Tabla: devolucion_detalles
     *
     * Cada fila representa un producto y cantidad devuelta.
     *
     * Trigger AFTER INSERT realiza:
     * - Validación stock_vendedor suficiente
     * - Descuento stock_vendedor
     * - Incremento stock_sucursal
     * - Registro en movimientos_inventario (kardex)
     * =========================================================
     */
    protected $table = 'devolucion_detalles';

    protected $fillable = [
        'id_devolucion',
        'id_producto',
        'cantidad',
    ];

    public function devolucion()
    {
        return $this->belongsTo(Devolucion::class, 'id_devolucion');
    }
}
