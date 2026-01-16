@extends('layouts.app')
@section('title','Nueva compra')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Nueva compra</h1>
        <p class="text-sm text-gray-600">
            Registra reposición. Al guardar, el trigger sumará stock en sucursal y registrará kardex automáticamente.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
            <div class="font-semibold mb-1">Se encontraron errores:</div>
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('encargado.compras.store') }}" class="space-y-4">
        @csrf

        {{-- Cabecera --}}
        <div class="bg-white border rounded p-4 space-y-3">
            <div>
                <label class="block text-sm font-medium mb-1">Proveedor</label>
                <select name="id_proveedor" class="border rounded p-2 w-full" required>
                    <option value="">-- Seleccione --</option>
                    @foreach($proveedores as $p)
                        <option value="{{ $p->id }}" @selected(old('id_proveedor') == $p->id)>
                            {{ $p->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Fecha compra (opcional)</label>
                    <input type="datetime-local" name="fecha_compra"
                           class="border rounded p-2 w-full"
                           value="{{ old('fecha_compra') }}">
                    <p class="text-xs text-gray-500 mt-1">Si lo dejas vacío, se usará la fecha actual.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Observación (opcional)</label>
                    <input type="text" name="observacion" maxlength="240"
                           class="border rounded p-2 w-full"
                           value="{{ old('observacion') }}"
                           placeholder="Ej: Reposición semanal">
                </div>
            </div>
        </div>

        {{-- Detalles --}}
        <div class="bg-white border rounded p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Detalles de compra</h2>
                <button type="button" id="btnAgregarFila"
                        class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
                    + Agregar producto
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="tablaDetalles">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 text-left">Producto</th>
                            <th class="p-2 text-left">Unidad</th>
                            <th class="p-2 text-left">Cantidad</th>
                            <th class="p-2 text-left">Costo unit. (opcional)</th>
                            <th class="p-2 text-left">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Si vienes con old('detalles'), reconstruimos filas --}}
                        @php $oldDetalles = old('detalles', []); @endphp

                        @if(count($oldDetalles) > 0)
                            @foreach($oldDetalles as $i => $det)
                                <tr class="border-t">
                                    <td class="p-2">
                                        <select name="detalles[{{ $i }}][id_producto]" class="border rounded p-2 w-full jsProducto" required>
                                            <option value="">-- Seleccione --</option>
                                            @foreach($productos as $prod)
                                                <option value="{{ $prod->id }}"
                                                    data-unidad="{{ $prod->unidad_medida }}"
                                                    @selected(($det['id_producto'] ?? '') == $prod->id)>
                                                    {{ $prod->nombre }} ({{ $prod->tipo }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2 jsUnidad">-</td>
                                    <td class="p-2">
                                        <input type="number" step="0.001" min="0.001"
                                               name="detalles[{{ $i }}][cantidad]"
                                               class="border rounded p-2 w-full"
                                               value="{{ $det['cantidad'] ?? '' }}" required>
                                    </td>
                                    <td class="p-2">
                                        <input type="number" step="0.001" min="0"
                                               name="detalles[{{ $i }}][costo_unitario]"
                                               class="border rounded p-2 w-full"
                                               value="{{ $det['costo_unitario'] ?? '' }}">
                                    </td>
                                    <td class="p-2">
                                        <button type="button" class="underline text-red-600 jsEliminar">Quitar</button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            {{-- Primera fila por defecto --}}
                            <tr class="border-t">
                                <td class="p-2">
                                    <select name="detalles[0][id_producto]" class="border rounded p-2 w-full jsProducto" required>
                                        <option value="">-- Seleccione --</option>
                                        @foreach($productos as $prod)
                                            <option value="{{ $prod->id }}" data-unidad="{{ $prod->unidad_medida }}">
                                                {{ $prod->nombre }} ({{ $prod->tipo }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2 jsUnidad">-</td>
                                <td class="p-2">
                                    <input type="number" step="0.001" min="0.001"
                                           name="detalles[0][cantidad]"
                                           class="border rounded p-2 w-full"
                                           value="1.000" required>
                                </td>
                                <td class="p-2">
                                    <input type="number" step="0.001" min="0"
                                           name="detalles[0][costo_unitario]"
                                           class="border rounded p-2 w-full"
                                           value="">
                                </td>
                                <td class="p-2">
                                    <button type="button" class="underline text-red-600 jsEliminar">Quitar</button>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500 mt-3">
                Consejo: compra normalmente insumos (servilletas, bolsas, vasos). Puedes comprar cualquier producto activo si lo necesitas.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('encargado.compras.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">
                Volver
            </a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Guardar compra
            </button>
        </div>
    </form>

    <script>
        (function () {
            /**
             * =========================================================
             * Detalles dinámicos (sin components)
             * =========================================================
             * - Permite agregar/quitar filas de compra_detalles en UI.
             * - Estructura de inputs:
             *   detalles[i][id_producto]
             *   detalles[i][cantidad]
             *   detalles[i][costo_unitario]
             * =========================================================
             */

            const btnAgregar = document.getElementById('btnAgregarFila');
            const tbody = document.querySelector('#tablaDetalles tbody');

            // Calcula el siguiente índice disponible
            function nextIndex() {
                const selects = tbody.querySelectorAll('select[name^="detalles["]');
                let max = -1;
                selects.forEach(s => {
                    const m = s.name.match(/detalles\[(\d+)\]\[id_producto\]/);
                    if (m) max = Math.max(max, parseInt(m[1], 10));
                });
                return max + 1;
            }

            // Actualiza columna "Unidad" según producto elegido
            function refreshUnidad(row) {
                const sel = row.querySelector('.jsProducto');
                const unidadCell = row.querySelector('.jsUnidad');
                const opt = sel.options[sel.selectedIndex];
                const unidad = opt?.dataset?.unidad || '-';
                unidadCell.textContent = unidad;
            }

            // Delegación de eventos: cambio producto
            tbody.addEventListener('change', function (e) {
                if (e.target.classList.contains('jsProducto')) {
                    refreshUnidad(e.target.closest('tr'));
                }
            });

            // Delegación: eliminar fila
            tbody.addEventListener('click', function (e) {
                if (e.target.classList.contains('jsEliminar')) {
                    const row = e.target.closest('tr');
                    row.remove();

                    // Garantía: siempre exista al menos 1 fila
                    if (tbody.querySelectorAll('tr').length === 0) {
                        btnAgregar.click();
                    }
                }
            });

            // Agregar fila
            btnAgregar.addEventListener('click', function () {
                const i = nextIndex();

                const row = document.createElement('tr');
                row.className = 'border-t';

                row.innerHTML = `
                    <td class="p-2">
                        <select name="detalles[${i}][id_producto]" class="border rounded p-2 w-full jsProducto" required>
                            <option value="">-- Seleccione --</option>
                            @foreach($productos as $prod)
                                <option value="{{ $prod->id }}" data-unidad="{{ $prod->unidad_medida }}">
                                    {{ $prod->nombre }} ({{ $prod->tipo }})
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td class="p-2 jsUnidad">-</td>
                    <td class="p-2">
                        <input type="number" step="0.001" min="0.001"
                               name="detalles[${i}][cantidad]"
                               class="border rounded p-2 w-full"
                               value="1.000" required>
                    </td>
                    <td class="p-2">
                        <input type="number" step="0.001" min="0"
                               name="detalles[${i}][costo_unitario]"
                               class="border rounded p-2 w-full"
                               value="">
                    </td>
                    <td class="p-2">
                        <button type="button" class="underline text-red-600 jsEliminar">Quitar</button>
                    </td>
                `;

                tbody.appendChild(row);
            });

            // Al cargar, setear unidades visibles de filas existentes
            window.addEventListener('load', function () {
                tbody.querySelectorAll('tr').forEach(refreshUnidad);
            });
        })();
    </script>
@endsection
