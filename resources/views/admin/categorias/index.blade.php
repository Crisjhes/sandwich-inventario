@extends('layouts.app')
@section('title','Categorías')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Categorías</h1>
        <a class="px-4 py-2 bg-blue-600 text-white rounded" href="{{ route('admin.categorias.create') }}">Nueva</a>
    </div>

    <form class="mb-4">
        <input name="q" value="{{ $q }}" class="border rounded p-2 w-full" placeholder="Buscar categoría...">
    </form>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Activo</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $c)
                    <tr class="border-t">
                        <td class="p-3">{{ $c->nombre }}</td>
                        <td class="p-3">{{ $c->activo ? 'SI' : 'NO' }}</td>
                        <td class="p-3 flex gap-3">
                            <a class="underline text-blue-600" href="{{ route('admin.categorias.edit', $c->id) }}">Editar</a>

                            <form method="POST" action="{{ route('admin.categorias.destroy', $c->id) }}"
                                  onsubmit="return confirm('¿Desactivar categoría?')">
                                @csrf
                                @method('DELETE')
                                <button class="underline text-red-600" type="submit">Desactivar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t"><td class="p-3" colspan="3">Sin registros</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categorias->links() }}</div>
@endsection
