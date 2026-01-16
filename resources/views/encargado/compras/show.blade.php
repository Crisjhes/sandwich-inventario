@extends('layouts.app')
@section('title','Detalle compra')

@section('content')
    @if(session('ok'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-700 text-sm">
            {{ session('ok') }}
        </div>
    @endif

    <div class="mb-4">
        <h1 class="text-xl font-semibold">Compra #{{ $compra->id }}</h1>
        <p class="text-sm text-gray-600">
            Proveedor: <span class="font-medium">{{ $compra->proveedor?->nombre ?? '-' }}</span> |
            Fecha: <span class="font-medium">{{ $compra->fecha_compra }}</span>
        </p>
        @if($compra->observacion)
            <p class="text-sm text-gray-600 mt-1">Obs: {{ $compra->observacion }}</p>
        @endif
    </div>

    <div class="bg-white border rounded p-4 mb-4">
        <div class="text-sm text-gray-600">Total</div>
        <div class="text-2xl font-semibold">
            {{ $compra->total !== null ? number_format($compra->total, 3) : '—' }}
        </div>
        <p class="text-xs text-gray-500 mt-1">
            Nota: El stock y kardex se actualizaron al insertar cada detalle (trigger).
        </p>
    </div>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Producto</th>
                <th class="p-3 text-left">Unidad</th>
                <th class="p-3 text-left">Cantidad</th>
                <th class="p-3 text-left">Costo unit.</th>
                <th class="p-3 text-left">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @forelse($compra->detalles as $d)
                <tr class="border-t">
                    <td class="p-3">{{ $d->producto?->nombre ?? '-' }}</td>
                    <td class="p-3">{{ $d->producto?->unidad_medida ?? '-' }}</td>
                    <td class="p-3">{{ number_format($d->cantidad, 3) }}</td>
                    <td class="p-3">{{ $d->costo_unitario !== null ? number_format($d->costo_unitario, 3) : '-' }}</td>
                    <td class="p-3">{{ $d->subtotal !== null ? number_format($d->subtotal, 3) : '-' }}</td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="5">Sin detalles.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex gap-3">
        <a href="{{ route('encargado.compras.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">
            Volver
        </a>
        <a href="{{ route('encargado.inventario.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Ver inventario sucursal
        </a>
    </div>
@endsection
