{{-- =========================================================
     LAYOUT GUEST - LOGIN SPLIT FORMAL
     Archivo: resources/views/layouts/guest.blade.php
   ========================================================= --}}

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Acceso al sistema')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-900 text-gray-100">

    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        {{-- =========================================================
           LADO IZQUIERDO - BRANDING
           ========================================================= --}}
        <div class="hidden md:flex flex-col justify-center px-12
                    bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">

            <div class="max-w-md">
                <img src="{{ asset('images/dash.jpg') }}"
                     alt="Logo"
                     class="h-auto w-auto mb-4"
                     onerror="this.style.display='none'">

                <h1 class="text-3xl font-semibold mb-3">
                    Sistema de Inventario
                </h1>

                <p class="text-gray-300 text-sm leading-relaxed">
                    Control de insumos, ventas y movimientos de almacén
                    para <strong>Sandwich de Chola</strong>.
                </p>

                <ul class="mt-6 space-y-2 text-sm text-gray-400">
                    <li>✔ Control por sucursal</li>
                    <li>✔ Kardex y trazabilidad</li>
                    <li>✔ Ventas y consumo automático</li>
                    <li>✔ Roles y responsabilidades</li>
                </ul>
            </div>
        </div>

        {{-- =========================================================
           LADO DERECHO - LOGIN
           ========================================================= --}}
        <div class="flex items-center justify-center px-6 py-10 bg-gray-950">

            <div class="w-full max-w-md">

                {{-- Logo móvil --}}
                <div class="md:hidden flex justify-center mb-6">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo"
                        class="h-16 w-auto object-contain"
                        loading="eager"
                        decoding="async"
                        onerror="this.onerror=null; this.style.display='none'; document.getElementById('logoFallbackMobile')?.classList.remove('hidden');"
                    >

                    {{-- Fallback si el archivo no existe / no carga --}}
                    <div id="logoFallbackMobile" class="hidden text-center">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-xl bg-gray-800 border border-gray-700">
                            <span class="text-sm font-semibold text-gray-200">LOGO</span>
                        </div>
                    </div>
                </div>

                {{-- Caja --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-xl p-6">
                    @yield('content')
                </div>

                <p class="text-center text-xs text-gray-500 mt-6">
                    © {{ date('Y') }} Inventario • Uso interno
                </p>
            </div>
        </div>

    </div>

</body>
</html>
