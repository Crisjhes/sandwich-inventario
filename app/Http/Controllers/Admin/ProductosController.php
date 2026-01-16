<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductoRequest;
use App\Http\Requests\Admin\UpdateProductoRequest;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ProductosController extends Controller
{
    /**
     * =========================================================
     * ADMIN - CRUD PRODUCTOS
     * =========================================================
     */

    public function index()
    {
        $q = request('q');

        $productos = Producto::query()
            ->with('categoria')
            ->when($q, fn($query) =>
                $query->where('nombre', 'like', "%$q%")
            )
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.productos.index', compact('productos', 'q'));
    }

    public function create()
    {
        $categorias = DB::table('categorias')->where('activo', 1)->orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(StoreProductoRequest $request)
    {
        Producto::create([
            'id_categoria' => $request->integer('id_categoria'),
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'tipo' => $request->input('tipo'),
            'unidad_medida' => $request->input('unidad_medida'),
            'costo_referencial' => $request->input('costo_referencial'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto creado.');
    }

    public function edit(Producto $producto)
    {
        $categorias = DB::table('categorias')->orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update([
            'id_categoria' => $request->integer('id_categoria'),
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'tipo' => $request->input('tipo'),
            'unidad_medida' => $request->input('unidad_medida'),
            'costo_referencial' => $request->input('costo_referencial'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        $producto->update(['activo' => 0]);
        return redirect()->route('admin.productos.index')->with('ok', 'Producto desactivado.');
    }
}
