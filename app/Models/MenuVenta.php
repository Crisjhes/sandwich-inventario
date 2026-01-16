<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuVenta extends Model
{
    /**
     * =========================================================
     * Modelo: MenuVenta
     * Tabla : menus_venta
     *
     * Representa los tipos de venta:
     * - delivery
     * - llevar
     * - comer_ahi
     * =========================================================
     */
    protected $table = 'menus_venta';

    /**
     * Campos permitidos para create() / update()
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'activo',
    ];

    /**
     * Relación: un menú tiene muchos insumos (receta)
     */
    public function consumos()
    {
        return $this->hasMany(MenuConsumo::class, 'id_menu');
    }
}
