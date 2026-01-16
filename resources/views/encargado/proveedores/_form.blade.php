@php $isEdit = isset($proveedor); @endphp

<div class="bg-white border rounded p-4 space-y-3">
    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input name="nombre" class="border rounded p-2 w-full"
               value="{{ old('nombre', $proveedor->nombre ?? '') }}" required>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Contacto</label>
            <input name="contacto" class="border rounded p-2 w-full"
                   value="{{ old('contacto', $proveedor->contacto ?? '') }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Teléfono</label>
            <input name="telefono" class="border rounded p-2 w-full"
                   value="{{ old('telefono', $proveedor->telefono ?? '') }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input name="email" type="email" class="border rounded p-2 w-full"
                   value="{{ old('email', $proveedor->email ?? '') }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Activo</label>
            <select name="activo" class="border rounded p-2 w-full" required>
                <option value="1" @selected(old('activo', $proveedor->activo ?? 1) == 1)>SI</option>
                <option value="0" @selected(old('activo', $proveedor->activo ?? 1) == 0)>NO</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Dirección</label>
        <input name="direccion" class="border rounded p-2 w-full"
               value="{{ old('direccion', $proveedor->direccion ?? '') }}">
    </div>
</div>
