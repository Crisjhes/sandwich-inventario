@extends('layouts.app')

@section('title', 'Kardex del producto')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-semibold">Kardex - {{ $producto->nombre }}</h1>
            <p class="text-sm text-gray-600">
                Stock actual en sucursal: <strong>{{ $stockActual }}</strong> {{ $producto->unidad_medida }}
            </p>
        </div>

        <a href="{{ route('encargado.inventario.index') }}" class="px-3 py-2 border rounded hover:bg-gray-50">
            Volver al inventario
        </a>
    </div>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Fecha</th>
                    <th class="text-left p-3">Tipo</th>
                    <th class="text-left p-3">Cantidad</th>
                    <th class="text-left p-3">Vendedor</th>
                    <th class="text-left p-3">Responsable</th>
                    <th class="text-left p-3">Referencia</th>
                    <th class="text-left p-3">Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $m)
                    @php
                        $esSalida = ((float)$m->cantidad) < 0;
                    @endphp

                    <tr class="border-t">
                        <td class="p-3">{{ $m->fecha_movimiento }}</td>
                        <td class="p-3">{{ $m->tipo_movimiento }}</td>
                        <td class="p-3">
                            <span class="{{ $esSalida ? 'text-red-700' : 'text-green-700' }}">
                                {{ $m->cantidad }}
                            </span>
                        </td>
                        <td class="p-3">{{ $m->vendedor ?? '-' }}</td>
                        <td class="p-3">{{ $m->responsable ?? '-' }}</td>
                        <td class="p-3">
                            {{ $m->referencia_tabla }} #{{ $m->referencia_id }}
                        </td>
                        <td class="p-3">{{ $m->nota ?? '-' }}</td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="7">No hay movimientos registrados para este producto.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $movimientos->links() }}
    </div>
@endsection
