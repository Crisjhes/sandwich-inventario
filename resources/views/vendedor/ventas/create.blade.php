@extends('layouts.app')

@section('title', 'Registrar venta')

@section('content')
    {{-- =========================================================
       BLOQUE 1: PREVIEW (UX) - Consumo estimado según receta
       ---------------------------------------------------------
       Este bloque se llena dinámicamente por JavaScript (AJAX).
       Requisitos:
       - Tabla con id="previewTabla"
       - Mensaje con id="previewMensaje"
       ========================================================= --}}
    <div class="bg-white border rounded p-4 mb-6">
        <h2 class="font-semibold mb-2">Consumo estimado (según receta)</h2>

        <div id="previewMensaje" class="text-sm mb-3 text-gray-700">
            Selecciona un menú y una cantidad para ver el consumo.
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="previewTabla">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-2">Insumo</th>
                        <th class="text-left p-2">Por venta</th>
                        <th class="text-left p-2">Necesario</th>
                        <th class="text-left p-2">Disponible</th>
                        <th class="text-left p-2">Falta</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="p-2" colspan="5">Sin datos aún.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================
       BLOQUE 2: TÍTULO / DESCRIPCIÓN
       ========================================================= --}}
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Registrar venta</h1>
        <p class="text-sm text-gray-600">
            Selecciona el tipo de atención (menú) y la cantidad. El sistema descontará automáticamente los insumos según receta.
        </p>
    </div>

    {{-- =========================================================
       BLOQUE 3: FORMULARIO DE VENTA
       ---------------------------------------------------------
       IMPORTANTE PARA EL JS:
       - select menú debe tener id="id_menu"
       - input cantidad debe tener id="cantidad_ventas"
       - botón submit debe tener id="btnRegistrar"
       ========================================================= --}}
    <form method="POST" action="{{ route('vendedor.ventas.store') }}" class="space-y-4">
        @csrf

        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Tipo de venta (menú)</label>

            {{-- ✅ ID agregado para que el JS lo detecte --}}
            <select name="id_menu" id="id_menu" class="border rounded w-full p-2" required>
                <option value="">-- Seleccione --</option>
                @foreach($menus as $m)
                    <option value="{{ $m->id }}" @selected(old('id_menu') == $m->id)>
                        {{ $m->nombre }} ({{ $m->codigo }})
                    </option>
                @endforeach
            </select>

            <p class="text-xs text-gray-500 mt-2">
                Cada menú consume insumos distintos (receta configurada en menu_consumos).
            </p>
        </div>

        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Cantidad de ventas</label>

            {{-- ✅ ID agregado para que el JS lo detecte --}}
            <input type="number"
                   name="cantidad_ventas"
                   id="cantidad_ventas"
                   min="1"
                   max="500"
                   class="border rounded w-full p-2"
                   value="{{ old('cantidad_ventas', 1) }}"
                   required>
        </div>

        <div class="bg-white border rounded p-4">
            <label class="block text-sm font-medium mb-2">Observación (opcional)</label>
            <input type="text"
                   name="observacion"
                   maxlength="240"
                   class="border rounded w-full p-2"
                   value="{{ old('observacion') }}"
                   placeholder="Ej: Cliente pidió extra servilletas (nota interna)">
        </div>

        <div class="flex gap-3">
            <a href="{{ route('vendedor.dashboard') }}" class="px-4 py-2 border rounded hover:bg-gray-50">
                Volver
            </a>

            {{-- ✅ ID agregado para que el JS lo bloquee o habilite --}}
            <button type="submit"
                    id="btnRegistrar"
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Registrar venta
            </button>
        </div>
    </form>

    {{-- =========================================================
       BLOQUE 4: STOCK DEL VENDEDOR (SOLO REFERENCIA)
       ========================================================= --}}
    <div class="mt-6 bg-white border rounded p-4">
        <h2 class="font-semibold mb-2">Mi stock actual (referencia)</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-2">Producto</th>
                        <th class="text-left p-2">Unidad</th>
                        <th class="text-left p-2">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stock as $s)
                        <tr class="border-t">
                            <td class="p-2">{{ $s->producto }}</td>
                            <td class="p-2">{{ $s->unidad_medida }}</td>
                            <td class="p-2">{{ $s->cantidad }}</td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-2" colspan="3">No tienes stock asignado todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================
       BLOQUE 5: SCRIPT AJAX PARA PREVIEW
       ---------------------------------------------------------
       - Llama a route('vendedor.ventas.preview') vía GET
       - Renderiza tabla de consumos
       - Bloquea botón si falta stock
       ========================================================= --}}
    <script>
        (function () {
            const selectMenu = document.getElementById('id_menu');
            const inputCantidad = document.getElementById('cantidad_ventas');
            const tablaBody = document.getElementById('previewTabla').querySelector('tbody');
            const mensaje = document.getElementById('previewMensaje');
            const btnRegistrar = document.getElementById('btnRegistrar');

            // ✅ Guarda para evitar errores si faltan IDs
            if (!selectMenu || !inputCantidad || !tablaBody || !mensaje || !btnRegistrar) {
                console.error('Faltan elementos/IDs requeridos: id_menu, cantidad_ventas, previewTabla, previewMensaje, btnRegistrar');
                return;
            }

            function bloquearBoton() {
                btnRegistrar.disabled = true;
                btnRegistrar.classList.add('opacity-50');
            }

            function habilitarBoton() {
                btnRegistrar.disabled = false;
                btnRegistrar.classList.remove('opacity-50');
            }

            function setLoading() {
                mensaje.textContent = 'Calculando consumo...';
                tablaBody.innerHTML = `<tr class="border-t"><td class="p-2" colspan="5">Cargando...</td></tr>`;
                bloquearBoton();
            }

            function setEmpty(text, permitirVenta = true) {
                mensaje.textContent = text;
                tablaBody.innerHTML = `<tr class="border-t"><td class="p-2" colspan="5">Sin datos.</td></tr>`;

                // Por diseño: si no hay receta, permitimos venta (no se descuenta nada)
                if (permitirVenta) habilitarBoton();
                else bloquearBoton();
            }

            function render(data) {
                mensaje.textContent = data.mensaje ?? 'Preview';

                if (!data.items || data.items.length === 0) {
                    // Menú sin receta => permitir venta
                    setEmpty(data.mensaje || 'Este menú no tiene receta configurada. No se descontarán insumos.', true);
                    return;
                }

                tablaBody.innerHTML = '';

                data.items.forEach(it => {
                    const falta = Number(it.falta || 0);
                    const faltaTxt = falta > 0 ? falta.toFixed(3) : '0.000';
                    const faltaClass = falta > 0 ? 'text-red-600 font-semibold' : 'text-green-700';

                    tablaBody.innerHTML += `
                        <tr class="border-t">
                            <td class="p-2">${it.producto} (${it.unidad_medida})</td>
                            <td class="p-2">${Number(it.por_venta).toFixed(3)}</td>
                            <td class="p-2">${Number(it.necesario).toFixed(3)}</td>
                            <td class="p-2">${Number(it.disponible).toFixed(3)}</td>
                            <td class="p-2 ${faltaClass}">${faltaTxt}</td>
                        </tr>
                    `;
                });

                // Habilitar o bloquear según ok
                if (data.ok) habilitarBoton();
                else bloquearBoton();
            }

            async function actualizarPreview() {
                const idMenu = selectMenu.value;
                const cantidad = inputCantidad.value;

                if (!idMenu || !cantidad || Number(cantidad) <= 0) {
                    setEmpty('Selecciona un menú y una cantidad para ver el consumo.', true);
                    return;
                }

                setLoading();

                const url = new URL("{{ route('vendedor.ventas.preview') }}", window.location.origin);
                url.searchParams.set('id_menu', idMenu);
                url.searchParams.set('cantidad_ventas', cantidad);

                try {
                    const res = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        setEmpty(data.mensaje || 'No se pudo calcular consumo.', false);
                        return;
                    }

                    render(data);
                } catch (e) {
                    setEmpty('Error de conexión al calcular consumo.', false);
                }
            }

            // Eventos UX
            selectMenu.addEventListener('change', actualizarPreview);

            inputCantidad.addEventListener('input', () => {
                clearTimeout(window.__tPreview);
                window.__tPreview = setTimeout(actualizarPreview, 300);
            });

            // Preview inicial (para old values)
            window.addEventListener('load', actualizarPreview);
        })();
    </script>
@endsection
