@php $isEdit = isset($categoria); @endphp

<div class="bg-white border rounded p-4 space-y-3">
    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input name="nombre" class="border rounded p-2 w-full"
               value="{{ old('nombre', $categoria->nombre ?? '') }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Descripción</label>
        <input name="descripcion" class="border rounded p-2 w-full"
               value="{{ old('descripcion', $categoria->descripcion ?? '') }}"
               maxlength="220">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Activo</label>
        <select name="activo" class="border rounded p-2 w-full" required>
            <option value="1" @selected(old('activo', $categoria->activo ?? 1) == 1)>SI</option>
            <option value="0" @selected(old('activo', $categoria->activo ?? 1) == 0)>NO</option>
        </select>
    </div>
</div>
