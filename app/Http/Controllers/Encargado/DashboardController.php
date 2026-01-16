<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * =========================================================
     * Dashboard del Encargado (panel operativo)
     * =========================================================
     * - KPI del almacén (stock_sucursal)
     * - Movimientos recientes (movimientos_inventario)
     * =========================================================
     */
    public function index()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $idSucursal = (int) $user->id_sucursal;
        $minimo = 20; // puedes hacerlo configurable después

        // Nombre de sucursal
        $sucursalNombre = DB::table('sucursales')->where('id', $idSucursal)->value('nombre');

        // KPI de inventario
        $productosConStock = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('cantidad', '>', 0)
            ->count();

        $productosSinStock = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('cantidad', '<=', 0)
            ->count();

        $productosEnAlerta = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('cantidad', '>', 0)
            ->where('cantidad', '<=', $minimo)
            ->count();

        // Movimientos de hoy
        $movimientosHoy = DB::table('movimientos_inventario')
            ->where('id_sucursal', $idSucursal)
            ->whereDate('fecha_movimiento', now()->toDateString())
            ->count();

        // Últimos movimientos (tabla)
        $ultimosMovimientos = DB::table('movimientos_inventario as mi')
            ->join('productos as p', 'p.id', '=', 'mi.id_producto')
            ->leftJoin('users as v', 'v.id', '=', 'mi.id_vendedor')
            ->select([
                'mi.fecha_movimiento',
                'mi.tipo_movimiento',
                'p.nombre as producto',
                'mi.cantidad',
                DB::raw('v.nombre as vendedor'),
                'mi.referencia_tabla',
                'mi.referencia_id',
            ])
            ->where('mi.id_sucursal', $idSucursal)
            ->orderByDesc('mi.fecha_movimiento')
            ->limit(20)
            ->get();

        return view('encargado.dashboard', compact(
            'sucursalNombre',
            'minimo',
            'productosConStock',
            'productosSinStock',
            'productosEnAlerta',
            'movimientosHoy',
            'ultimosMovimientos'
        ));
    }
}
