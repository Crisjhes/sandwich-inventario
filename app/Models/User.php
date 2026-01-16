<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tu tabla ya existe y usa campos personalizados (nombre, rol, activo).
     */
    protected $table = 'users';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'id_sucursal',
        'nombre',
        'email',
        'password',
        'rol',
        'activo',
    ];

    /**
     * Ocultar en respuestas.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts recomendados.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'activo' => 'boolean',
    ];

    /**
     * Relación: el usuario pertenece a una sucursal (admin puede ser NULL).
     */
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    /** Helpers de rol para usar en Blade/Policies/Middleware */
    public function esAdministrador(): bool { return $this->rol === 'administrador'; }
    public function esEncargado(): bool { return $this->rol === 'encargado'; }
    public function esVendedor(): bool { return $this->rol === 'vendedor'; }
}
