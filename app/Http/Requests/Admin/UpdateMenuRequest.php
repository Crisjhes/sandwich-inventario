<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('menu'); // resource param

        return [
            'codigo' => ['required', 'in:delivery,llevar,comer_ahi', 'unique:menus_venta,codigo,' . $id],
            'nombre' => ['required', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:240'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
