<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('categoria'); // resource param

        return [
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre,' . $id],
            'descripcion' => ['nullable', 'string', 'max:220'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
