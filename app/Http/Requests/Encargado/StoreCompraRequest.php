<?php

namespace App\Http\Requests\Encargado;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompraRequest extends FormRequest
{
    /**
     * =========================================================
     * Request: StoreCompraRequest
     * Valida la creación de una compra con detalles.
     * =========================================================
     */
    public function authorize(): bool
    {
        return true; // El middleware role:encargado controla acceso
    }

    public function rules(): array
    {
        return [
            'id_proveedor' => ['required', 'integer', 'exists:proveedores,id'],
            'fecha_compra' => ['nullable', 'date'],
            'observacion'  => ['nullable', 'string', 'max:240'],

            /**
             * Detalles:
             * detalles[n][id_producto]
             * detalles[n][cantidad]
             * detalles[n][costo_unitario] (opcional)
             */
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_producto' => ['required', 'integer', 'exists:productos,id'],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.001'],
            'detalles.*.costo_unitario' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'detalles.required' => 'Debe agregar al menos 1 producto a la compra.',
            'detalles.min' => 'Debe agregar al menos 1 producto a la compra.',
        ];
    }
}
