<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MiStockController extends Controller
{
    /**
     * =========================================================
     * VENDEDOR - MI STOCK
     * =========================================================
     * Muestra el stock que el encargado asignó al vendedor.
     *
     * Tabla fuente:
     * - stock_vendedor
     *
     * Filtros indispensables:
     * - id_vendedor = usuario autenticado
     * - id_sucursal = sucursal del usuario (para evitar mezclas)
     * =========================================================
     */
    public function index()
    {
        $user = auth()->user();

        // Seguridad: el vendedor debería tener sucursal asignada.
        abort_if(!$user->id_sucursal, 403, 'El vendedor no tiene sucursal asignada.');

        $items = DB::table('stock_vendedor as sv')
            ->join('productos as p', 'p.id', '=', 'sv.id_producto')
            ->where('sv.id_vendedor', $user->id)
            ->where('sv.id_sucursal', $user->id_sucursal)
            ->select(
                'p.nombre as producto',
                'p.unidad_medida',
                'sv.cantidad',
                'sv.updated_at'
            )
            ->orderBy('p.nombre')
            ->get();

        return view('vendedor.mi_stock.index', compact('items'));
    }
}
