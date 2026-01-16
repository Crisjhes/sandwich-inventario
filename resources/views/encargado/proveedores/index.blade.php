@extends('layouts.app')
@section('title','Proveedores')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Proveedores</h1>
        <a class="px-4 py-2 bg-blue-600 text-white rounded"
           href="{{ route('encargado.proveedores.create') }}">Nuevo</a>
    </div>

    <form class="mb-4">
        <input name="q" value="{{ $q }}" class="border rounded p-2 w-full" placeholder="Buscar proveedor...">
    </form>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Teléfono</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Activo</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($proveedores as $p)
                <tr class="border-t">
                    <td class="p-3">{{ $p->nombre }}</td>
                    <td class="p-3">{{ $p->telefono ?? '-' }}</td>
                    <td class="p-3">{{ $p->email ?? '-' }}</td>
                    <td class="p-3">{{ $p->activo ? 'SI' : 'NO' }}</td>
                    <td class="p-3 flex gap-3">
                        <a class="underline text-blue-600"
                           href="{{ route('encargado.proveedores.edit', $p->id) }}">Editar</a>

                        <form method="POST" action="{{ route('encargado.proveedores.destroy', $p->id) }}"
                              onsubmit="return confirm('¿Desactivar proveedor?')">
                            @csrf
                            @method('DELETE')
                            <button class="underline text-red-600">Desactivar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="border-t"><td class="p-3" colspan="5">Sin registros</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $proveedores->links() }}</div>
@endsection
