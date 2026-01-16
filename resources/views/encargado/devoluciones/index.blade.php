@extends('layouts.app')

@section('title', 'Devoluciones')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Devoluciones</h1>

        <a href="{{ route('encargado.devoluciones.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Nueva devolución
        </a>
    </div>

    <div class="bg-white border rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Fecha</th>
                <th class="text-left p-3">Vendedor</th>
                <th class="text-left p-3">Observación</th>
                <th class="text-left p-3">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($devoluciones as $d)
                <tr class="border-t">
                    <td class="p-3">{{ $d->fecha_devolucion }}</td>
                    <td class="p-3">{{ $d->vendedor?->nombre }}</td>
                    <td class="p-3">{{ $d->observacion }}</td>
                    <td class="p-3">
                        <a class="underline text-blue-600"
                           href="{{ route('encargado.devoluciones.show', $d->id) }}">
                            Ver detalle
                        </a>
                    </td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="4">No hay devoluciones registradas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $devoluciones->links() }}
    </div>
@endsection
