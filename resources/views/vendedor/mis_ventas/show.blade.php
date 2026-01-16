@extends('layouts.app')

@section('title', 'Detalle de venta')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Venta #{{ $venta->id }}</h1>
        <a href="{{ route('vendedor.mis_ventas') }}" class="px-3 py-2 border rounded hover:bg-gray-50">
            Volver
        </a>
    </div>

    <div class="bg-white border rounded p-4 mb-4 text-sm">
        <div><strong>Fecha:</strong> {{ $venta->fecha_venta }}</div>
        <div><strong>Cantidad ventas:</strong> {{ $venta->cantidad_ventas }}</div>
        <div><strong>Observación:</strong> {{ $venta->observacion ?? '-' }}</div>
    </div>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Insumo</th>
                <th class="text-left p-3">Unidad</th>
                <th class="text-left p-3">Cantidad consumida</th>
            </tr>
            </thead>
            <tbody>
            @forelse($consumos as $c)
                <tr class="border-t">
                    <td class="p-3">{{ $c->producto }}</td>
                    <td class="p-3">{{ $c->unidad_medida }}</td>
                    <td class="p-3">{{ $c->cantidad_total }}</td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="3">No hay consumos registrados (revisa receta del menú).</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
