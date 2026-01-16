<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MisVentasController extends Controller
{
    /**
     * =========================================================
     * VENDEDOR - MIS VENTAS
     * =========================================================
     * index(): lista ventas del vendedor
     * show(): muestra consumos (venta_consumos) de una venta
     * =========================================================
     */

    public function index()
    {
        $user = auth()->user();

        $ventas = DB::table('ventas as v')
            ->join('menus_venta as m', 'm.id', '=', 'v.id_menu')
            ->where('v.id_vendedor', $user->id)
            ->orderByDesc('v.fecha_venta')
            ->select(
                'v.id',
                'v.fecha_venta',
                'v.cantidad_ventas',
                'm.nombre as menu'
            )
            ->paginate(15);

        return view('vendedor.mis_ventas.index', compact('ventas'));
    }

    public function show($venta)
    {
        $user = auth()->user();

        // Seguridad: el vendedor solo puede ver sus ventas
        $ventaRow = DB::table('ventas')
            ->where('id', $venta)
            ->where('id_vendedor', $user->id)
            ->first();

        abort_if(!$ventaRow, 404);

        $consumos = DB::table('venta_consumos as vc')
            ->join('productos as p', 'p.id', '=', 'vc.id_producto_insumo')
            ->where('vc.id_venta', $venta)
            ->orderBy('p.nombre')
            ->get([
                'p.nombre as producto',
                'p.unidad_medida',
                'vc.cantidad_total',
            ]);

        return view('vendedor.mis_ventas.show', [
            'venta' => $ventaRow,
            'consumos' => $consumos,
        ]);
    }
}
