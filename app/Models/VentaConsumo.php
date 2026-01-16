<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaConsumo extends Model
{
    protected $table = 'venta_consumos';

    protected $fillable = ['id_venta', 'id_producto_insumo', 'cantidad_total'];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'id_venta');
    }
}
