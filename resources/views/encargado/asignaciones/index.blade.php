@extends('layouts.app')

@section('title', 'Asignaciones - Encargado')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Asignaciones</h1>

        <a href="{{ route('encargado.asignaciones.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Nueva asignación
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
                @forelse($asignaciones as $a)
                    <tr class="border-t">
                        <td class="p-3">{{ $a->fecha_asignacion }}</td>
                        <td class="p-3">{{ $a->vendedor?->nombre }}</td>
                        <td class="p-3">{{ $a->observacion }}</td>
                        <td class="p-3">
                            <a class="underline text-blue-600"
                               href="{{ route('encargado.asignaciones.show', $a->id) }}">
                                Ver detalle
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="4">No hay asignaciones registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $asignaciones->links() }}
    </div>
@endsection
