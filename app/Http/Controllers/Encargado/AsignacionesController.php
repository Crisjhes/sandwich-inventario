<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAsignacionRequest;
use App\Models\Asignacion;
use App\Models\AsignacionDetalle;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class AsignacionesController extends Controller
{
    /**
     * =========================================================
     * Encargado: Asignaciones
     *
     * Flujo:
     * - index(): lista asignaciones de la sucursal del encargado
     * - create(): formulario (vendedores + productos + stock sucursal)
     * - store(): crea cabecera + detalles en transacción
     *            (trigger se encarga de mover stock y kardex)
     * - show(): muestra asignación y sus detalles
     * =========================================================
     */

    public function index()
    {
        $user = auth()->user();

        // Encargado normalmente trabaja con una sucursal asignada
        // (si no tiene, esto es un error de configuración).
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $asignaciones = Asignacion::with(['vendedor'])
            ->where('id_sucursal', $user->id_sucursal)
            ->orderByDesc('fecha_asignacion')
            ->paginate(15);

        return view('encargado.asignaciones.index', compact('asignaciones'));
    }

    public function create()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        /**
         * Vendedores disponibles:
         * - rol = vendedor
         * - activo = 1
         * - misma sucursal (recomendado para control)
         */
        $vendedores = User::query()
            ->where('rol', 'vendedor')
            ->where('activo', 1)
            ->where('id_sucursal', $user->id_sucursal)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        /**
         * Productos:
         * - activos = 1
         * - tipo insumo (recomendado, pero si quieres asignar todo, quita el where)
         */
        $productos = Producto::query()
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'unidad_medida']);

        /**
         * Stock actual de la sucursal (para mostrar disponibilidad en el formulario).
         * Usamos Query Builder porque stock_sucursal tiene PK compuesta.
         */
        $stockSucursal = DB::table('stock_sucursal as ss')
            ->select('ss.id_producto', 'ss.cantidad')
            ->where('ss.id_sucursal', $user->id_sucursal)
            ->pluck('cantidad', 'id_producto'); // [id_producto => cantidad]

        return view('encargado.asignaciones.create', compact('vendedores', 'productos', 'stockSucursal'));
    }

    public function store(StoreAsignacionRequest $request)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        /**
         * Validación adicional de negocio (NO de stock):
         * Aseguramos que el vendedor pertenece a la misma sucursal
         * (para evitar asignar por error a otra sucursal).
         */
        $vendedor = User::query()
            ->where('id', $request->integer('id_vendedor'))
            ->where('rol', 'vendedor')
            ->where('activo', 1)
            ->where('id_sucursal', $user->id_sucursal)
            ->first();

        if (!$vendedor) {
            return back()->withInput()->withErrors([
                'id_vendedor' => 'El vendedor seleccionado no pertenece a su sucursal o no es válido.',
            ]);
        }

        try {
            DB::transaction(function () use ($request, $user) {

                // 1) Crear cabecera de asignación
                $asignacion = Asignacion::create([
                    'id_sucursal' => $user->id_sucursal,
                    'id_encargado' => $user->id,
                    'id_vendedor' => $request->integer('id_vendedor'),
                    'fecha_asignacion' => now(),
                    'observacion' => $request->input('observacion'),
                ]);

                // 2) Insertar detalles
                //    IMPORTANTE: aquí se dispara el trigger, uno por uno.
                foreach ($request->input('detalles') as $fila) {
                    AsignacionDetalle::create([
                        'id_asignacion' => $asignacion->id,
                        'id_producto' => (int)$fila['id_producto'],
                        'cantidad' => (float)$fila['cantidad'],
                    ]);
                }
            });

            return redirect()
                ->route('encargado.asignaciones.index')
                ->with('ok', 'Asignación creada correctamente. El stock se movió automáticamente por triggers.');

        } catch (QueryException $e) {
            /**
             * Si el trigger hace SIGNAL (stock insuficiente), caerá aquí.
             * Importante: como estamos dentro de transaction, todo se revierte.
             */
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $asignacion = Asignacion::with(['vendedor', 'encargado', 'detalles.producto'])
            ->where('id_sucursal', $user->id_sucursal)
            ->findOrFail($id);

        return view('encargado.asignaciones.show', compact('asignacion'));
    }
}
