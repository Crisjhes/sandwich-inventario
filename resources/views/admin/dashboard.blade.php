@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Panel Administrador</h1>
        <p class="text-sm text-gray-600">
            Métricas reales del sistema (ventas, consumo, stock).
        </p>
    </div>

    {{-- =========================================================
       Filtros simples (GET)
       ========================================================= --}}
    <form method="GET" class="bg-white border rounded p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Días (ventas por día)</label>
            <input type="number" name="diasVentas" min="1" max="90"
                   class="border rounded p-2 w-full"
                   value="{{ $diasVentas }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Días (tops consumo)</label>
            <input type="number" name="diasTop" min="1" max="180"
                   class="border rounded p-2 w-full"
                   value="{{ $diasTop }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Umbral stock bajo</label>
            <input type="number" name="umbralStock" min="0" step="0.001"
                   class="border rounded p-2 w-full"
                   value="{{ $umbralStock }}">
        </div>

        <div class="flex items-end">
            <button class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-black w-full">
                Aplicar filtros
            </button>
        </div>
    </form>

    {{-- =========================================================
       KPIs rápidos
       ========================================================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-600">Ventas hoy</div>
            <div class="text-2xl font-semibold">{{ $ventasHoy }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-600">Ventas últimos 7 días</div>
            <div class="text-2xl font-semibold">{{ $ventasUltimos7 }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-600">Ventas últimos 30 días</div>
            <div class="text-2xl font-semibold">{{ $ventasUltimos30 }}</div>
        </div>
    </div>

    {{-- =========================================================
       Ventas por día (tabla)
       ========================================================= --}}
    <div class="bg-white border rounded p-4 mb-6">
        <h2 class="font-semibold mb-2">Ventas por día (últimos {{ $diasVentas }} días)</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-2 text-left">Día</th>
                        <th class="p-2 text-left">Total ventas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventasPorDia as $row)
                        <tr class="border-t">
                            <td class="p-2">{{ $row->dia }}</td>
                            <td class="p-2">{{ $row->total_ventas }}</td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-2" colspan="2">No hay ventas registradas en este rango.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================
       Top insumos consumidos
       ========================================================= --}}
    <div class="bg-white border rounded p-4 mb-6">
        <h2 class="font-semibold mb-2">Insumos más consumidos (top 10, últimos {{ $diasTop }} días)</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-2 text-left">Insumo</th>
                        <th class="p-2 text-left">Unidad</th>
                        <th class="p-2 text-left">Total consumido</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topInsumos as $row)
                        <tr class="border-t">
                            <td class="p-2">{{ $row->producto }}</td>
                            <td class="p-2">{{ $row->unidad_medida }}</td>
                            <td class="p-2">{{ number_format($row->total_consumido, 3) }}</td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-2" colspan="3">No hay consumos en este rango.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================
       Top vendedores por consumo
       ========================================================= --}}
    <div class="bg-white border rounded p-4 mb-6">
        <h2 class="font-semibold mb-2">Vendedores con mayor consumo (top 10, últimos {{ $diasTop }} días)</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-2 text-left">Vendedor</th>
                        <th class="p-2 text-left">Total consumido (sum ABS)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topVendedores as $row)
                        <tr class="border-t">
                            <td class="p-2">{{ $row->vendedor }}</td>
                            <td class="p-2">{{ number_format($row->total_consumido, 3) }}</td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-2" colspan="2">No hay consumos en este rango.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================
       Alertas de stock bajo
       ========================================================= --}}
    <div class="bg-white border rounded p-4">
        <h2 class="font-semibold mb-2">Stock bajo (cantidad < {{ $umbralStock }})</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-2 text-left">Sucursal</th>
                        <th class="p-2 text-left">Producto</th>
                        <th class="p-2 text-left">Unidad</th>
                        <th class="p-2 text-left">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockBajo as $row)
                        <tr class="border-t">
                            <td class="p-2">{{ $row->sucursal }}</td>
                            <td class="p-2">{{ $row->producto }}</td>
                            <td class="p-2">{{ $row->unidad_medida }}</td>
                            <td class="p-2">{{ number_format($row->cantidad, 3) }}</td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-2" colspan="4">No hay alertas de stock bajo con este umbral.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
