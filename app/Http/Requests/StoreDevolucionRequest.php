<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDevolucionRequest extends FormRequest
{
    /**
     * =========================================================
     * Validación de estructura para crear devoluciones.
     *
     * Importante:
     * - El stock real lo valida el trigger (MySQL).
     * - Aquí validamos campos, tipos, min > 0 y existencia.
     * =========================================================
     */
    public function authorize(): bool
    {
        // El middleware role:encargado controla acceso real.
        return true;
    }

    public function rules(): array
    {
        return [
            'id_vendedor' => ['required', 'integer', 'exists:users,id'],
            'observacion' => ['nullable', 'string', 'max:240'],

            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_producto' => ['required', 'integer', 'exists:productos,id'],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.001'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_vendedor.required' => 'Debe seleccionar un vendedor.',
            'detalles.required' => 'Debe agregar al menos un producto a devolver.',
            'detalles.min' => 'Debe agregar al menos un producto a devolver.',
            'detalles.*.cantidad.min' => 'La cantidad debe ser mayor a 0.',
        ];
    }
}
