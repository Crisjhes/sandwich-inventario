<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /**
     * =========================================================
     * Modelo: Producto
     * Tabla : productos
     * =========================================================
     */
    protected $table = 'productos';

    protected $fillable = [
        'id_categoria',
        'nombre',
        'descripcion',
        'tipo',
        'unidad_medida',
        'costo_referencial',
        'activo',
    ];

    /**
     * Relación: producto pertenece a categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
}
