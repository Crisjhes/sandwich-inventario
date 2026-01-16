@extends('layouts.app')

@section('title', 'Dashboard Encargado')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Panel del Encargado</h1>
        <p class="text-sm text-gray-600">
            Sucursal: <span class="font-semibold">{{ $sucursalNombre }}</span>
            · Mínimo de alerta: <span class="font-semibold">{{ $minimo }}</span>
        </p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Productos con stock</div>
            <div class="text-3xl font-semibold text-green-700 mt-1">{{ $productosConStock }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Productos en alerta</div>
            <div class="text-3xl font-semibold text-yellow-700 mt-1">{{ $productosEnAlerta }}</div>
            <div class="text-xs text-gray-500 mt-1">≤ {{ $minimo }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Productos sin stock</div>
            <div class="text-3xl font-semibold text-red-700 mt-1">{{ $productosSinStock }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Movimientos hoy</div>
            <div class="text-3xl font-semibold mt-1">{{ $movimientosHoy }}</div>
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="bg-white border rounded p-4 mb-6">
        <h2 class="font-semibold mb-3">Acciones rápidas</h2>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('encargado.inventario.index') }}"
               class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 text-sm">
                Ver inventario sucursal
            </a>

            <a href="{{ route('encargado.asignaciones.create') }}"
               class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
                Nueva asignación
            </a>

            <a href="{{ route('encargado.devoluciones.create') }}"
               class="px-4 py-2 rounded bg-purple-600 text-white hover:bg-purple-700 text-sm">
                Nueva devolución
            </a>

            {{-- Este botón lo activaremos cuando hagamos el módulo de compras --}}
            {{-- <a href="{{ route('encargado.compras.create') }}"
               class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 text-sm">
                Registrar compra
            </a> --}}
        </div>
    </div>

    {{-- Últimos movimientos --}}
    <div class="bg-white border rounded overflow-x-auto">
        <div class="p-4 border-b">
            <h2 class="font-semibold">Últimos movimientos (kardex)</h2>
            <p class="text-xs text-gray-500">Últimos 20 registros de tu sucursal</p>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Tipo</th>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Cantidad</th>
                    <th class="p-3 text-left">Vendedor</th>
                    <th class="p-3 text-left">Referencia</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ultimosMovimientos as $m)
                    <tr class="border-t">
                        <td class="p-3">{{ $m->fecha_movimiento }}</td>
                        <td class="p-3">{{ $m->tipo_movimiento }}</td>
                        <td class="p-3">{{ $m->producto }}</td>
                        <td class="p-3 {{ $m->cantidad < 0 ? 'text-red-600 font-semibold' : 'text-green-700 font-semibold' }}">
                            {{ number_format($m->cantidad, 3) }}
                        </td>
                        <td class="p-3">{{ $m->vendedor ?? '-' }}</td>
                        <td class="p-3">{{ $m->referencia_tabla }} #{{ $m->referencia_id }}</td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="6">No hay movimientos todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
