<?php

/**
 * =========================================================
 * ARCHIVO: routes/web.php
 * =========================================================
 * Este archivo define las rutas web (HTTP) que responden con:
 * - Vistas (Blade)
 * - Controladores (MVC)
 *
 * Reglas del proyecto:
 * 1) Toda ruta que requiera sesión debe usar middleware('auth').
 * 2) Toda ruta protegida por rol debe usar middleware('role:...').
 * 3) Las rutas se organizan por módulos:
 *    - Público
 *    - Autenticación (Breeze)
 *    - Perfil
 *    - Redirección por rol
 *    - Admin
 *    - Encargado
 *    - Vendedor
 * =========================================================
 */

use Illuminate\Support\Facades\Route;

/**
 * Controladores de Breeze / Perfil
 */
use App\Http\Controllers\ProfileController;

/**
 * Controladores del sistema (tu negocio)
 */
use App\Http\Controllers\Vendedor\VentasController;
use App\Http\Controllers\Vendedor\MiStockController;
use App\Http\Controllers\Vendedor\MisVentasController;


use App\Http\Controllers\Encargado\AsignacionesController;
use App\Http\Controllers\Encargado\InventarioSucursalController;
use App\Http\Controllers\Encargado\DevolucionesController;
use App\Http\Controllers\Encargado\ProveedoresController;
use App\Http\Controllers\Encargado\ComprasController;
use App\Http\Controllers\Encargado\DashboardController;

use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\CategoriasController;
use App\Http\Controllers\Admin\ProductosController;
use App\Http\Controllers\Admin\MenusController;
use App\Http\Controllers\Admin\RecetasController;
use App\Http\Controllers\Admin\AdminDashboardController;





/* =========================================================
 | 1) RUTAS PÚBLICAS
 | - No requieren login.
 ========================================================= */
/*Route::get('/', function () {
    return redirect()->route('login');
   // return view('welcome');
});
*/
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('redirigir-por-rol');
    }

    return redirect()->route('login');
});

Route::get('/debug-locale', function () {
    return [
        'app_locale' => app()->getLocale(),
        'config_locale' => config('app.locale'),
        'auth_failed' => __('auth.failed'),
    ];
});
/* =========================================================
 | 2) PERFIL DE USUARIO (Breeze)
 | - Requiere login.
 | - Esto viene del starter kit (Breeze).
 ========================================================= */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/* =========================================================
 | 3) REDIRECCIÓN POR ROL (POST LOGIN)
 | - Luego del login, mandamos al usuario a su dashboard según rol.
 | - Esto se usa desde AuthenticatedSessionController
 |   con redirect()->intended(route('redirigir-por-rol'))
 ========================================================= */
Route::get('/redirigir-por-rol', function () {
    $user = auth()->user();

    // Si no está logueado, no debería entrar aquí.
    if (!$user) {
        abort(401);
    }

    return match ($user->rol) {
        'administrador' => redirect()->route('admin.dashboard'),
        'encargado'     => redirect()->route('encargado.dashboard'),
        'vendedor'      => redirect()->route('vendedor.dashboard'),
        default         => abort(403, 'Rol no permitido.'),
    };
})->middleware('auth')->name('redirigir-por-rol');

/* =========================================================
 | 4) RUTAS PROTEGIDAS POR ROL
 | - Todo lo que está aquí requiere login.
 | - Cada sub-grupo además requiere su rol.
 ========================================================= */
Route::middleware('auth')->group(function () {

    /* =====================================================
     | 4.1) ADMINISTRADOR
     | Prefijo URL: /admin/...
     | Nombre de rutas: admin.*
     ===================================================== */
    Route::middleware('role:administrador')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            /**
             * Dashboard Admin
             * GET /admin/dashboard
             
             *Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
            
             */

        // Aquí irán módulos admin:
        // - usuarios
        // - categorias
        // - roles (si luego expandes)
        // - productos/categorías
        // - menús/recetas

            /**
         * =========================================================
         * CRUD: Usuarios
         * =========================================================
         */
        Route::resource('users', UsersController::class)->except(['show']);

        /**
         * =========================================================
         * CRUD: Categorías
         * =========================================================
         */
        Route::resource('categorias', CategoriasController::class)->except(['show']);

        /**
         * =========================================================
         * CRUD: Productos
         * =========================================================
         */
        Route::resource('productos', ProductosController::class)->except(['show']);

        /**
         * =========================================================
         * CRUD: Menús
         * =========================================================
         */
        Route::resource('menus', MenusController::class)->except(['show']);

        /**
         * =========================================================
         * CRUD: Recetas (insumos por menú)
         * =========================================================
         * Ruta especial porque es “receta del menú”
         */
        Route::get('menus/{menu}/recetas', [RecetasController::class, 'index'])->name('recetas.index');
        Route::post('menus/{menu}/recetas', [RecetasController::class, 'store'])->name('recetas.store');
        Route::delete('menus/{menu}/recetas/{receta}', [RecetasController::class, 'destroy'])->name('recetas.destroy');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        });


    /* =====================================================
     | 4.2) ENCARGADO
     | Prefijo URL: /encargado/...
     | Nombre de rutas: encargado.*
     ===================================================== */
    Route::middleware('role:encargado')
        ->prefix('encargado')
        ->name('encargado.')
        ->group(function () {

            /**
             * Dashboard Encargado
             * GET /encargado/dashboard
            
            * Route::view('/dashboard', 'encargado.dashboard')->name('dashboard');
            */
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            

            /**
             * =============================================
             * Encargado - Asignaciones (módulo actual)
             * =============================================
             * index: listado
             * create: formulario
             * store: guardar
             * show: ver detalle
             */
            Route::get('/asignaciones', [AsignacionesController::class, 'index'])
                ->name('asignaciones.index');

            Route::get('/asignaciones/crear', [AsignacionesController::class, 'create'])
                ->name('asignaciones.create');

            Route::post('/asignaciones', [AsignacionesController::class, 'store'])
                ->name('asignaciones.store');

            Route::get('/asignaciones/{id}', [AsignacionesController::class, 'show'])
                ->name('asignaciones.show');

            /**
             * =========================================================
             * Encargado - Inventario por sucursal
             * =========================================================
             */
            Route::get('/inventario', [InventarioSucursalController::class, 'index'])
                ->name('inventario.index');

            Route::get('/inventario/producto/{id_producto}', [InventarioSucursalController::class, 'showProducto'])
                ->name('inventario.producto');

            /**
             * =========================================================
             * Kardex por producto (en la sucursal del encargado)
             * =========================================================
             * /encargado/inventario/kardex/7?tipo=compra&desde=2026-01-01&hasta=2026-01-16
             */
            Route::get('inventario/kardex/{producto}', [InventarioSucursalController::class, 'kardex'])
                ->name('inventario.kardex');

            /**
             * =========================================================
             * Encargado - Devoluciones
             * =========================================================
             */
            Route::get('/devoluciones', [DevolucionesController::class, 'index'])
                ->name('devoluciones.index');

            Route::get('/devoluciones/crear', [DevolucionesController::class, 'create'])
                ->name('devoluciones.create');

            Route::post('/devoluciones', [DevolucionesController::class, 'store'])
                ->name('devoluciones.store');

            Route::get('/devoluciones/{id}', [DevolucionesController::class, 'show'])
                ->name('devoluciones.show');

            /**
             * Endpoint auxiliar (AJAX):
             * Devuelve el stock del vendedor para cargarlo en el formulario.
             */
            Route::get('/devoluciones/vendedor/{id_vendedor}/stock', [DevolucionesController::class, 'stockVendedor'])
                ->name('devoluciones.stock_vendedor');



            // Aquí irán módulos encargado:
            // - compras (reposiciones)
            // - devoluciones
            // - inventario por sucursal

            /**
             * =========================================================
             * Encargado - Proveedores (CRUD)
             * =========================================================
             */
            Route::resource('proveedores', ProveedoresController::class)->except(['show']);

            /**
             * =========================================================
             * Encargado - Compras (cabecera + detalles)
             * =========================================================
             */
            Route::get('compras', [ComprasController::class, 'index'])->name('compras.index');
            Route::get('compras/crear', [ComprasController::class, 'create'])->name('compras.create');
            Route::post('compras', [ComprasController::class, 'store'])->name('compras.store');
            Route::get('compras/{compra}', [ComprasController::class, 'show'])->name('compras.show');
        });

    /* =====================================================
     | 4.3) VENDEDOR
     | Prefijo URL: /vendedor/...
     | Nombre de rutas: vendedor.*
     ===================================================== */
    Route::middleware('role:vendedor')
        ->prefix('vendedor')
        ->name('vendedor.')
        ->group(function () {

            /**
             * Dashboard Vendedor
             * GET /vendedor/dashboard
             */
            Route::view('/dashboard', 'vendedor.dashboard')->name('dashboard');

            /**
             * VENDEDOR - VENTAS (AJAX)
             * Retorna la receta del menú + cálculo necesario vs disponible
             */
            Route::get('/ventas/preview', [VentasController::class, 'preview'])
                ->name('ventas.preview');

            /**
             * Vendedor - Mi stock
             * GET /vendedor/mi-stock
             */
            Route::get('/mi-stock', [MiStockController::class, 'index'])
                ->name('mi_stock');

            /**
             * Vendedor - Ventas
             * create: formulario
             * store: guardar (trigger descuenta insumos)
             */
            Route::get('/ventas/crear', [VentasController::class, 'create'])
                ->name('ventas.create');

            Route::post('/ventas', [VentasController::class, 'store'])
                ->name('ventas.store');

            /**
             * Vendedor - Historial de ventas
             */
            Route::get('/mis-ventas', [MisVentasController::class, 'index'])
                ->name('mis_ventas');

            Route::get('/mis-ventas/{venta}', [MisVentasController::class, 'show'])
                ->name('mis_ventas.show');
        });
});

/* =========================================================
 | 5) RUTAS DE AUTENTICACIÓN (Breeze)
 | - NO BORRAR: login, register, password reset, etc.
 ========================================================= */

require __DIR__ . '/auth.php';
