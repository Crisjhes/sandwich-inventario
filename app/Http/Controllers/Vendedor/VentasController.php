<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVentaRequest;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class VentasController extends Controller
{
    /**
     * =========================================================
     * VENDEDOR - VENTAS
     * =========================================================
     * create(): muestra formulario para registrar venta
     * store(): inserta venta en tabla ventas
     *
     * IMPORTANTÍSIMO:
     * - El descuento de insumos lo hace el trigger trg_ventas_ai
     * - Si no hay stock suficiente, el trigger lanzará error (QueryException)
     * =========================================================
     */

    public function create()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El vendedor no tiene sucursal asignada.');

        $menus = DB::table('menus_venta')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'codigo', 'nombre', 'descripcion']);

        // (Opcional útil) Mostrar stock actual del vendedor en el formulario
        $stock = DB::table('stock_vendedor as sv')
            ->join('productos as p', 'p.id', '=', 'sv.id_producto')
            ->where('sv.id_sucursal', $user->id_sucursal)
            ->where('sv.id_vendedor', $user->id)
            ->orderBy('p.nombre')
            ->get(['p.nombre as producto', 'p.unidad_medida', 'sv.cantidad']);

        return view('vendedor.ventas.create', compact('menus', 'stock'));
    }

    public function store(StoreVentaRequest $request)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El vendedor no tiene sucursal asignada.');

        try {
            /**
             * Usamos transacción para que:
             * - Si el trigger falla por stock insuficiente, no quede nada insertado.
             */
            DB::transaction(function () use ($request, $user) {

                DB::table('ventas')->insert([
                    'id_sucursal' => $user->id_sucursal,
                    'id_vendedor' => $user->id,
                    'id_menu' => $request->integer('id_menu'),
                    'fecha_venta' => now(),
                    'cantidad_ventas' => $request->integer('cantidad_ventas'),
                    'observacion' => $request->input('observacion'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // El trigger trg_ventas_ai se ejecuta aquí automáticamente y descuenta stock_vendedor.
            });

            return redirect()
                ->route('vendedor.mi_stock')
                ->with('ok', 'Venta registrada. Se descontaron insumos automáticamente.');

        } catch (QueryException $e) {
            // Este error normalmente será del trigger (stock insuficiente)
            return back()
                ->withInput()
                ->withErrors(['error' => 'No se pudo registrar la venta: ' . $e->getMessage()]);
        }
    }

    
    /**
     * =========================================================
     * AJAX: preview()
     * =========================================================
     * Calcula el consumo de insumos para un menú (id_menu) y una cantidad (cantidad_ventas),
     * comparando contra el stock actual del vendedor.
     *
     * Respuesta JSON:
     * - items: lista de insumos con:
     *   - producto
     *   - por_venta
     *   - necesario
     *   - disponible
     *   - falta
     * - ok: true si NO falta nada, false si falta algo
     * - mensaje: resumen para UX
     *
     * Seguridad:
     * - El vendedor solo puede preview con su propia sucursal.
     * =========================================================
     */
    public function preview()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El vendedor no tiene sucursal asignada.');

        $idMenu = (int) request()->query('id_menu');
        $cantidadVentas = (int) request()->query('cantidad_ventas', 1);

        // Validaciones básicas (ligeras) para el endpoint
        if ($idMenu <= 0 || $cantidadVentas <= 0) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Seleccione un menú y una cantidad válida.',
                'items' => [],
            ], 422);
        }

        /**
         * 1) Traemos la receta: menu_consumos para ese menú
         */
        $receta = DB::table('menu_consumos as mc')
            ->join('productos as p', 'p.id', '=', 'mc.id_producto_insumo')
            ->where('mc.id_menu', $idMenu)
            ->orderBy('p.nombre')
            ->get([
                'mc.id_producto_insumo as id_producto',
                'p.nombre as producto',
                'p.unidad_medida',
                'mc.cantidad_por_venta',
            ]);

        /**
         * Si no hay receta, informamos (esto ayuda al encargado a configurar)
         */
        if ($receta->isEmpty()) {
            return response()->json([
                'ok' => true,
                'mensaje' => 'Este menú no tiene receta configurada. No se descontarán insumos.',
                'items' => [],
            ]);
        }

        /**
         * 2) Traemos el stock del vendedor para esos productos
         */
        $idsProductos = $receta->pluck('id_producto')->all();

        $stock = DB::table('stock_vendedor')
            ->where('id_sucursal', $user->id_sucursal)
            ->where('id_vendedor', $user->id)
            ->whereIn('id_producto', $idsProductos)
            ->pluck('cantidad', 'id_producto'); // key: id_producto => cantidad

        /**
         * 3) Armamos el comparativo (necesario vs disponible)
         */
        $items = [];
        $faltantes = [];

        foreach ($receta as $r) {
            $necesario = (float) $r->cantidad_por_venta * $cantidadVentas;
            $disponible = (float) ($stock[$r->id_producto] ?? 0);

            $falta = 0;
            if ($disponible < $necesario) {
                $falta = $necesario - $disponible;
                $faltantes[] = $r->producto . ' (falta ' . number_format($falta, 3) . ')';
            }

            $items[] = [
                'id_producto' => (int) $r->id_producto,
                'producto' => $r->producto,
                'unidad_medida' => $r->unidad_medida,
                'por_venta' => (float) $r->cantidad_por_venta,
                'necesario' => (float) $necesario,
                'disponible' => (float) $disponible,
                'falta' => (float) $falta,
            ];
        }

        $ok = count($faltantes) === 0;

        return response()->json([
            'ok' => $ok,
            'mensaje' => $ok
                ? 'Stock suficiente. Puedes registrar la venta.'
                : 'Stock insuficiente: ' . implode(', ', $faltantes),
            'items' => $items,
        ]);
    }
}
