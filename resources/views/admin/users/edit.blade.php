@extends('layouts.app')
@section('title','Editar usuario')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Editar usuario</h1>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.users._form')
        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.users.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Actualizar</button>
        </div>
    </form>
@endsection
