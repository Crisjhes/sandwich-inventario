@extends('layouts.app')

@section('title', 'Nueva Asignación')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nueva asignación</h1>

    <form method="POST" action="{{ route('encargado.asignaciones.store') }}" class="space-y-4">
        @csrf

        {{-- ==============================
             Selección de vendedor
             ============================== --}}
        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Vendedor</label>
            <select name="id_vendedor" class="border rounded w-full p-2" required>
                <option value="">-- Seleccione --</option>
                @foreach($vendedores as $v)
                    <option value="{{ $v->id }}" @selected(old('id_vendedor') == $v->id)>
                        {{ $v->nombre }}
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-2">
                Solo aparecen vendedores activos de su misma sucursal.
            </p>
        </div>

        {{-- ==============================
             Observación opcional
             ============================== --}}
        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Observación</label>
            <input type="text"
                   name="observacion"
                   maxlength="240"
                   class="border rounded w-full p-2"
                   value="{{ old('observacion') }}"
                   placeholder="Ej: Asignación de inicio de jornada">
        </div>

        {{-- ==============================
             Detalles (productos)
             ============================== --}}
        <div class="bg-white border rounded p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="font-semibold">Productos a asignar</h2>
                    <p class="text-xs text-gray-500">
                        El stock disponible mostrado es del almacén (stock_sucursal).
                        La validación final la hace el trigger (stock real).
                    </p>
                </div>

                <button type="button"
                        id="btnAddRow"
                        class="px-3 py-2 bg-gray-800 text-white rounded hover:bg-black">
                    + Agregar fila
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="tablaDetalles">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-2">Producto</th>
                            <th class="text-left p-2">Stock sucursal</th>
                            <th class="text-left p-2">Cantidad a asignar</th>
                            <th class="text-left p-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Si hay old() por error, reconstruimos --}}
                        @php
                            $oldDetalles = old('detalles', []);
                        @endphp

                        @if(count($oldDetalles) > 0)
                            @foreach($oldDetalles as $i => $d)
                                <tr class="border-t">
                                    <td class="p-2">
                                        <select name="detalles[{{ $i }}][id_producto]" class="border rounded w-full p-2 producto-select" required>
                                            <option value="">-- Seleccione --</option>
                                            @foreach($productos as $p)
                                                <option value="{{ $p->id }}"
                                                    data-stock="{{ $stockSucursal[$p->id] ?? 0 }}"
                                                    @selected(($d['id_producto'] ?? null) == $p->id)>
                                                    {{ $p->nombre }} ({{ $p->unidad_medida }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2 stock-cell">0</td>
                                    <td class="p-2">
                                        <input type="number" step="0.001" min="0.001"
                                               name="detalles[{{ $i }}][cantidad]"
                                               class="border rounded w-full p-2"
                                               value="{{ $d['cantidad'] ?? '' }}"
                                               required>
                                    </td>
                                    <td class="p-2">
                                        <button type="button" class="btnRemove underline text-red-600">Quitar</button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            {{-- Una fila inicial por defecto --}}
                            <tr class="border-t">
                                <td class="p-2">
                                    <select name="detalles[0][id_producto]" class="border rounded w-full p-2 producto-select" required>
                                        <option value="">-- Seleccione --</option>
                                        @foreach($productos as $p)
                                            <option value="{{ $p->id }}"
                                                data-stock="{{ $stockSucursal[$p->id] ?? 0 }}">
                                                {{ $p->nombre }} ({{ $p->unidad_medida }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2 stock-cell">0</td>
                                <td class="p-2">
                                    <input type="number" step="0.001" min="0.001"
                                           name="detalles[0][cantidad]"
                                           class="border rounded w-full p-2"
                                           required>
                                </td>
                                <td class="p-2">
                                    <button type="button" class="btnRemove underline text-red-600">Quitar</button>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500 mt-3">
                Nota: si asignas más de lo disponible, el trigger rechazará la operación y se revertirá todo.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('encargado.asignaciones.index') }}"
               class="px-4 py-2 border rounded hover:bg-gray-50">
                Volver
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Guardar asignación
            </button>
        </div>
    </form>

    {{-- ==============================
         JS simple (sin frameworks)
         - Agregar filas
         - Quitar filas
         - Mostrar stock según producto
         - Reindexar nombres detalles[i]
         ============================== --}}
    <script>
        (function() {
            const tabla = document.getElementById('tablaDetalles').querySelector('tbody');
            const btnAddRow = document.getElementById('btnAddRow');

            /**
             * Reindexa los name="detalles[i][campo]" para que Laravel reciba un array limpio.
             */
            function reindexRows() {
                const rows = tabla.querySelectorAll('tr');
                rows.forEach((tr, i) => {
                    const select = tr.querySelector('select.producto-select');
                    const input = tr.querySelector('input[type="number"]');

                    select.name = `detalles[${i}][id_producto]`;
                    input.name  = `detalles[${i}][cantidad]`;
                });
            }

            /**
             * Actualiza la celda de stock leyendo data-stock del option seleccionado.
             */
            function updateStockCell(tr) {
                const select = tr.querySelector('select.producto-select');
                const stockCell = tr.querySelector('.stock-cell');
                const opt = select.options[select.selectedIndex];
                const stock = opt ? (opt.getAttribute('data-stock') || '0') : '0';
                stockCell.textContent = stock;
            }

            /**
             * Vincula eventos de una fila:
             * - cambio de producto → mostrar stock
             * - quitar fila
             */
            function bindRowEvents(tr) {
                const select = tr.querySelector('select.producto-select');
                const btnRemove = tr.querySelector('.btnRemove');

                select.addEventListener('change', () => updateStockCell(tr));
                btnRemove.addEventListener('click', () => {
                    tr.remove();
                    reindexRows();
                });

                // Inicializa stock visual
                updateStockCell(tr);
            }

            // Bind inicial para filas existentes
            tabla.querySelectorAll('tr').forEach(bindRowEvents);

            // Agregar nueva fila
            btnAddRow.addEventListener('click', () => {
                const rowCount = tabla.querySelectorAll('tr').length;

                const tr = document.createElement('tr');
                tr.className = 'border-t';

                tr.innerHTML = `
                    <td class="p-2">
                        <select name="detalles[${rowCount}][id_producto]" class="border rounded w-full p-2 producto-select" required>
                            <option value="">-- Seleccione --</option>
                            @foreach($productos as $p)
                                <option value="{{ $p->id }}" data-stock="{{ $stockSucursal[$p->id] ?? 0 }}">
                                    {{ $p->nombre }} ({{ $p->unidad_medida }})
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td class="p-2 stock-cell">0</td>
                    <td class="p-2">
                        <input type="number" step="0.001" min="0.001"
                               name="detalles[${rowCount}][cantidad]"
                               class="border rounded w-full p-2"
                               required>
                    </td>
                    <td class="p-2">
                        <button type="button" class="btnRemove underline text-red-600">Quitar</button>
                    </td>
                `;

                tabla.appendChild(tr);
                bindRowEvents(tr);
                reindexRows();
            });
        })();
    </script>
@endsection
