<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuVenta;
use App\Models\MenuConsumo;
use Illuminate\Support\Facades\DB;

class RecetasController extends Controller
{
    /**
     * =========================================================
     * ADMIN - RECETAS POR MENU
     * =========================================================
     * index  : muestra receta actual + formulario para agregar insumo
     * store  : agrega/actualiza insumo en receta
     * destroy: elimina insumo de receta
     * =========================================================
     */

    public function index(MenuVenta $menu)
    {
        // Receta actual del menú (join productos para nombre)
        $recetas = MenuConsumo::query()
            ->where('id_menu', $menu->id)
            ->with('producto')
            ->orderBy('id')
            ->get();

        // Lista de productos tipo INSUMO para poder agregar a receta
        $insumos = DB::table('productos')
            ->where('tipo', 'insumo')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'unidad_medida']);

        return view('admin.recetas.index', compact('menu', 'recetas', 'insumos'));
    }

    public function store(MenuVenta $menu)
    {
        /**
         * Validación simple (sin Request todavía para hacerlo directo y claro)
         * Luego si quieres lo migramos a FormRequest.
         */
        $data = request()->validate([
            'id_producto_insumo' => ['required', 'integer', 'exists:productos,id'],
            'cantidad_por_venta' => ['required', 'numeric', 'min:0.001'],
        ]);

        /**
         * Upsert (si ya existe, actualiza; si no existe, crea)
         * Nota: tu tabla tiene UNIQUE(id_menu, id_producto_insumo)
         */
        MenuConsumo::updateOrCreate(
            [
                'id_menu' => $menu->id,
                'id_producto_insumo' => $data['id_producto_insumo'],
            ],
            [
                'cantidad_por_venta' => $data['cantidad_por_venta'],
            ]
        );

        return redirect()->route('admin.recetas.index', $menu->id)
            ->with('ok', 'Receta actualizada.');
    }

    public function destroy(MenuVenta $menu, MenuConsumo $receta)
    {
        // Seguridad: evitar borrar recetas que no pertenecen a ese menú
        abort_if($receta->id_menu !== $menu->id, 403);

        $receta->delete();

        return redirect()->route('admin.recetas.index', $menu->id)
            ->with('ok', 'Insumo eliminado de la receta.');
    }
}
