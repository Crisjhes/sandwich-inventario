<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    /**
     * =========================================================
     * Validación para registrar una venta del vendedor.
     * =========================================================
     */
    public function authorize(): bool
    {
        // El middleware role:vendedor controla acceso real.
        return true;
    }

    public function rules(): array
    {
        return [
            'id_menu' => ['required', 'integer', 'exists:menus_venta,id'],
            'cantidad_ventas' => ['required', 'integer', 'min:1', 'max:500'],
            'observacion' => ['nullable', 'string', 'max:240'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_menu.required' => 'Debe seleccionar un tipo de venta (menú).',
            'cantidad_ventas.min' => 'La cantidad de ventas debe ser al menos 1.',
        ];
    }
}
