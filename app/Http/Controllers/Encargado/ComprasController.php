<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use App\Http\Requests\Encargado\StoreCompraRequest;
use App\Models\Compra;
use App\Models\CompraDetalle;
use Illuminate\Support\Facades\DB;

class ComprasController extends Controller
{
    /**
     * =========================================================
     * ENCARGADO - COMPRAS (reposiciones)
     * =========================================================
     * Flujo:
     * - index(): lista compras (por sucursal del encargado)
     * - create(): formulario (proveedores + productos)
     * - store(): guarda cabecera + detalles (transacción)
     *            el TRIGGER se encarga de:
     *            - sumar stock_sucursal
     *            - registrar movimientos_inventario
     * - show(): ver detalle de compra
     * =========================================================
     */

    public function index()
    {
        $user = auth()->user();
        $idSucursal = $user->id_sucursal;

        $q = request('q');

        $compras = Compra::query()
            ->with('proveedor')
            ->where('id_sucursal', $idSucursal)
            ->when($q, function ($query) use ($q) {
                $query->where('observacion', 'like', "%$q%")
                      ->orWhereHas('proveedor', fn($p) => $p->where('nombre', 'like', "%$q%"));
            })
            ->orderByDesc('fecha_compra')
            ->paginate(15)
            ->withQueryString();

        return view('encargado.compras.index', compact('compras', 'q'));
    }

    public function create()
    {
        $user = auth()->user();

        /**
         * =========================================================
         * Proveedores activos
         * =========================================================
         */
        $proveedores = DB::table('proveedores')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        /**
         * =========================================================
         * Productos activos
         * - Normalmente compras se hacen de insumos (pero puedes permitir todos)
         * - Aquí incluimos todos activos para flexibilidad
         * =========================================================
         */
        $productos = DB::table('productos')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'unidad_medida', 'tipo']);

        return view('encargado.compras.create', compact('proveedores', 'productos'));
    }

    public function store(StoreCompraRequest $request)
    {
        $user = auth()->user();

        // Encargado debe tener sucursal asignada
        if (!$user->id_sucursal) {
            return back()->withErrors(['id_sucursal' => 'El encargado no tiene sucursal asignada.'])
                         ->withInput();
        }

        $idSucursal = $user->id_sucursal;

        /**
         * =========================================================
         * Transacción:
         * - Creamos cabecera en compras
         * - Creamos cada compra_detalle
         * - Calculamos total (opcional)
         *
         * IMPORTANTE:
         * - El trigger trg_compra_detalles_ai se ejecuta al insertar
         *   cada detalle, actualizando stock y kardex.
         * =========================================================
         */
        try {
            $compra = DB::transaction(function () use ($request, $user, $idSucursal) {

                $fecha = $request->input('fecha_compra') ?? now();

                // 1) Cabecera
                $compra = Compra::create([
                    'id_sucursal'   => $idSucursal,
                    'id_proveedor'  => $request->integer('id_proveedor'),
                    'id_encargado'  => $user->id,
                    'fecha_compra'  => $fecha,
                    'observacion'   => $request->input('observacion'),
                    'total'         => 0, // se recalcula abajo
                ]);

                // 2) Detalles + total
                $total = 0;

                foreach ($request->input('detalles') as $det) {
                    $cantidad = (float) $det['cantidad'];
                    $costo = isset($det['costo_unitario']) && $det['costo_unitario'] !== ''
                        ? (float) $det['costo_unitario']
                        : null;

                    $subtotal = $costo !== null ? $cantidad * $costo : null;

                    CompraDetalle::create([
                        'id_compra'     => $compra->id,
                        'id_producto'   => (int) $det['id_producto'],
                        'cantidad'      => $cantidad,
                        'costo_unitario'=> $costo,
                        'subtotal'      => $subtotal,
                    ]);

                    if ($subtotal !== null) {
                        $total += $subtotal;
                    }
                }

                // 3) Guardar total si aplica
                $compra->update([
                    'total' => $total > 0 ? $total : null,
                ]);

                return $compra;
            });

            return redirect()->route('encargado.compras.show', $compra->id)
                ->with('ok', 'Compra registrada. El stock y kardex se actualizaron automáticamente.');

        } catch (\Throwable $e) {
            return back()
                ->withErrors(['error' => 'No se pudo registrar la compra: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show(Compra $compra)
    {
        $user = auth()->user();

        // Seguridad: solo ver compras de su sucursal
        abort_if($compra->id_sucursal !== $user->id_sucursal, 403);

        $compra->load(['proveedor', 'detalles.producto']);

        return view('encargado.compras.show', compact('compra'));
    }
}
