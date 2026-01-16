<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    /**
     * =========================================================
     * Modelo: Categoria
     * Tabla : categorias
     * =========================================================
     */
    protected $table = 'categorias';

    /**
     * Campos permitidos para asignación masiva (create/update)
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];
}
