@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')

    <div class="mb-5">
        <h2 class="text-xl font-semibold">Iniciar sesión</h2>
        <p class="text-sm text-gray-400">
            Accede con tus credenciales
        </p>
    </div>

    {{-- Mensaje de estado --}}
    @if (session('status'))
        <div class="mb-4 p-3 rounded border border-green-800 bg-green-900 text-green-200 text-sm">
            {{ session('status') }}
        </div>
    @endif

    {{-- Errores --}}
    @if ($errors->any())
        <div class="mb-4 p-3 rounded border border-red-800 bg-red-900 text-red-200 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm mb-1 text-gray-300">
                Email
            </label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   class="w-full p-2.5 rounded-lg bg-gray-800 border border-gray-700
                          text-gray-100 placeholder-gray-500
                          focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm mb-1 text-gray-300">
                Contraseña
            </label>
            <input type="password"
                   name="password"
                   required
                   class="w-full p-2.5 rounded-lg bg-gray-800 border border-gray-700
                          text-gray-100 placeholder-gray-500
                          focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- Remember + reset --}}
        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-gray-400">
                <input type="checkbox" name="remember"
                       class="rounded bg-gray-800 border-gray-600 text-indigo-600">
                Recordarme
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-indigo-400 hover:text-indigo-300 underline">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        {{-- Botón --}}
        <button type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-medium
                       hover:bg-indigo-700 transition">
            Entrar al sistema
        </button>
    </form>

@endsection
