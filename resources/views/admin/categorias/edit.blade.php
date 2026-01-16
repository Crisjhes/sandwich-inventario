@extends('layouts.app')
@section('title','Editar categoría')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Editar categoría</h1>

    <form method="POST" action="{{ route('admin.categorias.update', $categoria->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.categorias._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.categorias.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Actualizar</button>
        </div>
    </form>
@endsection
