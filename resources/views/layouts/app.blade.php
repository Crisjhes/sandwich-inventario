{{-- =========================================================
     LAYOUT PRINCIPAL DE LA APLICACIÓN
     Archivo: resources/views/layouts/app.blade.php

     Decisión de arquitectura:
     - Usaremos este layout para TODAS las vistas, evitando
       renderizado por componentes Blade como <x-app-layout>.
     - Esto mantiene el renderizado predecible y centralizado.
   ========================================================= --}}

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventario - Sandwich de Chola')</title>

    {{-- Vite (si instalaste Breeze + Tailwind). 
         Si no usas Vite, esto no rompe, pero podrías quitarlo. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    {{-- =======================
         Barra superior básica
         ======================= --}}
    <header class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="font-semibold">
                Inventario - Sandwich de Chola
            </div>

            <div class="text-sm">
                @auth
                    <span class="mr-3">
                        Usuario: <strong>{{ auth()->user()->nombre }}</strong>
                        ({{ auth()->user()->rol }})
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="underline text-blue-600 hover:text-blue-800" type="submit">
                            Cerrar sesión
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    {{-- =========================================================
     MENÚ PRINCIPAL (NAV) POR ROL
     - Aparece solo si el usuario está autenticado.
     - Muestra botones según rol.
   ========================================================= --}}
@auth
    <nav class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap gap-2">

            {{-- Botón común: ir al dashboard del rol actual --}}
            @php
                $rol = auth()->user()->rol;
                $dashboardUrl = match ($rol) {
                    'administrador' => route('admin.dashboard'),
                    'encargado' => route('encargado.dashboard'),
                    'vendedor' => route('vendedor.dashboard'),
                    default => '#',
                };
            @endphp

            <a href="{{ $dashboardUrl }}"
               class="px-3 py-2 rounded bg-gray-800 text-white hover:bg-black text-sm">
                Dashboard
            </a>

            {{-- =======================
                 ENCARGADO
                 ======================= --}}
            @if(auth()->user()->rol === 'encargado')
                <a href="{{ route('encargado.asignaciones.index') }}"
                   class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
                    Asignaciones
                </a>

                <a href="{{ route('encargado.inventario.index') }}"
                    class="px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 text-sm">
                     Inventario sucursal
                </a>

                <a href="{{ route('encargado.devoluciones.index') }}"
                    class="px-3 py-2 rounded bg-purple-600 text-white hover:bg-purple-700 text-sm">
                     Devoluciones
                </a>
                {{-- Aquí agregaremos después:
                     - Compras
                     - Devoluciones
                     - Inventario por sucursal
                --}}
                <a href="{{ route('encargado.proveedores.index') }}"
                    class="px-3 py-2 rounded bg-teal-600 text-white hover:bg-teal-700 text-sm">
                     Proveedores
                </a>

                <a href="{{ route('encargado.compras.index') }}"
                    class="px-3 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700 text-sm">
                     Compras
                </a>
            @endif

            {{-- =======================
                 VENDEDOR
                 ======================= --}}
            @if(auth()->user()->rol === 'vendedor')
                <a href="{{ route('vendedor.mi_stock') }}"
                   class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
                    Mi stock
                </a>

                <a href="{{ route('vendedor.ventas.create') }}"
                   class="px-3 py-2 rounded bg-green-600 text-white hover:bg-green-700 text-sm">
                    Registrar venta
                </a>

                <a href="{{ route('vendedor.mis_ventas') }}"
                   class="px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 text-sm">
                    Mis ventas
                </a>
            @endif

            {{-- =======================
                ADMINISTRADOR
                ======================= --}}
            @if(auth()->user()->rol === 'administrador')

                {{-- Admin: Dashboard 
                <a href="{{ route('admin.dashboard') }}"
                class="px-3 py-2 rounded bg-gray-800 text-white hover:bg-black text-sm">
                    Admin
                </a>
                --}}
                {{-- =========================================================
                Admin: CRUD Usuarios
                ========================================================= --}}
                <a href="{{ route('admin.users.index') }}"
                class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
                    Usuarios
                </a>

                {{-- =========================================================
                Admin: CRUD Categorías
                ========================================================= --}}
                <a href="{{ route('admin.categorias.index') }}"
                class="px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 text-sm">
                    Categorías
                </a>

                {{-- =========================================================
                Admin: CRUD Productos
                ========================================================= --}}
                <a href="{{ route('admin.productos.index') }}"
                class="px-3 py-2 rounded bg-purple-600 text-white hover:bg-purple-700 text-sm">
                    Productos
                </a>

                {{-- =========================================================
                Admin: CRUD Menús (y desde ahí entra a Recetas)
                ========================================================= --}}
                <a href="{{ route('admin.menus.index') }}"
                class="px-3 py-2 rounded bg-green-600 text-white hover:bg-green-700 text-sm">
                    Menús / Recetas
                </a>
            @endif



        </div>
    </nav>
@endauth
    {{-- =======================
         Contenedor principal
         ======================= --}}
    <main class="max-w-6xl mx-auto px-4 py-6">

        {{-- Mensaje OK --}}
        @if(session('ok'))
            <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded">
                {{ session('ok') }}
            </div>
        @endif

        {{-- Errores de validación / SQL --}}
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded">
                <div class="font-semibold mb-2">Se encontraron errores:</div>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Contenido de la vista --}}
        @yield('content')

    </main>

</body>
</html>
