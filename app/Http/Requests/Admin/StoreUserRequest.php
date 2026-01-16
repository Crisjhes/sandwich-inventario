<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * =========================================================
     * Valida creación de usuarios.
     * Nota:
     * - La tabla es users
     * - rol: administrador | encargado | vendedor
     * =========================================================
     */
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'rol' => ['required', 'in:administrador,encargado,vendedor'],
            'id_sucursal' => ['nullable', 'integer', 'exists:sucursales,id'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
