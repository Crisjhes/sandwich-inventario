<?php

namespace App\Http\Requests\Encargado;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProveedorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('proveedore'); // OJO: Laravel a veces pluraliza raro
        // Si esto te falla, te lo corrijo al instante (según cómo quedó el param).
        return [
            'nombre' => ['required', 'string', 'max:140', 'unique:proveedores,nombre,' . $id],
            'contacto' => ['nullable', 'string', 'max:140'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:160'],
            'direccion' => ['nullable', 'string', 'max:180'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
