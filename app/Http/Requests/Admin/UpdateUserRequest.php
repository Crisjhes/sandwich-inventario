<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('user'); // resource route param

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email,' . $id],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
            'rol' => ['required', 'in:administrador,encargado,vendedor'],
            'id_sucursal' => ['nullable', 'integer', 'exists:sucursales,id'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
