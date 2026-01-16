@extends('layouts.app')
@section('title', 'Kardex')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Kardex - {{ $productoRow->nombre }} ({{ $productoRow->unidad_medida }})</h1>
        <p class="text-sm text-gray-600">
            Historial de movimientos del producto en tu sucursal.
        </p>
    </div>

    {{-- =========================================================
       Filtros
       ========================================================= --}}
    <form method="GET" class="bg-white border rounded p-4 mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Tipo</label>
            <select name="tipo" class="border rounded p-2 w-full">
                @foreach(['all'=>'Todos','compra'=>'Compra','asignacion_a_vendedor'=>'Asignación a vendedor','devolucion_a_sucursal'=>'Devolución a sucursal','consumo_por_venta'=>'Consumo por venta','ajuste'=>'Ajuste'] as $k => $txt)
                    <option value="{{ $k }}" @selected($tipo === $k)>{{ $txt }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Desde</label>
            <input type="date" name="desde" value="{{ $desde }}" class="border rounded p-2 w-full">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Hasta</label>
            <input type="date" name="hasta" value="{{ $hasta }}" class="border rounded p-2 w-full">
        </div>

        <div class="flex items-end">
            <button class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-black w-full">
                Filtrar
            </button>
        </div>
    </form>

    {{-- =========================================================
       Tabla de movimientos
       ========================================================= --}}
    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Tipo</th>
                    <th class="p-3 text-left">Cantidad</th>
                    <th class="p-3 text-left">Vendedor</th>
                    <th class="p-3 text-left">Responsable</th>
                    <th class="p-3 text-left">Referencia</th>
                    <th class="p-3 text-left">Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $m)
                    <tr class="border-t">
                        <td class="p-3">{{ $m->fecha_movimiento }}</td>
                        <td class="p-3">{{ $m->tipo_movimiento }}</td>

                        {{-- Cantidad: positivo entra, negativo sale --}}
                        <td class="p-3 {{ $m->cantidad < 0 ? 'text-red-600 font-semibold' : 'text-green-700 font-semibold' }}">
                            {{ number_format($m->cantidad, 3) }}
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
                        <td class="p-3" colspan="7">No hay movimientos con esos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $movimientos->links() }}
    </div>

    <div class="mt-4 flex gap-3">
        <a href="{{ route('encargado.inventario.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">
            Volver a inventario
        </a>
    </div>
@endsection
