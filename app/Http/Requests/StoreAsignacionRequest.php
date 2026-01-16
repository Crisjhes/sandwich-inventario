<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsignacionRequest extends FormRequest
{
    /**
     * =========================================================
     * Validación para crear una asignación:
     * - id_vendedor obligatorio
     * - detalles: array de productos con cantidad > 0
     *
     * Nota:
     * - La validación de "stock suficiente" NO se hace aquí,
     *   porque el stock real se valida en el trigger MySQL.
     * - Aquí validamos estructura, tipos y existencia.
     * =========================================================
     */
    public function authorize(): bool
    {
        // El acceso real lo controla el middleware role:encargado
        return true;
    }

    public function rules(): array
    {
        return [
            'id_vendedor' => ['required', 'integer', 'exists:users,id'],
            'observacion' => ['nullable', 'string', 'max:240'],

            // Debe venir al menos 1 detalle
            'detalles' => ['required', 'array', 'min:1'],

            // Validación por cada fila
            'detalles.*.id_producto' => ['required', 'integer', 'exists:productos,id'],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.001'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_vendedor.required' => 'Debe seleccionar un vendedor.',
            'detalles.required' => 'Debe agregar al menos un producto a la asignación.',
            'detalles.min' => 'Debe agregar al menos un producto a la asignación.',
            'detalles.*.id_producto.required' => 'Cada fila debe tener un producto.',
            'detalles.*.cantidad.required' => 'Cada fila debe tener una cantidad.',
            'detalles.*.cantidad.min' => 'La cantidad debe ser mayor a 0.',
        ];
    }
}
