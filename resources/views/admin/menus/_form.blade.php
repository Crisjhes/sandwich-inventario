@php $isEdit = isset($menu); @endphp

<div class="bg-white border rounded p-4 space-y-3">
    <div>
        <label class="block text-sm font-medium mb-1">Código</label>
        <select name="codigo" class="border rounded p-2 w-full" required>
            @foreach(['delivery','llevar','comer_ahi'] as $c)
                <option value="{{ $c }}" @selected(old('codigo', $menu->codigo ?? '') == $c)>
                    {{ $c }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">
            Debe coincidir con tus reglas de negocio: delivery / llevar / comer_ahi.
        </p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input name="nombre" class="border rounded p-2 w-full"
               value="{{ old('nombre', $menu->nombre ?? '') }}" required maxlength="80">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Descripción</label>
        <input name="descripcion" class="border rounded p-2 w-full"
               value="{{ old('descripcion', $menu->descripcion ?? '') }}" maxlength="240">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Activo</label>
        <select name="activo" class="border rounded p-2 w-full" required>
            <option value="1" @selected(old('activo', $menu->activo ?? 1) == 1)>SI</option>
            <option value="0" @selected(old('activo', $menu->activo ?? 1) == 0)>NO</option>
        </select>
    </div>
</div>
