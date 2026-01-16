<?php

namespace App\Http\Controllers\Encargado;

use App\Http\Controllers\Controller;
use App\Http\Requests\Encargado\StoreProveedorRequest;
use App\Http\Requests\Encargado\UpdateProveedorRequest;
use App\Models\Proveedor;

class ProveedoresController extends Controller
{
    /**
     * =========================================================
     * ENCARGADO - CRUD PROVEEDORES
     * =========================================================
     */

    public function index()
    {
        $q = request('q');

        $proveedores = Proveedor::query()
            ->when($q, fn($query) => $query->where('nombre', 'like', "%$q%"))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('encargado.proveedores.index', compact('proveedores', 'q'));
    }

    public function create()
    {
        return view('encargado.proveedores.create');
    }

    public function store(StoreProveedorRequest $request)
    {
        Proveedor::create([
            'nombre' => $request->input('nombre'),
            'contacto' => $request->input('contacto'),
            'telefono' => $request->input('telefono'),
            'email' => $request->input('email'),
            'direccion' => $request->input('direccion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('encargado.proveedores.index')->with('ok', 'Proveedor creado.');
    }

    public function edit(Proveedor $proveedore)
    {
        // OJO: el nombre del param puede quedar como $proveedore por el resource
        return view('encargado.proveedores.edit', ['proveedor' => $proveedore]);
    }

    public function update(UpdateProveedorRequest $request, Proveedor $proveedore)
    {
        $proveedore->update([
            'nombre' => $request->input('nombre'),
            'contacto' => $request->input('contacto'),
            'telefono' => $request->input('telefono'),
            'email' => $request->input('email'),
            'direccion' => $request->input('direccion'),
            'activo' => (int) $request->boolean('activo'),
        ]);

        return redirect()->route('encargado.proveedores.index')->with('ok', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedore)
    {
        $proveedore->update(['activo' => 0]);
        return redirect()->route('encargado.proveedores.index')->with('ok', 'Proveedor desactivado.');
    }
}
