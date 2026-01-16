<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('producto'); // resource param

        return [
            'id_categoria' => ['required', 'integer', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:140', 'unique:productos,nombre,' . $id],
            'descripcion' => ['nullable', 'string', 'max:240'],
            'tipo' => ['required', 'in:insumo,producto_final'],
            'unidad_medida' => ['required', 'string', 'max:30'],
            'costo_referencial' => ['nullable', 'numeric', 'min:0'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
