@extends('layouts.app')

@section('title', 'Nueva Devolución')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nueva devolución</h1>

    <form method="POST" action="{{ route('encargado.devoluciones.store') }}" class="space-y-4">
        @csrf

        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Vendedor</label>
            <select name="id_vendedor" id="selectVendedor" class="border rounded w-full p-2" required>
                <option value="">-- Seleccione --</option>
                @foreach($vendedores as $v)
                    <option value="{{ $v->id }}" @selected(old('id_vendedor') == $v->id)>
                        {{ $v->nombre }}
                    </option>
                @endforeach
            </select>

            <p class="text-xs text-gray-500 mt-2">
                Al seleccionar un vendedor, el sistema cargará automáticamente el stock disponible de ese vendedor.
            </p>
        </div>

        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Observación</label>
            <input type="text"
                   name="observacion"
                   maxlength="240"
                   class="border rounded w-full p-2"
                   value="{{ old('observacion') }}"
                   placeholder="Ej: Devolución fin de jornada">
        </div>

        <div class="bg-white border rounded p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="font-semibold">Productos a devolver</h2>
                    <p class="text-xs text-gray-500">
                        Solo se muestran productos con stock > 0 del vendedor.
                        Si intentas devolver más de lo disponible, el trigger rechazará la operación.
                    </p>
                </div>

                <button type="button" id="btnAddRow"
                        class="px-3 py-2 bg-gray-800 text-white rounded hover:bg-black">
                    + Agregar fila
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="tablaDetalles">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-2">Producto (stock vendedor)</th>
                        <th class="text-left p-2">Disponible</th>
                        <th class="text-left p-2">Cantidad a devolver</th>
                        <th class="text-left p-2">Acción</th>
                    </tr>
                    </thead>
                    <tbody>
                    {{-- Inicia con una fila --}}
                    <tr class="border-t">
                        <td class="p-2">
                            <select name="detalles[0][id_producto]" class="border rounded w-full p-2 producto-select" required>
                                <option value="">-- Seleccione vendedor primero --</option>
                            </select>
                        </td>
                        <td class="p-2 disponible-cell">0</td>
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
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('encargado.devoluciones.index') }}"
               class="px-4 py-2 border rounded hover:bg-gray-50">
                Volver
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Guardar devolución
            </button>
        </div>
    </form>

    <script>
        (function() {
            const selectVendedor = document.getElementById('selectVendedor');
            const tablaBody = document.querySelector('#tablaDetalles tbody');
            const btnAddRow = document.getElementById('btnAddRow');

            /**
             * Cache del stock del vendedor seleccionado:
             * Cada item: { id_producto, producto, unidad_medida, cantidad }
             */
            let stockItems = [];

            function buildOptionsHtml() {
                if (!stockItems.length) {
                    return `<option value="">-- Sin stock para devolver --</option>`;
                }

                let html = `<option value="">-- Seleccione --</option>`;
                stockItems.forEach(it => {
                    html += `<option value="${it.id_producto}" data-disponible="${it.cantidad}">
                        ${it.producto} (${it.unidad_medida})
                    </option>`;
                });
                return html;
            }

            function updateDisponibleCell(tr) {
                const select = tr.querySelector('select.producto-select');
                const cell = tr.querySelector('.disponible-cell');
                const opt = select.options[select.selectedIndex];
                const disp = opt ? (opt.getAttribute('data-disponible') || '0') : '0';
                cell.textContent = disp;
            }

            function bindRow(tr) {
                const select = tr.querySelector('select.producto-select');
                const remove = tr.querySelector('.btnRemove');

                select.addEventListener('change', () => updateDisponibleCell(tr));
                remove.addEventListener('click', () => {
                    tr.remove();
                    reindex();
                });

                updateDisponibleCell(tr);
            }

            function reindex() {
                const rows = tablaBody.querySelectorAll('tr');
                rows.forEach((tr, i) => {
                    tr.querySelector('select.producto-select').name = `detalles[${i}][id_producto]`;
                    tr.querySelector('input[type="number"]').name = `detalles[${i}][cantidad]`;
                });
            }

            function setAllRowsOptions() {
                const optionsHtml = buildOptionsHtml();
                tablaBody.querySelectorAll('select.producto-select').forEach(sel => {
                    sel.innerHTML = optionsHtml;
                });
                tablaBody.querySelectorAll('tr').forEach(tr => updateDisponibleCell(tr));
            }

            async function cargarStockVendedor(idVendedor) {
                stockItems = [];
                setAllRowsOptions();

                if (!idVendedor) return;

                const url = `{{ url('/encargado/devoluciones/vendedor') }}/${idVendedor}/stock`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });

                if (!res.ok) {
                    stockItems = [];
                    setAllRowsOptions();
                    return;
                }

                stockItems = await res.json();
                setAllRowsOptions();
            }

            // Fila inicial
            bindRow(tablaBody.querySelector('tr'));

            // Evento vendedor
            selectVendedor.addEventListener('change', (e) => {
                cargarStockVendedor(e.target.value);
            });

            // Agregar fila
            btnAddRow.addEventListener('click', () => {
                const rowCount = tablaBody.querySelectorAll('tr').length;
                const tr = document.createElement('tr');
                tr.className = 'border-t';
                tr.innerHTML = `
                    <td class="p-2">
                        <select name="detalles[${rowCount}][id_producto]" class="border rounded w-full p-2 producto-select" required>
                            ${buildOptionsHtml()}
                        </select>
                    </td>
                    <td class="p-2 disponible-cell">0</td>
                    <td class="p-2">
                        <input type="number" step="0.001" min="0.001"
                               name="detalles[${rowCount}][cantidad]"
                               class="border rounded w-full p-2" required>
                    </td>
                    <td class="p-2">
                        <button type="button" class="btnRemove underline text-red-600">Quitar</button>
                    </td>
                `;
                tablaBody.appendChild(tr);
                bindRow(tr);
                reindex();
            });

            // Si venimos con old('id_vendedor'), precargar
            const oldVendedor = selectVendedor.value;
            if (oldVendedor) {
                cargarStockVendedor(oldVendedor);
            }
        })();
    </script>
@endsection
