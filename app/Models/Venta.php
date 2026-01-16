<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'id_sucursal',
        'id_vendedor',
        'id_menu',
        'fecha_venta',
        'cantidad_ventas',
        'observacion',
    ];

    public function menu()
    {
        return $this->belongsTo(MenuVenta::class, 'id_menu');
    }

    public function consumos()
    {
        return $this->hasMany(VentaConsumo::class, 'id_venta');
    }

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'id_vendedor');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }
}
