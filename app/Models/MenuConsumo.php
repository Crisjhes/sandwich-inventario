<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuConsumo extends Model
{
    /**
     * =========================================================
     * Modelo: MenuConsumo
     * Tabla : menu_consumos
     *
     * Receta del menú:
     * - id_menu
     * - id_producto_insumo
     * - cantidad_por_venta
     * =========================================================
     */
    protected $table = 'menu_consumos';

    protected $fillable = [
        'id_menu',
        'id_producto_insumo',
        'cantidad_por_venta',
    ];

    /**
     * Relación: pertenece a un menú
     */
    public function menu()
    {
        return $this->belongsTo(MenuVenta::class, 'id_menu');
    }

    /**
     * Relación: pertenece a un producto (insumo)
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto_insumo');
    }
}
