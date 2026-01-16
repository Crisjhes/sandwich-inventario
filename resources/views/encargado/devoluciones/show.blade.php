@extends('layouts.app')

@section('title', 'Detalle Devolución')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Detalle devolución #{{ $devolucion->id }}</h1>

        <a href="{{ route('encargado.devoluciones.index') }}"
           class="px-4 py-2 border rounded hover:bg-gray-50">
            Volver
        </a>
    </div>

    <div class="bg-white border rounded p-4 mb-4 text-sm grid grid-cols-1 md:grid-cols-2 gap-3">
        <div><strong>Fecha:</strong> {{ $devolucion->fecha_devolucion }}</div>
        <div><strong>Vendedor:</strong> {{ $devolucion->vendedor?->nombre }}</div>
        <div><strong>Encargado:</strong> {{ $devolucion->encargado?->nombre }}</div>
        <div><strong>Observación:</strong> {{ $devolucion->observacion ?? '-' }}</div>
    </div>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Producto</th>
                <th class="text-left p-3">Cantidad</th>
            </tr>
            </thead>
            <tbody>
            @forelse($devolucion->detalles as $d)
                <tr class="border-t">
                    <td class="p-3">{{ $productosMap[$d->id_producto] ?? ('#'.$d->id_producto) }}</td>
                    <td class="p-3">{{ $d->cantidad }}</td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="2">No hay detalles.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
