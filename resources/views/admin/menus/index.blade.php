@extends('layouts.app')
@section('title','Menús')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Menús</h1>
        <a class="px-4 py-2 bg-blue-600 text-white rounded" href="{{ route('admin.menus.create') }}">Nuevo</a>
    </div>

    <form class="mb-4">
        <input name="q" value="{{ $q }}" class="border rounded p-2 w-full" placeholder="Buscar por nombre o código...">
    </form>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Código</th>
                <th class="p-3 text-left">Activo</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($menus as $m)
                <tr class="border-t">
                    <td class="p-3">{{ $m->nombre }}</td>
                    <td class="p-3">{{ $m->codigo }}</td>
                    <td class="p-3">{{ $m->activo ? 'SI' : 'NO' }}</td>
                    <td class="p-3 flex gap-3">
                        <a class="underline text-blue-600" href="{{ route('admin.menus.edit', $m->id) }}">Editar</a>

                        <a class="underline text-green-700" href="{{ route('admin.recetas.index', $m->id) }}">
                            Receta
                        </a>

                        <form method="POST" action="{{ route('admin.menus.destroy', $m->id) }}"
                              onsubmit="return confirm('¿Desactivar menú?')">
                            @csrf
                            @method('DELETE')
                            <button class="underline text-red-600" type="submit">Desactivar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="border-t"><td class="p-3" colspan="4">Sin registros</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $menus->links() }}</div>
@endsection
