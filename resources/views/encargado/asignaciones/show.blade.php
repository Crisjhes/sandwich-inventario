@extends('layouts.app')

@section('title', 'Detalle Asignación')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Detalle de asignación #{{ $asignacion->id }}</h1>

        <a href="{{ route('encargado.asignaciones.index') }}"
           class="px-4 py-2 border rounded hover:bg-gray-50">
            Volver
        </a>
    </div>

    <div class="bg-white border rounded p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div><strong>Fecha:</strong> {{ $asignacion->fecha_asignacion }}</div>
            <div><strong>Vendedor:</strong> {{ $asignacion->vendedor?->nombre }}</div>
            <div><strong>Encargado:</strong> {{ $asignacion->encargado?->nombre }}</div>
            <div><strong>Observación:</strong> {{ $asignacion->observacion ?? '-' }}</div>
        </div>
    </div>

    <div class="bg-white border rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Producto</th>
                    <th class="text-left p-3">Unidad</th>
                    <th class="text-left p-3">Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asignacion->detalles as $d)
                    <tr class="border-t">
                        <td class="p-3">{{ $d->producto?->nombre }}</td>
                        <td class="p-3">{{ $d->producto?->unidad_medida }}</td>
                        <td class="p-3">{{ $d->cantidad }}</td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="3">No hay detalles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
