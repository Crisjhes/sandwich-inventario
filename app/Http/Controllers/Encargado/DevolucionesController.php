<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDevolucionRequest;
use App\Models\Devolucion;
use App\Models\DevolucionDetalle;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class DevolucionesController extends Controller
{
    /**
     * =========================================================
     * Encargado - Devoluciones
     * =========================================================
     * index(): listado de devoluciones de la sucursal
     * create(): formulario (seleccionar vendedor + productos desde su stock)
     * store(): guarda cabecera + detalles en transacción (triggers hacen stock/kardex)
     * show(): ver detalle
     * stockVendedor(): endpoint JSON para cargar stock del vendedor en el formulario
     * =========================================================
     */

    public function index()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $devoluciones = Devolucion::with(['vendedor'])
            ->where('id_sucursal', $user->id_sucursal)
            ->orderByDesc('fecha_devolucion')
            ->paginate(15);

        return view('encargado.devoluciones.index', compact('devoluciones'));
    }

    public function create()
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        // Vendedores activos de la misma sucursal
        $vendedores = User::query()
            ->where('rol', 'vendedor')
            ->where('activo', 1)
            ->where('id_sucursal', $user->id_sucursal)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return view('encargado.devoluciones.create', compact('vendedores'));
    }

    public function store(StoreDevolucionRequest $request)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        // Validación de negocio: vendedor debe ser de la misma sucursal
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

                // 1) Cabecera
                $devolucion = Devolucion::create([
                    'id_sucursal' => $user->id_sucursal,
                    'id_encargado' => $user->id,
                    'id_vendedor' => $request->integer('id_vendedor'),
                    'fecha_devolucion' => now(),
                    'observacion' => $request->input('observacion'),
                ]);

                // 2) Detalles (dispara trigger por cada insert)
                foreach ($request->input('detalles') as $fila) {
                    DevolucionDetalle::create([
                        'id_devolucion' => $devolucion->id,
                        'id_producto' => (int) $fila['id_producto'],
                        'cantidad' => (float) $fila['cantidad'],
                    ]);
                }
            });

            return redirect()
                ->route('encargado.devoluciones.index')
                ->with('ok', 'Devolución registrada. El stock se movió automáticamente por triggers.');

        } catch (QueryException $e) {
            // Si el trigger rechaza (stock insuficiente del vendedor), caerá aquí.
            return back()
                ->withInput()
                ->withErrors(['error' => 'Error al devolver: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        $devolucion = Devolucion::with(['vendedor', 'encargado', 'detalles'])
            ->where('id_sucursal', $user->id_sucursal)
            ->findOrFail($id);

        // Traer nombres de producto para los detalles (sin modelo extra)
        $productosMap = DB::table('productos')->pluck('nombre', 'id');

        return view('encargado.devoluciones.show', compact('devolucion', 'productosMap'));
    }

    /**
     * Endpoint JSON:
     * Devuelve stock del vendedor (productos con cantidad > 0)
     * para que el formulario permita seleccionar solo lo que tiene.
     */
    public function stockVendedor(int $id_vendedor)
    {
        $user = auth()->user();
        abort_if(!$user->id_sucursal, 403, 'El encargado no tiene sucursal asignada.');

        // Verifica vendedor de la sucursal
        $vendedorOk = DB::table('users')
            ->where('id', $id_vendedor)
            ->where('rol', 'vendedor')
            ->where('activo', 1)
            ->where('id_sucursal', $user->id_sucursal)
            ->exists();

        abort_if(!$vendedorOk, 404, 'Vendedor no válido.');

        $items = DB::table('stock_vendedor as sv')
            ->join('productos as p', 'p.id', '=', 'sv.id_producto')
            ->where('sv.id_sucursal', $user->id_sucursal)
            ->where('sv.id_vendedor', $id_vendedor)
            ->where('sv.cantidad', '>', 0)
            ->orderBy('p.nombre')
            ->get([
                'sv.id_producto',
                'p.nombre as producto',
                'p.unidad_medida',
                'sv.cantidad',
            ]);

        return response()->json($items);
    }
}
