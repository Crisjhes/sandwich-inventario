<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionDetalle extends Model
{
    /**
     * =========================================================
     * Modelo: AsignacionDetalle
     * Tabla: asignacion_detalles
     *
     * Cada fila es un producto y cantidad asignada al vendedor.
     * Trigger asociado:
     * - AFTER INSERT (y otros si los tienes) realiza:
     *   - Validación de stock en sucursal
     *   - Descuento stock_sucursal
     *   - Incremento stock_vendedor
     *   - Registro en movimientos_inventario (kardex)
     * =========================================================
     */

    protected $table = 'asignacion_detalles';

    protected $fillable = [
        'id_asignacion',
        'id_producto',
        'cantidad',
    ];

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class, 'id_asignacion');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
