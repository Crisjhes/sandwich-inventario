<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioSucursalController extends Controller
{
    /**
     * =========================================================
     * MÓDULO: Inventario por sucursal (Encargado)
     * =========================================================
     * Objetivo:
     * - Mostrar el stock actual del ALMACÉN de la sucursal del encargado (stock_sucursal).
     * - Permitir filtros (texto, categoría, bajo stock, sin stock).
     * - Mostrar tarjetas resumen (sucursal, con stock, en alerta).
     * - Permitir ver Kardex por producto (movimientos_inventario).
     *
     * Tablas involucradas:
     * - stock_sucursal
     * - productos
     * - categorias
     * - sucursales
     * - movimientos_inventario
     * =========================================================
     */

    /**
     * =========================================================
     * Pantalla principal: Inventario del almacén de la sucursal
     * =========================================================
     * Query params soportados:
     * - q: texto para buscar por nombre de producto
     * - categoria: id de categoría (opcional)
     * - solo_bajo: 1 => muestra solo cantidad <= mínimo (y opcionalmente >0)
     * - sin_stock: 1 => muestra solo cantidad = 0
     * - minimo: umbral numérico para alerta (default 20)
     */
    public function index(Request $request)
    {
        /**
         * =========================================================
         * 1) Contexto del usuario
         * =========================================================
         */
        $user = auth()->user();

        // El encargado debe tener sucursal asignada (regla operativa).
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        // ✅ FIX: definimos idSucursal una sola vez y lo usamos en todo el método.
        $idSucursal = (int) $user->id_sucursal;

        /**
         * =========================================================
         * 2) Parámetros de filtro
         * =========================================================
         */
        $q         = trim((string) $request->query('q', ''));
        $categoria = $request->query('categoria');
        $soloBajo  = $request->boolean('solo_bajo', false);
        $sinStock  = $request->boolean('sin_stock', false);
        $minimo    = (float) $request->query('minimo', 20);

        /**
         * =========================================================
         * 3) Categorías (para el filtro)
         * =========================================================
         */
        $categorias = DB::table('categorias')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        /**
         * =========================================================
         * 4) Query principal del inventario (almacén)
         * =========================================================
         * - Usamos LEFT JOIN para mostrar productos aunque aún no tengan fila
         *   en stock_sucursal => cantidad = 0.000 (útil para detectar faltantes).
         */
        $query = DB::table('productos as p')
            ->join('categorias as c', 'c.id', '=', 'p.id_categoria')
            ->leftJoin('stock_sucursal as ss', function ($join) use ($idSucursal) {
                $join->on('ss.id_producto', '=', 'p.id')
                    ->where('ss.id_sucursal', '=', $idSucursal);
            })
            ->where('p.activo', 1)
            ->select(
                'p.id as id_producto',
                'p.nombre as producto',
                'p.unidad_medida',
                'c.nombre as categoria',
                DB::raw('IFNULL(ss.cantidad, 0.000) as cantidad')
            );

        // Filtro por texto
        if ($q !== '') {
            $query->where('p.nombre', 'like', "%{$q}%");
        }

        // Filtro por categoría
        if ($categoria !== null && $categoria !== '') {
            $query->where('p.id_categoria', (int) $categoria);
        }

        /**
         * Nota técnica:
         * "cantidad" es un alias calculado (IFNULL(...)).
         * Para filtrar por alias usamos HAVING.
         */
        if ($sinStock) {
            $query->having('cantidad', '=', 0);
        }

        if ($soloBajo) {
            // Si quieres excluir cero en "bajo", descomenta esta línea:
            // $query->having('cantidad', '>', 0);
            $query->having('cantidad', '<=', $minimo);
        }

        $items = $query
            ->orderBy('categoria')
            ->orderBy('producto')
            ->paginate(20)
            ->withQueryString();

        /**
         * =========================================================
         * 5) Resumen del almacén (tarjetas superiores)
         * =========================================================
         * Estas métricas NO dependen de la paginación.
         */
        $sucursalNombre = DB::table('sucursales')
            ->where('id', $idSucursal)
            ->value('nombre');

        $totalConStock = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('cantidad', '>', 0)
            ->count();

        $totalEnAlerta = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('cantidad', '>', 0)
            ->where('cantidad', '<=', $minimo)
            ->count();

        /**
         * =========================================================
         * 6) Filtros para la vista
         * =========================================================
         */
        $filtros = [
            'q' => $q,
            'categoria' => $categoria,
            'solo_bajo' => $soloBajo,
            'sin_stock' => $sinStock,
        ];

        /**
         * =========================================================
         * 7) Retorno
         * =========================================================
         */
        return view('encargado.inventario.index', [
            'items' => $items,
            'categorias' => $categorias,
            'minimo' => $minimo,
            'filtros' => $filtros,
            'sucursalNombre' => $sucursalNombre,
            'totalConStock' => $totalConStock,
            'totalEnAlerta' => $totalEnAlerta,
        ]);
    }

    /**
     * =========================================================
     * Kardex por producto (ruta recomendada)
     * =========================================================
     * Muestra movimientos_inventario para un producto, filtrado por:
     * - sucursal del encargado
     * - tipo (opcional)
     * - rango de fechas (opcional)
     */
    public function kardex($producto)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $idSucursal = (int) $user->id_sucursal;

        $tipo  = request('tipo', 'all');
        $desde = request('desde');
        $hasta = request('hasta');

        $tiposValidos = [
            'all',
            'compra',
            'asignacion_a_vendedor',
            'devolucion_a_sucursal',
            'consumo_por_venta',
            'ajuste',
        ];

        if (!in_array($tipo, $tiposValidos, true)) {
            $tipo = 'all';
        }

        $productoRow = DB::table('productos')
            ->where('id', $producto)
            ->first(['id', 'nombre', 'unidad_medida']);

        abort_if(!$productoRow, 404, 'Producto no encontrado.');

        $movimientos = DB::table('movimientos_inventario as mi')
            ->leftJoin('users as v', 'v.id', '=', 'mi.id_vendedor')
            ->leftJoin('users as r', 'r.id', '=', 'mi.id_usuario_responsable')
            ->select([
                'mi.fecha_movimiento',
                'mi.tipo_movimiento',
                'mi.cantidad',
                'mi.referencia_tabla',
                'mi.referencia_id',
                'mi.nota',
                DB::raw('v.nombre as vendedor'),
                DB::raw('r.nombre as responsable'),
            ])
            ->where('mi.id_sucursal', $idSucursal)
            ->where('mi.id_producto', $productoRow->id)
            ->when($tipo !== 'all', fn($q) => $q->where('mi.tipo_movimiento', $tipo))
            ->when($desde, fn($q) => $q->whereDate('mi.fecha_movimiento', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('mi.fecha_movimiento', '<=', $hasta))
            ->orderByDesc('mi.fecha_movimiento')
            ->paginate(25)
            ->withQueryString();

        return view('encargado.inventario.kardex', compact(
            'productoRow', 'movimientos', 'tipo', 'desde', 'hasta'
        ));
    }

    /**
     * =========================================================
     * (Opcional/Legacy) showProducto
     * =========================================================
     * NOTA:
     * - Este método es redundante si ya usas kardex().
     * - Lo dejo para no romperte nada, pero lo ideal es tener SOLO 1.
     */
    public function showProducto(Request $request, int $id_producto)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $idSucursal = (int) $user->id_sucursal;

        $producto = DB::table('productos')
            ->where('id', $id_producto)
            ->first(['id', 'nombre', 'unidad_medida']);

        abort_if(!$producto, 404, 'Producto no encontrado.');

        $stockActual = DB::table('stock_sucursal')
            ->where('id_sucursal', $idSucursal)
            ->where('id_producto', $id_producto)
            ->value('cantidad');

        $stockActual = $stockActual ?? 0;

        $movimientos = DB::table('movimientos_inventario as mi')
            ->leftJoin('users as u', 'u.id', '=', 'mi.id_usuario_responsable')
            ->leftJoin('users as v', 'v.id', '=', 'mi.id_vendedor')
            ->where('mi.id_sucursal', $idSucursal)
            ->where('mi.id_producto', $id_producto)
            ->orderByDesc('mi.fecha_movimiento')
            ->select(
                'mi.id',
                'mi.fecha_movimiento',
                'mi.tipo_movimiento',
                'mi.referencia_tabla',
                'mi.referencia_id',
                'mi.cantidad',
                'mi.nota',
                'u.nombre as responsable',
                'v.nombre as vendedor'
            )
            ->paginate(30)
            ->withQueryString();

        return view('encargado.inventario.producto', [
            'producto' => $producto,
            'stockActual' => $stockActual,
            'movimientos' => $movimientos,
        ]);
    }
}
