@php $isEdit = isset($producto); @endphp

<div class="bg-white border rounded p-4 space-y-3">

    <div>
        <label class="block text-sm font-medium mb-1">Categoría</label>
        <select name="id_categoria" class="border rounded p-2 w-full" required>
            <option value="">-- Seleccione --</option>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}" @selected(old('id_categoria', $producto->id_categoria ?? '') == $c->id)>
                    {{ $c->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input name="nombre" class="border rounded p-2 w-full"
               value="{{ old('nombre', $producto->nombre ?? '') }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Descripción</label>
        <input name="descripcion" class="border rounded p-2 w-full"
               value="{{ old('descripcion', $producto->descripcion ?? '') }}" maxlength="240">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Tipo</label>
            <select name="tipo" class="border rounded p-2 w-full" required>
                <option value="insumo" @selected(old('tipo', $producto->tipo ?? 'insumo') == 'insumo')>insumo</option>
                <option value="producto_final" @selected(old('tipo', $producto->tipo ?? '') == 'producto_final')>producto_final</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Unidad medida</label>
            <input name="unidad_medida" class="border rounded p-2 w-full"
                   value="{{ old('unidad_medida', $producto->unidad_medida ?? 'pz') }}" required>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Costo referencial</label>
            <input name="costo_referencial" type="number" step="0.001" min="0"
                   class="border rounded p-2 w-full"
                   value="{{ old('costo_referencial', $producto->costo_referencial ?? '') }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Activo</label>
            <select name="activo" class="border rounded p-2 w-full" required>
                <option value="1" @selected(old('activo', $producto->activo ?? 1) == 1)>SI</option>
                <option value="0" @selected(old('activo', $producto->activo ?? 1) == 0)>NO</option>
            </select>
        </div>
    </div>
</div>
