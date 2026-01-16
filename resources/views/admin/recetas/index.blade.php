@extends('layouts.app')
@section('title','Recetas')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Receta del menú: {{ $menu->nombre }} ({{ $menu->codigo }})</h1>
        <p class="text-sm text-gray-600">
            Aquí defines qué insumos se descuentan automáticamente por cada venta de este menú.
        </p>
    </div>

    {{-- FORM para agregar/actualizar insumo --}}
    <form method="POST" action="{{ route('admin.recetas.store', $menu->id) }}" class="space-y-3 mb-6">
        @csrf

        <div class="bg-white border rounded p-4 space-y-3">
            <div>
                <label class="block text-sm font-medium mb-1">Insumo</label>
                <select name="id_producto_insumo" class="border rounded p-2 w-full" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($insumos as $i)
                        <option value="{{ $i->id }}">
                            {{ $i->nombre }} ({{ $i->unidad_medida }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Cantidad por venta</label>
                <input type="number" name="cantidad_por_venta" step="0.001" min="0.001"
                       class="border rounded p-2 w-full" required
                       placeholder="Ej: 1.000">
                <p class="text-xs text-gray-500 mt-1">
                    Ejemplo: Servilleta 2.000, Bolsa 1.000, Papel envoltura 1.000.
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 border rounded">Volver a menús</a>
                <button class="px-4 py-2 bg-green-600 text-white rounded">Guardar / Actualizar</button>
            </div>
        </div>
    </form>

    {{-- Tabla receta actual --}}
    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Insumo</th>
                <th class="p-3 text-left">Unidad</th>
                <th class="p-3 text-left">Cantidad por venta</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($recetas as $r)
                <tr class="border-t">
                    <td class="p-3">{{ $r->producto?->nombre ?? 'N/A' }}</td>
                    <td class="p-3">{{ $r->producto?->unidad_medida ?? '-' }}</td>
                    <td class="p-3">{{ $r->cantidad_por_venta }}</td>
                    <td class="p-3">
                        <form method="POST" action="{{ route('admin.recetas.destroy', [$menu->id, $r->id]) }}"
                              onsubmit="return confirm('¿Eliminar este insumo de la receta?')">
                            @csrf
                            @method('DELETE')
                            <button class="underline text-red-600">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="4">Este menú aún no tiene receta configurada.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
