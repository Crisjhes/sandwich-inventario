<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoriaRequest;
use App\Http\Requests\Admin\UpdateCategoriaRequest;
use App\Models\Categoria;

class CategoriasController extends Controller
{
    /**
     * =========================================================
     * ADMIN - CRUD CATEGORIAS
     * =========================================================
     */

    public function index()
    {
        $q = request('q');

        $categorias = Categoria::query()
            ->when($q, fn($query) =>
                $query->where('nombre', 'like', "%$q%")
            )
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categorias.index', compact('categorias', 'q'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(StoreCategoriaRequest $request)
    {
        Categoria::create([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoría creada.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        /**
         * Recomendación:
         * - No borrar, desactivar (por historial).
         */
        $categoria->update(['activo' => 0]);

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoría desactivada.');
    }
}
