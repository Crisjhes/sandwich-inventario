<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * =========================================================
     * ADMIN DASHBOARD - MÉTRICAS REALES
     * =========================================================
     * Fuente de datos:
     * - ventas
     * - venta_consumos
     * - movimientos_inventario (kardex)
     * - stock_sucursal
     *
     * Objetivo:
     * - Dar control y visibilidad del consumo y ventas.
     * =========================================================
     */
    public function index()
    {
        /**
         * Parámetros de filtro (simples):
         * - diasVentas: cuántos días atrás para "ventas por día"
         * - diasTop: cuántos días atrás para tops de consumo
         * - umbralStock: alerta si stock_sucursal.cantidad < umbral
         */
        $diasVentas = (int) request('diasVentas', 14);
        $diasTop = (int) request('diasTop', 30);
        $umbralStock = (float) request('umbralStock', 50);

        // Protecciones básicas (evitar valores locos)
        $diasVentas = max(1, min($diasVentas, 90));
        $diasTop = max(1, min($diasTop, 180));
        $umbralStock = max(0, min($umbralStock, 999999));

        /**
         * =========================================================
         * 1) Ventas por día (últimos N días)
         * =========================================================
         * - suma cantidad_ventas por fecha
         */
        $ventasPorDia = DB::table('ventas')
            ->selectRaw('DATE(fecha_venta) as dia, SUM(cantidad_ventas) as total_ventas')
            ->where('fecha_venta', '>=', now()->subDays($diasVentas))
            ->groupByRaw('DATE(fecha_venta)')
            ->orderBy('dia', 'asc')
            ->get();

        /**
         * =========================================================
         * 2) Insumos más consumidos (TOP 10) últimos N días
         * =========================================================
         * - Usamos venta_consumos porque representa "lo que se consumió"
         * - Sumamos cantidad_total
         */
        $topInsumos = DB::table('venta_consumos as vc')
            ->join('productos as p', 'p.id', '=', 'vc.id_producto_insumo')
            ->join('ventas as v', 'v.id', '=', 'vc.id_venta')
            ->selectRaw('p.nombre as producto, p.unidad_medida, SUM(vc.cantidad_total) as total_consumido')
            ->where('v.fecha_venta', '>=', now()->subDays($diasTop))
            ->groupBy('p.nombre', 'p.unidad_medida')
            ->orderByDesc('total_consumido')
            ->limit(10)
            ->get();

        /**
         * =========================================================
         * 3) Vendedores con mayor consumo (TOP 10) últimos N días
         * =========================================================
         * - Usamos movimientos_inventario tipo consumo_por_venta
         * - cantidad es negativa => convertimos a positivo para ranking
         */
        $topVendedores = DB::table('movimientos_inventario as mi')
            ->join('users as u', 'u.id', '=', 'mi.id_vendedor')
            ->selectRaw('u.nombre as vendedor, SUM(ABS(mi.cantidad)) as total_consumido')
            ->where('mi.tipo_movimiento', 'consumo_por_venta')
            ->where('mi.fecha_movimiento', '>=', now()->subDays($diasTop))
            ->groupBy('u.nombre')
            ->orderByDesc('total_consumido')
            ->limit(10)
            ->get();

        /**
         * =========================================================
         * 4) Alertas de stock bajo por sucursal
         * =========================================================
         * - stock_sucursal.cantidad < umbralStock
         * - mostramos sucursal, producto, cantidad
         */
        $stockBajo = DB::table('stock_sucursal as ss')
            ->join('sucursales as s', 's.id', '=', 'ss.id_sucursal')
            ->join('productos as p', 'p.id', '=', 'ss.id_producto')
            ->select('s.nombre as sucursal', 'p.nombre as producto', 'p.unidad_medida', 'ss.cantidad')
            ->where('ss.cantidad', '<', $umbralStock)
            ->orderBy('s.nombre')
            ->orderBy('ss.cantidad', 'asc')
            ->limit(50)
            ->get();

        /**
         * =========================================================
         * 5) KPIs rápidos (tarjetas)
         * =========================================================
         */
        $ventasHoy = (int) DB::table('ventas')
            ->whereDate('fecha_venta', today())
            ->sum('cantidad_ventas');

        $ventasUltimos7 = (int) DB::table('ventas')
            ->where('fecha_venta', '>=', now()->subDays(7))
            ->sum('cantidad_ventas');

        $ventasUltimos30 = (int) DB::table('ventas')
            ->where('fecha_venta', '>=', now()->subDays(30))
            ->sum('cantidad_ventas');

        return view('admin.dashboard', compact(
            'diasVentas', 'diasTop', 'umbralStock',
            'ventasHoy', 'ventasUltimos7', 'ventasUltimos30',
            'ventasPorDia', 'topInsumos', 'topVendedores', 'stockBajo'
        ));
    }
}
