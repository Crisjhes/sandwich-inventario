<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    /**
     * =========================================================
     * ADMIN - CRUD USUARIOS
     * =========================================================
     * index  : lista + buscador
     * create : formulario
     * store  : guarda
     * edit   : formulario edición
     * update : actualiza
     * destroy: desactiva (recomendado) o elimina (si quieres)
     * =========================================================
     */

    public function index()
    {
        $q = request('q');

        $users = User::query()
            ->when($q, fn($query) =>
                $query->where('nombre', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%")
            )
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        $sucursales = DB::table('sucursales')->orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.users.create', compact('sucursales'));
    }

    public function store(StoreUserRequest $request)
    {
        User::create([
            'nombre' => $request->input('nombre'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'rol' => $request->input('rol'),
            'id_sucursal' => $request->input('id_sucursal'),
            'activo' => (int)$request->boolean('activo'),
        ]);

        return redirect()->route('admin.users.index')->with('ok', 'Usuario creado.');
    }

    public function edit(User $user)
    {
        $sucursales = DB::table('sucursales')->orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.users.edit', compact('user', 'sucursales'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = [
            'nombre' => $request->input('nombre'),
            'email' => $request->input('email'),
            'rol' => $request->input('rol'),
            'id_sucursal' => $request->input('id_sucursal'),
            'activo' => (int)$request->boolean('activo'),
        ];

        // Password solo si se envía
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('ok', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        /**
         * Recomendación:
         * - No borrar usuarios: solo desactivar (activo = 0),
         *   para mantener historial de ventas y movimientos.
         */
        $user->update(['activo' => 0]);

        return redirect()->route('admin.users.index')->with('ok', 'Usuario desactivado.');
    }
}
