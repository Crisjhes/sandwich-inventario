<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Models\MenuVenta;

class MenusController extends Controller
{
    /**
     * =========================================================
     * ADMIN - CRUD MENUS
     * =========================================================
     */

    public function index()
    {
        $q = request('q');

        $menus = MenuVenta::query()
            ->when($q, fn($query) =>
                $query->where('nombre', 'like', "%$q%")
                      ->orWhere('codigo', 'like', "%$q%")
            )
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.menus.index', compact('menus', 'q'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(StoreMenuRequest $request)
    {
        MenuVenta::create([
            'codigo' => $request->input('codigo'),
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.menus.index')->with('ok', 'Menú creado.');
    }

    public function edit(MenuVenta $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(UpdateMenuRequest $request, MenuVenta $menu)
    {
        $menu->update([
            'codigo' => $request->input('codigo'),
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.menus.index')->with('ok', 'Menú actualizado.');
    }

    public function destroy(MenuVenta $menu)
    {
        /**
         * Recomendación:
         * - No borrar: desactivar para mantener trazabilidad.
         */
        $menu->update(['activo' => 0]);

        return redirect()->route('admin.menus.index')->with('ok', 'Menú desactivado.');
    }
}
