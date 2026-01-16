@extends('layouts.app')

@section('title', 'Inventario por sucursal')

@section('content')

    {{-- =============================
         HEADER (TÍTULO + BOTÓN)
         ============================= --}}
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Inventario de mi sucursal</h1>

        <a href="{{ route('encargado.dashboard') }}" class="px-3 py-2 border rounded hover:bg-gray-50">
            Volver al dashboard
        </a>
    </div>

    {{-- =============================
         RESUMEN DEL ALMACÉN
         (debe ir FUERA del flex header)
         ============================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        {{-- Sucursal --}}
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Sucursal</div>
            <div class="text-xl font-semibold mt-1">
                {{ $sucursalNombre }}
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Almacén activo del encargado
            </p>
        </div>

        {{-- Productos con stock --}}
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Productos con stock</div>
            <div class="text-2xl font-semibold mt-1 text-green-700">
                {{ $totalConStock }}
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Cantidad de productos disponibles
            </p>
        </div>

        {{-- Productos en alerta --}}
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Productos en alerta</div>
            <div class="text-2xl font-semibold mt-1 text-yellow-700">
                {{ $totalEnAlerta }}
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Stock bajo (≤ {{ $minimo }})
            </p>
        </div>

    </div>

    {{-- =============================
         FILTROS
         ============================= --}}
    <div class="bg-white border rounded p-4 mb-4">
        <form method="GET" action="{{ route('encargado.inventario.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Buscar producto</label>
                <input type="text" name="q" value="{{ $filtros['q'] }}"
                       class="border rounded w-full p-2"
                       placeholder="Ej: servilleta, bolsa, envase...">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Categoría</label>
                <select name="categoria" class="border rounded w-full p-2">
                    <option value="">-- Todas --</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" @selected((string)$filtros['categoria'] === (string)$c->id)>
                            {{ $c->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Mínimo (alerta)</label>
                <input type="number" step="0.001" min="0" name="minimo" value="{{ $minimo }}"
                       class="border rounded w-full p-2">
            </div>

            <div class="flex items-end gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" type="submit">
                    Filtrar
                </button>

                <a class="px-4 py-2 border rounded hover:bg-gray-50"
                   href="{{ route('encargado.inventario.index') }}">
                    Limpiar
                </a>
            </div>

            <div class="md:col-span-5 flex flex-wrap gap-4 mt-2">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="solo_bajo" value="1" @checked($filtros['solo_bajo'])>
                    Solo bajo stock (<= mínimo)
                </label>

                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="sin_stock" value="1" @checked($filtros['sin_stock'])>
                    Solo sin stock (= 0)
                </label>
            </div>
        </form>
    </div>

    {{-- =============================
         TABLA INVENTARIO
         ============================= --}}
    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Producto</th>
                    <th class="text-left p-3">Categoría</th>
                    <th class="text-left p-3">Unidad</th>
                    <th class="text-left p-3">Cantidad</th>
                    <th class="text-left p-3">Estado</th>
                    <th class="text-left p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $it)
                    @php
                        $cantidad = (float)$it->cantidad;
                        $esSinStock = $cantidad <= 0;
                        $esBajo = $cantidad > 0 && $cantidad <= (float)$minimo;
                    @endphp

                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $it->producto }}</td>
                        <td class="p-3">{{ $it->categoria }}</td>
                        <td class="p-3">{{ $it->unidad_medida }}</td>
                        <td class="p-3">{{ $it->cantidad }}</td>
                        <td class="p-3">
                            @if($esSinStock)
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800 border border-red-200">
                                    SIN STOCK
                                </span>
                            @elseif($esBajo)
                                <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800 border border-yellow-200">
                                    BAJO (<= {{ $minimo }})
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800 border border-green-200">
                                    OK
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            <a class="underline text-blue-600"
                               href="{{ route('encargado.inventario.kardex', $it->id_producto) }}">
                                Ver kardex
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="6">No hay resultados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
@endsection
