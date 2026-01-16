@php
    $isEdit = isset($user);
@endphp

<div class="bg-white border rounded p-4 space-y-3">
    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input name="nombre" class="border rounded p-2 w-full"
               value="{{ old('nombre', $user->nombre ?? '') }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input name="email" type="email" class="border rounded p-2 w-full"
               value="{{ old('email', $user->email ?? '') }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">
            Password {{ $isEdit ? '(dejar vacío para no cambiar)' : '' }}
        </label>
        <input name="password" type="password" class="border rounded p-2 w-full"
               {{ $isEdit ? '' : 'required' }}>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Rol</label>
        <select name="rol" class="border rounded p-2 w-full" required>
            @foreach(['administrador','encargado','vendedor'] as $rol)
                <option value="{{ $rol }}" @selected(old('rol', $user->rol ?? '') == $rol)>
                    {{ $rol }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Sucursal</label>
        <select name="id_sucursal" class="border rounded p-2 w-full">
            <option value="">-- Ninguna --</option>
            @foreach($sucursales as $s)
                <option value="{{ $s->id }}" @selected(old('id_sucursal', $user->id_sucursal ?? '') == $s->id)>
                    {{ $s->nombre }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">Normalmente encargado/vendedor sí tienen sucursal.</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Activo</label>
        <select name="activo" class="border rounded p-2 w-full" required>
            <option value="1" @selected(old('activo', $user->activo ?? 1) == 1)>SI</option>
            <option value="0" @selected(old('activo', $user->activo ?? 1) == 0)>NO</option>
        </select>
    </div>
</div>
